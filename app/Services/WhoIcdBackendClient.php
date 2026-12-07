<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class WhoIcdBackendClient
{
    /**
     * @return array<int, array{name: string, description: string, category: string, monogram: string, code: string, entityPath: string}>|null
     */
    public function search(string $query): ?array
    {
        $data = $this->get('/api/who-icd/search', ['q' => $query]);

        return is_array($data) && array_is_list($data) ? $data : null;
    }

    /**
     * @return array{name: string, code: string, classification: string, definition: string, terms: array<int, array{name: string, entityPath: ?string}>}|null
     */
    public function details(string $entityPath): ?array
    {
        $data = $this->get('/api/who-icd/details', ['entity_path' => $entityPath]);

        return is_array($data) && is_string($data['name'] ?? null) ? $data : null;
    }

    /**
     * @param  array<string, string>  $query
     * @return array<mixed>|null
     */
    private function get(string $path, array $query): ?array
    {
        $backendUrl = config('services.who_icd.backend_url');

        if (! is_string($backendUrl) || filter_var($backendUrl, FILTER_VALIDATE_URL) === false
            || parse_url($backendUrl, PHP_URL_SCHEME) !== 'https') {
            return null;
        }

        $locale = in_array(app()->getLocale(), ['en', 'ar'], true) ? app()->getLocale() : 'en';

        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(15)
                ->withHeader('Accept-Language', $locale)
                ->get(rtrim($backendUrl, '/').$path, $query);
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }
}
