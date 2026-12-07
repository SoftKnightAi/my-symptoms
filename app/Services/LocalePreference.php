<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class LocalePreference
{
    private const SUPPORTED_LOCALES = ['en', 'ar'];

    public function apply(): string
    {
        $locale = Cache::get('app_locale', config('app.locale'));

        if (! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $locale;
    }

    public function toggle(): string
    {
        $locale = $this->apply() === 'en' ? 'ar' : 'en';

        Cache::forever('app_locale', $locale);
        App::setLocale($locale);

        return $locale;
    }
}
