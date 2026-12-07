<?php

namespace App\NativeComponents;

use App\Services\LocalePreference;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class Home extends NativeComponent
{
    public function openSearch(): void
    {
        $this->navigate('/search-diseases');
    }

    public function toggleLanguage(): void
    {
        app(LocalePreference::class)->toggle();
    }

    public function render(): View
    {
        app(LocalePreference::class)->apply();

        return view('native.home');
    }
}
