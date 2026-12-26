<?php

namespace App\Services;

use App\Exceptions\PsgcCloudUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PsgcCloudService
{
    private const API_BASE_URL = 'https://psgc.cloud/api/v2';

    /**
     * @return list<array{code: string, name: string}>
     */
    public function getNcrCities(): array
    {
        return Cache::remember(
            'psgc-cloud.v2.ncr.cities',
            now()->addDay(),
            fn (): array => $this->fetchNcrRecords(
                'regions/1300000000/cities-municipalities',
                ['City', 'Mun']
            )
        );
    }

    /**
     * @return list<array{code: string, name: string}>
     */
    public function getNcrBarangaysForCity(string $cityCode): array
    {
        $cityExists = false;

        foreach ($this->getNcrCities() as $city) {
            if ($city['code'] === $cityCode) {
                $cityExists = true;
                break;
            }
        }

        if (! $cityExists) {
            return [];
        }

        $cityPrefix = substr($cityCode, 0, 6);

        $barangays = Cache::remember(
            'psgc-cloud.v2.ncr.barangays',
            now()->addDay(),
            fn (): array => $this->fetchNcrRecords('regions/1300000000/barangays')
        );

        return array_values(array_filter(
            $barangays,
            fn (array $barangay): bool => str_starts_with($barangay['code'], $cityPrefix)
        ));
    }

    /**
     * @return list<array{code: string, name: string}>
     */
    private function fetchNcrRecords(string $endpoint, ?array $allowedTypes = null): array
    {
        try {
            $response = Http::baseUrl(self::API_BASE_URL)
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout(10)
                ->get($endpoint);

            $response->throw();
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('PSGC Cloud request failed.', [
                'exception' => class_basename($exception),
                'endpoint' => $endpoint,
            ]);

            throw new PsgcCloudUnavailableException('Address data is unavailable.');
        }

        $payload = $response->json();
        $rows = is_array($payload) ? ($payload['data'] ?? null) : null;

        if (! is_array($rows) || ! array_is_list($rows)) {
            Log::warning('PSGC Cloud returned an unexpected address payload.', [
                'endpoint' => $endpoint,
            ]);

            throw new PsgcCloudUnavailableException('Address data is unavailable.');
        }

        $records = [];

        foreach ($rows as $row) {
            if (! is_array($row) || ! isset($row['code'], $row['name'])) {
                Log::warning('PSGC Cloud returned an invalid address record.', [
                    'endpoint' => $endpoint,
                ]);

                throw new PsgcCloudUnavailableException('Address data is unavailable.');
            }

            $code = (string) $row['code'];
            $name = $row['name'];

            if (! preg_match('/^13\d{8}$/D', $code)) {
                continue;
            }

            if ($allowedTypes !== null && ! isset($row['type'])) {
                Log::warning('PSGC Cloud returned an NCR city without a type.', [
                    'endpoint' => $endpoint,
                ]);

                throw new PsgcCloudUnavailableException('Address data is unavailable.');
            }

            if ($allowedTypes !== null && ! in_array($row['type'], $allowedTypes, true)) {
                continue;
            }

            if (! is_string($name) || trim($name) === '') {
                Log::warning('PSGC Cloud returned an invalid NCR address record.', [
                    'endpoint' => $endpoint,
                ]);

                throw new PsgcCloudUnavailableException('Address data is unavailable.');
            }

            $records[] = [
                'code' => $code,
                'name' => trim($name),
            ];
        }

        return $records;
    }
}
