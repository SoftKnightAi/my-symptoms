<?php

use App\NativeComponents\DiseaseDetails;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Native\Mobile\Testing\Native;

beforeEach(function (): void {
    config(['services.who_icd.backend_url' => 'https://who-backend.test']);
});

it('shows WHO disease details and opens a related disease', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/details*' => Http::response([
            'name' => 'Migraine, unspecified',
            'code' => '8A80.Z',
            'classification' => 'ICD-11 MMS',
            'definition' => '',
            'terms' => [
                [
                    'name' => 'Migraine',
                    'entityPath' => '/icd/entity/669367341',
                ],
                [
                    'name' => 'Episodic syndromes',
                    'entityPath' => '/icd/entity/1710918439',
                ],
            ],
        ]),
    ]);

    Native::test(DiseaseDetails::class, data: [
        'entityPath' => '/icd/release/11/2026-01/mms/669367341/unspecified',
    ])
        ->assertSee('Migraine, unspecified')
        ->assertSee('Code 8A80.Z')
        ->assertSee('Related diseases')
        ->assertSee('Episodic syndromes')
        ->tap('related-disease-episodic-syndromes')
        ->assertNavigatedTo('/disease-details');

    Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), 'who-backend.test/api/who-icd/details')
        && str_contains($request->url(), 'entity_path=')
        && $request->header('Accept-Language')[0] === 'en');
});

it('refreshes disease details in Arabic when switching languages', function () {
    Cache::forget('app_locale');
    app()->setLocale('en');
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/details*' => Http::sequence()
            ->push([
                'name' => 'Episodic syndrome',
                'code' => '8A80.Z',
                'classification' => 'ICD-11 Foundation',
                'definition' => 'A recurrent health condition.',
                'terms' => [],
            ])
            ->push([
                'name' => 'متلازمة نوبية',
                'code' => '8A80.Z',
                'classification' => 'ICD-11 Foundation',
                'definition' => 'حالة صحية متكررة.',
                'terms' => [],
            ]),
    ]);

    try {
        Native::test(DiseaseDetails::class, data: [
            'entityPath' => '/icd/entity/1710918439',
        ])
            ->assertSee('Episodic syndrome')
            ->assertSee('About this condition')
            ->press('toggleLanguage')
            ->assertSee('متلازمة نوبية')
            ->assertSee('الأساس المرجعي للتصنيف الدولي للأمراض ICD-11')
            ->assertSee('الرمز 8A80.Z')
            ->assertSee('نبذة عن الحالة')
            ->assertSee('حالة صحية متكررة.');

        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/details')
            && $request->header('Accept-Language')[0] === 'en');
        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/details')
            && $request->header('Accept-Language')[0] === 'ar');
    } finally {
        Cache::forget('app_locale');
        app()->setLocale('en');
    }
});

it('shows the definition of a related ICD foundation disease', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/details*' => Http::response([
            'name' => 'Episodic syndromes that may be associated with migraine',
            'code' => '',
            'classification' => 'ICD-11 Foundation',
            'definition' => 'A recurrent headache disorder.',
            'terms' => [],
        ]),
    ]);

    Native::test(DiseaseDetails::class, data: [
        'entityPath' => '/icd/entity/1710918439',
    ])
        ->assertSee('Episodic syndromes that may be associated with migraine')
        ->assertSee('ICD-11 Foundation')
        ->assertSee('About this condition')
        ->assertSee('A recurrent headache disorder.');

    Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), '/api/who-icd/details'));
});

it('sends invalid entity paths only to the backend proxy', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/details*' => Http::response([
            'message' => 'Invalid WHO ICD entity path.',
        ], 422),
    ]);

    Native::test(DiseaseDetails::class, data: [
        'entityPath' => 'https://example.com/anything',
    ])
        ->assertSee('Disease details could not be loaded.')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'details-error');

    Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), 'who-backend.test/api/who-icd/details'));
});

it('shows an error when backend disease details cannot be fetched', function () {
    Http::preventStrayRequests();
    Http::fake([
        'who-backend.test/api/who-icd/details*' => Http::response([
            'message' => 'WHO ICD service is temporarily unavailable.',
        ], 503),
    ]);

    Native::test(DiseaseDetails::class, data: [
        'entityPath' => '/icd/release/11/2026-01/mms/669367341/unspecified',
    ])
        ->assertSee('Disease details could not be loaded.')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'details-error');
});
