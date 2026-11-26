<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\CustomBouquetItem;
use App\Models\FeatureFlag;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        // Sipariş ve Ciro İstatistikleri
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $todayRevenue = (float) Order::whereDate('created_at', $today)
            ->where('status', '!=', OrderStatus::Cancelled)
            ->sum('total_amount');

        $monthOrdersCount = Order::whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->count();
        $monthRevenue = (float) Order::whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->where('status', '!=', OrderStatus::Cancelled)
            ->sum('total_amount');

        $totalOrdersCount = Order::count();
        $totalRevenue = (float) Order::where('status', '!=', OrderStatus::Cancelled)->sum('total_amount');

        // Atölye & Kurye Canlı Durumları
        $pendingOrdersCount = Order::where('status', OrderStatus::Pending)->count();
        $preparingOrdersCount = Order::where('status', OrderStatus::Preparing)->count();
        $photoReviewOrdersCount = Order::where('status', OrderStatus::PhotoReview)->count();
        $onDeliveryOrdersCount = Order::where('status', OrderStatus::OnDelivery)->count();
        $deliveredTodayCount = Order::where('status', OrderStatus::Delivered)
            ->whereDate('updated_at', $today)
            ->count();

        // Müşteri onayı bekleyen kritik siparişler
        $urgentPhotoReviews = Order::where('status', OrderStatus::PhotoReview)
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $unpaidBankTransfers = Order::where('payment_method', PaymentMethod::BankTransfer)
            ->where('payment_status', PaymentStatus::Pending)
            ->where('status', '!=', OrderStatus::Cancelled)
            ->count();

        // En son 8 sipariş
        $recentOrders = Order::query()
            ->with(['items', 'deliveryRegion', 'deliveryTimeSlot'])
            ->latest('id')
            ->limit(8)
            ->get();

        // Katalog ve Atölye Özetleri
        $productCount = Product::count();
        $bouquetItemCount = CustomBouquetItem::where('is_active', true)->count();
        $pendingReviewsCount = Review::where('is_approved', false)->count();
        $totalReviewsCount = Review::where('is_approved', true)->count();
        $customerCount = User::where('role', 'customer')->count();
        $minBouquetStems = (int) Setting::getValue('custom_bouquet_min_stems', 5);

        return view('admin.dashboard', [
            'todayOrdersCount' => $todayOrdersCount,
            'todayRevenue' => $todayRevenue,
            'monthOrdersCount' => $monthOrdersCount,
            'monthRevenue' => $monthRevenue,
            'totalOrdersCount' => $totalOrdersCount,
            'totalRevenue' => $totalRevenue,
            'pendingOrdersCount' => $pendingOrdersCount,
            'preparingOrdersCount' => $preparingOrdersCount,
            'photoReviewOrdersCount' => $photoReviewOrdersCount,
            'onDeliveryOrdersCount' => $onDeliveryOrdersCount,
            'deliveredTodayCount' => $deliveredTodayCount,
            'urgentPhotoReviews' => $urgentPhotoReviews,
            'unpaidBankTransfers' => $unpaidBankTransfers,
            'recentOrders' => $recentOrders,
            'productCount' => $productCount,
            'bouquetItemCount' => $bouquetItemCount,
            'pendingReviewsCount' => $pendingReviewsCount,
            'totalReviewsCount' => $totalReviewsCount,
            'customerCount' => $customerCount,
            'minBouquetStems' => $minBouquetStems,
            'flags' => FeatureFlag::query()->orderBy('sort_order')->get(),
            'userCount' => User::query()->count(),
            'orderStatuses' => OrderStatus::cases(),
        ]);
    }
}
