<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CarApiService
{
    protected string $baseUrl = 'https://carapi.app/api';
    protected int $cacheMinutes = 1440; // 24 hours

    /**
     * Get HTTP client with SSL verification disabled for development
     */
    protected function http()
    {
        return Http::withOptions(['verify' => false])->timeout(10);
    }

    /**
     * Get all car makes
     */
    public function getMakes(int $year = null)
    {
        try {
            $cacheKey = $year ? "car_makes_{$year}" : "car_makes_all";

            return Cache::remember($cacheKey, $this->cacheMinutes * 60, function () use ($year) {
                $url = $year ? "{$this->baseUrl}/makes?year={$year}" : "{$this->baseUrl}/makes";
                $response = Http::withOptions(['verify' => false])->timeout(10)->get($url);

                if ($response->successful()) {
                    $result = $response->json();
                    // CarAPI returns {collection: {}, data: []}
                    return $result['data'] ?? $result ?? [];
                }

                Log::error('CarAPI getMakes failed', ['status' => $response->status()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getMakes exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get models for a specific make (using v2 API)
     * Note: v2 API doesn't support year filtering on models endpoint
     */
    public function getModels(string $make, int $year = null)
    {
        try {
            $cacheKey = "car_models_v2_{$make}";

            return Cache::remember($cacheKey, $this->cacheMinutes * 60, function () use ($make) {
                // Using v2 endpoint - year filter not supported in v2
                $url = "{$this->baseUrl}/models/v2?make={$make}";

                $response = $this->http()->get($url);

                if ($response->successful()) {
                    $result = $response->json();
                    // v2 API returns {collection: {}, data: []}
                    return $result['data'] ?? [];
                }

                Log::error('CarAPI getModels failed', ['status' => $response->status(), 'body' => $response->body()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getModels exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get trims for a specific make and model (using v2 API)
     */
    public function getTrims(string $make, string $model, int $year = null)
    {
        try {
            $cacheKey = $year
                ? "car_trims_v2_{$make}_{$model}_{$year}"
                : "car_trims_v2_{$make}_{$model}";

            return Cache::remember($cacheKey, $this->cacheMinutes * 60, function () use ($make, $model, $year) {
                // Using v2 endpoint
                $url = $year
                    ? "{$this->baseUrl}/trims/v2?make={$make}&model={$model}&year={$year}"
                    : "{$this->baseUrl}/trims/v2?make={$make}&model={$model}";

                $response = $this->http()->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['data'])) {
                        return $data['data'];
                    }
                    return is_array($data) ? $data : [];
                }

                Log::error('CarAPI getTrims failed', ['status' => $response->status(), 'body' => $response->body()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getTrims exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get years available
     */
    public function getYears()
    {
        try {
            return Cache::remember('car_years', $this->cacheMinutes * 60, function () {
                $response = $this->http()->get("{$this->baseUrl}/years");

                if ($response->successful()) {
                    return $response->json() ?? [];
                }

                Log::error('CarAPI getYears failed', ['status' => $response->status()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getYears exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get detailed information about a specific trim
     */
    public function getTrimDetails(int $trimId)
    {
        try {
            return Cache::remember("car_trim_details_{$trimId}", $this->cacheMinutes * 60, function () use ($trimId) {
                $response = $this->http()->get("{$this->baseUrl}/trims/{$trimId}");

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['data'] ?? $data ?? null;
                }

                Log::error('CarAPI getTrimDetails failed', ['status' => $response->status()]);
                return null;
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getTrimDetails exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Search cars by various criteria
     */
    public function searchCars(array $filters = [])
    {
        try {
            $queryString = http_build_query($filters);
            $cacheKey = "car_search_" . md5($queryString);

            return Cache::remember($cacheKey, $this->cacheMinutes * 60, function () use ($queryString) {
                $response = $this->http()->get("{$this->baseUrl}/trims?{$queryString}");

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['data'] ?? $data ?? [];
                }

                Log::error('CarAPI searchCars failed', ['status' => $response->status()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI searchCars exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Clear all CarAPI cache
     */
    public function clearCache()
    {
        Cache::flush();
    }

    /**
     * Get bodies (body types)
     */
    public function getBodies()
    {
        try {
            return Cache::remember('car_bodies', $this->cacheMinutes * 60, function () {
                $response = $this->http()->get("{$this->baseUrl}/bodies");

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['data'] ?? $data ?? [];
                }

                Log::error('CarAPI getBodies failed', ['status' => $response->status()]);
                return [];
            });
        } catch (\Exception $e) {
            Log::error('CarAPI getBodies exception', ['message' => $e->getMessage()]);
            return [];
        }
    }
}
