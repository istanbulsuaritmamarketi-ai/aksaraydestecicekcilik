<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeatureFlag;
use App\Services\AiCardNoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiCardNoteController extends Controller
{
    public function generate(Request $request, AiCardNoteService $service): JsonResponse
    {
        if (! FeatureFlag::enabled('ai_card_note', true)) {
            return response()->json([
                'success' => false,
                'message' => 'Yapay zeka kart notu oluşturucu şu anda devre dışıdır.',
            ], 403);
        }

        $validated = $request->validate([
            'category' => ['required', 'string', 'in:romantik,dogum_gunu,ozur,tebrik,anne_baba,gecmis_olsun,tesekkur'],
            'tone' => ['nullable', 'string', 'in:samimi,siirsel,kisa,resmi'],
            'recipient_name' => ['nullable', 'string', 'max:100'],
            'keywords' => ['nullable', 'string', 'max:250'],
        ]);

        $category = $validated['category'];
        $tone = $validated['tone'] ?? 'samimi';
        $recipientName = $validated['recipient_name'] ?? null;
        $keywords = $validated['keywords'] ?? null;

        $result = $service->generate($category, $tone, $recipientName, $keywords);

        return response()->json([
            'success' => true,
            'note' => $result['note'],
            'alternatives' => $result['alternatives'],
        ]);
    }
}
