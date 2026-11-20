<?php

namespace App\Http\Controllers;

use App\Models\DigitalCard;
use App\Models\FeatureFlag;
use Illuminate\View\View;

class DigitalCardController extends Controller
{
    public function show(string $token): View
    {
        if (! FeatureFlag::enabled('qr_digital_card', true)) {
            abort(404, 'Dijital kart modülü şu anda aktif değildir.');
        }

        $digitalCard = DigitalCard::where('qr_token', $token)
            ->with('order')
            ->firstOrFail();

        $digitalCard->recordView();

        return view('storefront.digital_card.show', compact('digitalCard'));
    }
}
