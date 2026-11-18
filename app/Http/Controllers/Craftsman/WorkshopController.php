<?php

namespace App\Http\Controllers\Craftsman;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(): View
    {
        return view('craftsman.index');
    }
}
