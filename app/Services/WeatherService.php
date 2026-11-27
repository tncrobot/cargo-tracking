<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getCurrentWeather(?string $city = null): array
    {
        $apiKey = config('services.openweather.key');

        $city = trim($city ?: config('services.openweather.city'));

        // Check API key
        if (empty($apiKey) || $apiKey === 'YOUR_API_KEY_HERE') {
            return [
                'success' => false,
                'message' => 'Weather API key is missing. Please configure OPENWEATHER_API_KEY in .env.',
                'weather' => null,
            ];
        }

        // Check city
        if (empty($city)) {
            return [
                'success' => false,
                'message' => 'Please enter a city name.',
                'weather' => null,
            ];
        }

        try {

            $response = Http::timeout(15)
                ->connectTimeout(10)
                ->acceptJson()
                ->get(
                    'https://api.openweathermap.org/data/2.5/weather',
                    [
                        'q' => $city,
                        'appid' => $apiKey,
                        'units' => 'metric',
                    ]
                );

            // API returned an error
            if ($response->failed()) {

                $status = $response->status();

                if ($status === 401) {
                    return [
                        'success' => false,
                        'message' => 'Invalid Weather API key. Please check OPENWEATHER_API_KEY in your .env file.',
                        'weather' => null,
                    ];
                }

                if ($status === 404) {
                    return [
                        'success' => false,
                        'message' => "City '{$city}' was not found.",
                        'weather' => null,
                    ];
                }

                return [
                    'success' => false,
                    'message' => 'Weather API returned an error. HTTP Status: ' . $status,
                    'weather' => null,
                ];
            }

            $data = $response->json();

            // Validate returned JSON
            if (
                !isset($data['name']) ||
                !isset($data['main']['temp']) ||
                !isset($data['main']['humidity']) ||
                !isset($data['weather'][0]['description']) ||
                !isset($data['wind']['speed'])
            ) {
                return [
                    'success' => false,
                    'message' => 'Weather API returned incomplete data.',
                    'weather' => null,
                ];
            }

            // Return processed weather information
            return [
                'success' => true,
                'message' => null,

                'weather' => [
                    'city' => $data['name'],

                    'temperature' =>
                        $data['main']['temp'],

                    'condition' =>
                        $data['weather'][0]['description'],

                    'humidity' =>
                        $data['main']['humidity'],

                    'wind_speed' =>
                        $data['wind']['speed'],
                ],
            ];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {

            return [
                'success' => false,
                'message' => 'Unable to connect to the weather service. Check your internet connection or OpenWeather service.',
                'weather' => null,
            ];

        } catch (\Throwable $e) {

            return [
                'success' => false,
                'message' => 'Weather service is temporarily unavailable.',
                'weather' => null,
            ];
        }
    }
}