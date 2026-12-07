<?php

use App\NativeComponents\Home;
use App\NativeComponents\SearchDiseases;
use Illuminate\Support\Facades\Cache;
use Native\Mobile\Testing\Native;

it('renders the cover image, disease search action, and language switch', function () {
    expect(public_path('images/cover.jpg'))->toBeFile();

    Native::test(Home::class)
        ->assertSee('My Symptoms')
        ->assertSee('Search Diseases')
        ->assertSee('Arabic')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'home-screen'
            && ($node['layout']['width'] ?? null) === 'fill'
            && ($node['layout']['height'] ?? null) === 'fill'
            && ($node['layout']['align_items'] ?? null) === 1
            && ($node['layout']['justify_content'] ?? null) === 1)
        ->assertElement('image', fn (array $node): bool => ($node['ref'] ?? null) === 'cover-image'
            && ($node['props']['src'] ?? null) === 'images/cover.jpg'
            && ($node['props']['alt'] ?? null) === 'My Symptoms cover');
});

it('uses theme colors for the home background and search action', function () {
    $light = config('native-ui.theme.light');
    $dark = config('native-ui.theme.dark');

    Native::test(Home::class)
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'home-screen'
            && ($node['style']['bg_color'] ?? null) === $light['background']
            && ($node['props']['dark_bg_color'] ?? null) === $dark['background'])
        ->assertElement('row', fn (array $node): bool => ($node['ref'] ?? null) === 'search-diseases-link'
            && ($node['style']['bg_color'] ?? null) === $light['primary']
            && ($node['style']['border_color'] ?? null) === $light['primary']
            && ($node['props']['dark_bg_color'] ?? null) === $dark['primary']
            && ($node['props']['dark_border_color'] ?? null) === $dark['primary']);
});

it('makes the cover and search action accessible', function () {
    $screen = Native::test(Home::class)
        ->assertElement('image', fn (array $node): bool => ($node['ref'] ?? null) === 'cover-image'
            && ($node['props']['alt'] ?? null) === 'My Symptoms cover')
        ->assertElement('row', fn (array $node): bool => ($node['ref'] ?? null) === 'search-diseases-link'
            && ($node['props']['a11y_label'] ?? null) === 'Search Diseases'
            && ($node['props']['a11y_hint'] ?? null) === 'Opens the disease search screen');

    $screen->assertAccessible();

    expect($screen->accessibilityViolations())->toBe([]);
});

it('opens the disease search screen', function () {
    Native::test(Home::class)
        ->tap('search-diseases-link')
        ->assertNavigatedTo('/search-diseases');
});

it('switches the app between English and Arabic', function () {
    Cache::forget('app_locale');
    app()->setLocale('en');

    try {
        Native::test(Home::class)
            ->assertSee('Search Diseases')
            ->assertNavAction('language-switch')
            ->press('toggleLanguage')
            ->assertSee('الإنجليزية')
            ->assertSee('ابحث عن الأمراض');

        Native::test(Home::class)
            ->assertElement('row', fn (array $node): bool => ($node['ref'] ?? null) === 'search-diseases-link'
                && ($node['props']['a11y_label'] ?? null) === 'ابحث عن الأمراض'
                && ($node['props']['a11y_hint'] ?? null) === 'يفتح شاشة البحث عن الأمراض')
            ->assertElement('image', fn (array $node): bool => ($node['ref'] ?? null) === 'cover-image'
                && ($node['props']['alt'] ?? null) === 'غلاف أعراضي');

        Native::test(SearchDiseases::class)
            ->assertSee('ابحث في قاعدة بيانات التصنيف الدولي للأمراض ICD-11 التابعة لمنظمة الصحة العالمية')
            ->assertNavAction('language-switch')
            ->press('toggleLanguage')
            ->assertSee('Arabic')
            ->assertSee('Search the WHO ICD-11 database');
    } finally {
        Cache::forget('app_locale');
        app()->setLocale('en');
    }
});
