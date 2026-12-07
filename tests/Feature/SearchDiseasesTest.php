<?php

use App\NativeComponents\SearchDiseases;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Native\Mobile\Testing\Native;

beforeEach(function (): void {
    config(['services.who_icd.backend_url' => 'https://who-backend.test']);
});

it('shows a search prompt before a query is entered', function () {
    Native::test(SearchDiseases::class)
        ->assertSee('Search the WHO ICD-11 database')
        ->assertSee('Enter a disease name or condition.')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'search-prompt');
});

it('searches the WHO ICD-11 database', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::response([
            [
                'name' => 'Migraine',
                'description' => 'ICD-11 code 8A80.Z',
                'category' => 'ICD-11',
                'monogram' => '8A',
                'code' => '8A80.Z',
                'entityPath' => '/icd/release/11/2026-01/mms/669367341/unspecified',
            ],
            [
                'name' => 'Migraine with aura',
                'description' => 'ICD-11 code 8A80.1',
                'category' => 'ICD-11',
                'monogram' => '8A',
                'code' => '8A80.1',
                'entityPath' => '/icd/release/11/2026-01/mms/669367341/aura',
            ],
        ]),
    ]);

    Native::test(SearchDiseases::class)
        ->input('disease-search', 'migraine')
        ->assertSee('2 results')
        ->assertSee('Migraine')
        ->assertSee('ICD-11 code 8A80.Z')
        ->tap('disease-result-migraine')
        ->assertNavigatedTo('/disease-details');

    Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://who-backend.test/api/who-icd/search?q=migraine'
        && $request->header('Accept-Language')[0] === 'en');
});

it('requests WHO search results in the selected Arabic language', function () {
    Cache::put('app_locale', 'ar');
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::response([]),
    ]);

    try {
        Native::test(SearchDiseases::class)
            ->input('disease-search', 'migraine');

        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/search')
            && $request->header('Accept-Language')[0] === 'ar');
    } finally {
        Cache::forget('app_locale');
        app()->setLocale('en');
    }
});

it('refreshes current search results when switching to Arabic', function () {
    Cache::forget('app_locale');
    app()->setLocale('en');
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::sequence()
            ->push([
                [
                    'name' => 'Migraine',
                    'description' => 'ICD-11 code 8A80.Z',
                    'category' => 'ICD-11',
                    'monogram' => '8A',
                    'code' => '8A80.Z',
                    'entityPath' => '/icd/release/11/2026-01/mms/123',
                ],
            ])
            ->push([
                [
                    'name' => 'صداع نصفي',
                    'description' => 'رمز ICD-11: 8A80.Z',
                    'category' => 'ICD-11',
                    'monogram' => '8A',
                    'code' => '8A80.Z',
                    'entityPath' => '/icd/release/11/2026-01/mms/123',
                ],
            ]),
    ]);

    try {
        Native::test(SearchDiseases::class)
            ->input('disease-search', 'migraine')
            ->assertSee('Migraine')
            ->press('toggleLanguage')
            ->assertSee('صداع نصفي')
            ->assertSee('1 نتيجة');

        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/search')
            && $request->header('Accept-Language')[0] === 'en');
        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/search')
            && $request->header('Accept-Language')[0] === 'ar');
    } finally {
        Cache::forget('app_locale');
        app()->setLocale('en');
    }
});

it('translates a visible search error after switching to Arabic', function () {
    Cache::forget('app_locale');
    app()->setLocale('en');

    try {
        Native::test(SearchDiseases::class)
            ->set('error', 'WHO ICD search is temporarily unavailable.')
            ->assertSee('WHO ICD search is temporarily unavailable.')
            ->press('toggleLanguage')
            ->assertSee('البحث في تصنيف منظمة الصحة العالمية غير متاح مؤقتًا.');
    } finally {
        Cache::forget('app_locale');
        app()->setLocale('en');
    }
});

it('shows an empty state for unmatched searches', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::response([]),
    ]);

    Native::test(SearchDiseases::class)
        ->input('disease-search', 'not-a-disease')
        ->assertSee('No diseases found')
        ->assertSee('Try a different name or category.')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'empty-state');
});

it('shows an error when the WHO service is unavailable', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::response([
            'message' => 'WHO ICD service is temporarily unavailable.',
        ], 503),
    ]);

    Native::test(SearchDiseases::class)
        ->input('disease-search', 'migraine')
        ->assertSee('WHO ICD search is temporarily unavailable.')
        ->assertElement('row', fn (array $node): bool => ($node['ref'] ?? null) === 'search-error');
});

it('clears the current search', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/search*' => Http::response([]),
    ]);

    Native::test(SearchDiseases::class)
        ->input('disease-search', 'migraine')
        ->assertSee('Clear')
        ->tap('clear-search')
        ->assertSet('query', '')
        ->assertSet('diseases', [])
        ->assertSee('Search the WHO ICD-11 database')
        ->assertDontSee('Clear');
});
