<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesReviewService
{
    /**
     * Google Places API üzerinden işletme yorumlarını çeker ve veritabanına işler.
     *
     * @return array{success: bool, message: string, count: int}
     */
    public function sync(): array
    {
        $placeId = Setting::getValue('google_place_id');
        $apiKey = Setting::getValue('google_places_api_key');

        if (empty($placeId) || empty($apiKey)) {
            return [
                'success' => false,
                'message' => 'Google Place ID veya Places API anahtarı girilmemiş. Lütfen Site Ayarları sayfasından bu bilgileri tanımlayınız.',
                'count' => 0,
            ];
        }

        try {
            $response = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'name,rating,reviews,user_ratings_total',
                'language' => 'tr',
                'key' => $apiKey,
            ]);

            if ($response->failed()) {
                return [
                    'success' => false,
                    'message' => 'Google API sunucusuna bağlanırken HTTP hatası oluştu: ' . $response->status(),
                    'count' => 0,
                ];
            }

            $data = $response->json();

            if (($data['status'] ?? '') !== 'OK') {
                return [
                    'success' => false,
                    'message' => 'Google API hatası: ' . ($data['error_message'] ?? ($data['status'] ?? 'Bilinmeyen hata')),
                    'count' => 0,
                ];
            }

            $googleReviews = $data['result']['reviews'] ?? [];
            $importedCount = 0;

            foreach ($googleReviews as $gr) {
                if (empty($gr['text'])) {
                    continue;
                }

                $reviewedAt = ! empty($gr['time'])
                    ? Carbon::createFromTimestamp($gr['time'])
                    : now();

                Review::query()->updateOrCreate(
                    [
                        'customer_name' => $gr['author_name'] ?? 'Google Kullanıcısı',
                        'source' => 'google',
                    ],
                    [
                        'rating' => (int) ($gr['rating'] ?? 5),
                        'comment' => (string) $gr['text'],
                        'district' => 'Google Doğrulanmış Müşteri',
                        'is_verified' => true,
                        'is_active' => true,
                        'reviewed_at' => $reviewedAt,
                    ]
                );

                $importedCount++;
            }

            return [
                'success' => true,
                'message' => "Google Haritalar üzerinden {$importedCount} adet gerçek müşteri yorumu başarıyla senkronize edildi.",
                'count' => $importedCount,
            ];
        } catch (\Throwable $e) {
            Log::error('Google Places review sync error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Senkronizasyon sırasında beklenmeyen bir hata oluştu: ' . $e->getMessage(),
                'count' => 0,
            ];
        }
    }
}
