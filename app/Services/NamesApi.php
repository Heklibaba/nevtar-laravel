<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class NamesApi
{
    public function get(string $path, array $query = [], bool $allowMissing = false): ?array
    {
        $config = config('services.names');
        if (empty($config['client']) || empty($config['key'])) {
            abort(503, 'A Magyarnevek.hu API hozzáférését be kell állítani.');
        }

        $cacheKey = 'magyarnevek:'.hash('sha256', serialize([$config, $path, $query]));

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($config, $path, $query, $allowMissing) {
            $headers = ['x-client-id' => $config['client'], 'x-api-key' => $config['key']];
            if (! empty($config['origin'])) {
                $headers['Origin'] = $config['origin'];
            }

            try {
                $response = Http::baseUrl('https://magyarnevek.hu/api/v1')
                    ->withHeaders($headers)->acceptJson()->withoutRedirecting()
                    ->connectTimeout(3)->timeout(6)->get($path, $query);
            } catch (\Illuminate\Http\Client\ConnectionException) {
                abort(503, 'A névadatbázis jelenleg nem érhető el. Próbálja újra később.');
            }

            if ($allowMissing && $response->status() === 404) {
                return null;
            }

            if (in_array($response->status(), [401, 403], true)) {
                abort(503, 'A Magyarnevek.hu API elutasította a hozzáférést.');
            }

            if ($response->status() === 429) {
                abort(503, 'A névadatbázis túl sok kérést kapott. Próbálja újra később.');
            }

            if (! $response->successful() || ! is_array($payload = $response->json())) {
                abort(503, 'A névadatbázisból nem sikerült beolvasni az adatokat.');
            }

            return $payload;
        });
    }
}
