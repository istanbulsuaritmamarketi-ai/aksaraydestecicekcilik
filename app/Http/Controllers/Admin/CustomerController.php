<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'all');
        if (! in_array($tab, ['all', 'registered'], true)) {
            $tab = 'all';
        }
        $search = trim((string) $request->query('q', ''));

        $registeredQuery = User::query()
            ->where('role', UserRole::Customer)
            ->withCount('orders')
            ->withSum('orders', 'total_amount');

        if ($search !== '') {
            $registeredQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $registeredUsers = $registeredQuery
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'uye_sayfa')
            ->withQueryString();

        // Sipariş veren tüm müşterileri telefon numarasına göre tekilleştir (üye + misafir)
        $orderQuery = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->select([
                DB::raw('MAX(customer_name) as customer_name'),
                DB::raw('customer_phone'),
                DB::raw('MAX(customer_email) as customer_email'),
                DB::raw('MAX(user_id) as user_id'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total_spent'),
                DB::raw('MAX(created_at) as last_order_at'),
                DB::raw('MAX(order_number) as last_order_number'),
            ])
            ->groupBy('customer_phone');

        if ($search !== '') {
            $orderQuery->havingRaw(
                'MAX(customer_name) LIKE ? OR customer_phone LIKE ? OR COALESCE(MAX(customer_email), "") LIKE ?',
                ["%{$search}%", "%{$search}%", "%{$search}%"]
            );
        }

        $orderCustomers = $orderQuery
            ->orderByDesc('last_order_at')
            ->paginate(20, ['*'], 'musteri_sayfa')
            ->withQueryString();

        $totalRegistered = User::where('role', UserRole::Customer)->count();
        $totalUniqueOrderCustomers = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->distinct('customer_phone')
            ->count('customer_phone');
        $totalOrdersRevenue = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->sum('total_amount');

        return view('admin.customers.index', compact(
            'tab',
            'search',
            'registeredUsers',
            'orderCustomers',
            'totalRegistered',
            'totalUniqueOrderCustomers',
            'totalOrdersRevenue'
        ));
    }

    public function toggle(User $customer): RedirectResponse
    {
        if (! $customer->isCustomer()) {
            return back()->withErrors(['customer' => 'Yalnızca müşteri hesaplarının durumu değiştirilebilir.']);
        }

        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('status', "{$customer->name} hesabının durumu güncellendi.");
    }

    public function destroy(User $customer): RedirectResponse
    {
        if (! $customer->isCustomer()) {
            return back()->withErrors(['customer' => 'Yönetici veya usta hesapları buradan silinemez.']);
        }

        $name = $customer->name;
        DB::transaction(function () use ($customer) {
            Order::where('user_id', $customer->id)->update(['user_id' => null]);
            $customer->delete();
        });

        return back()->with('status', "{$name} adlı üye hesabı silindi (sipariş geçmişi korundu).");
    }
}
