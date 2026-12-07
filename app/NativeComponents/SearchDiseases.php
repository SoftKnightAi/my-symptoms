<?php

namespace App\NativeComponents;

use App\Services\LocalePreference;
use App\Services\WhoIcdBackendClient;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class SearchDiseases extends NativeComponent
{
    public string $query = '';

    /** @var array<int, array{name: string, description: string, category: string, monogram: string, code: string, entityPath: string}> */
    public array $diseases = [];

    public string $error = '';

    public function toggleLanguage(): void
    {
        app(LocalePreference::class)->toggle();

        if (mb_strlen(trim($this->query)) >= 2) {
            $this->searchDiseases();
        }
    }

    public function clearSearch(): void
    {
        $this->query = '';
        $this->diseases = [];
        $this->error = '';
    }

    public function updatedQuery(string $value): void
    {
        app(LocalePreference::class)->apply();

        $query = trim($value);

        if (mb_strlen($query) < 2) {
            $this->diseases = [];
            $this->error = '';

            return;
        }

        $this->query = $query;
        $this->searchDiseases();
    }

    private function searchDiseases(): void
    {
        $diseases = app(WhoIcdBackendClient::class)->search(trim($this->query));

        if ($diseases === null) {
            $this->diseases = [];
            $this->error = 'WHO ICD search is temporarily unavailable.';

            return;
        }

        $this->diseases = $diseases;
        $this->error = '';
    }

    public function openDisease(int $index): void
    {
        $entityPath = $this->diseases[$index]['entityPath'] ?? null;

        if (! is_string($entityPath)) {
            $this->error = 'This disease result is no longer available. Please search again.';

            return;
        }

        $this->navigate('/disease-details', ['entityPath' => $entityPath]);
    }

    public function render(): View
    {
        app(LocalePreference::class)->apply();

        return view('native.search-diseases');
    }
}
