<?php

namespace App\NativeComponents;

use App\Services\LocalePreference;
use App\Services\WhoIcdBackendClient;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class DiseaseDetails extends NativeComponent
{
    /** @var array{name: string, code: string, classification: string, definition: string, terms: array<int, array{name: string, entityPath: ?string}>} */
    public array $disease = [
        'name' => '',
        'code' => '',
        'classification' => '',
        'definition' => '',
        'terms' => [],
    ];

    public string $error = '';

    public function toggleLanguage(): void
    {
        app(LocalePreference::class)->toggle();
        $this->loadDisease();
    }

    public function mount(): void
    {
        app(LocalePreference::class)->apply();
        $this->loadDisease();
    }

    private function loadDisease(): void
    {
        $this->error = '';
        $entityPath = $this->data('entityPath');

        if (! is_string($entityPath)) {
            $this->error = 'Disease details could not be loaded.';

            return;
        }

        $disease = app(WhoIcdBackendClient::class)->details($entityPath);

        if ($disease === null) {
            $this->error = 'Disease details could not be loaded.';

            return;
        }

        $this->disease = $disease;
    }

    public function openRelatedDisease(int $index): void
    {
        $entityPath = $this->disease['terms'][$index]['entityPath'] ?? null;

        if (! is_string($entityPath)) {
            $this->error = 'This related disease is no longer available.';

            return;
        }

        $this->navigate('/disease-details', ['entityPath' => $entityPath]);
    }

    public function render(): View
    {
        app(LocalePreference::class)->apply();

        return view('native.disease-details');
    }
}
