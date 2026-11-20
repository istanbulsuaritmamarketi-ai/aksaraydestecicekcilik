<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    public function distanceSales(): View
    {
        return view('storefront.legal.distance_sales');
    }

    public function preInformation(): View
    {
        return view('storefront.legal.pre_information');
    }

    public function kvkk(): View
    {
        return view('storefront.legal.kvkk');
    }

    public function deliveryReturns(): View
    {
        return view('storefront.legal.delivery_returns');
    }

    public function contact(): View
    {
        return view('storefront.legal.contact');
    }
}
