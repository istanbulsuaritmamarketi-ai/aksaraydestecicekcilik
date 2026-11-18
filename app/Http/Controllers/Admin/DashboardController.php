<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\FeatureFlag;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'flags' => FeatureFlag::query()->orderBy('sort_order')->get(),
            'userCount' => User::query()->count(),
            'orderStatuses' => OrderStatus::cases(),
        ]);
    }
}
