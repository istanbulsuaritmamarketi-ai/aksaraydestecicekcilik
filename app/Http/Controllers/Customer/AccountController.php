<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $orders = Order::query()
            // Telefon numarası doğrulanmadığı için siparişler yalnızca hesaba göre listelenir.
            ->where('user_id', $user->id)
            ->with(['items'])
            ->latest('id')
            ->get();

        $activeOrdersCount = $orders
            ->whereNotIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled])
            ->count();

        $totalOrdersCount = $orders->count();

        return view('customer.account', compact('user', 'orders', 'activeOrdersCount', 'totalOrdersCount'));
    }
}
