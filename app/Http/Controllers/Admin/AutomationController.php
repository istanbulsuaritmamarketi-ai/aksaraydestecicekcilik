<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PayTRService;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutomationController extends Controller
{
    public function index(PayTRService $paytr): View
    {
        $settings = Setting::allCached();
        $recentLogs = WhatsAppService::recentLogs();
        $paytrSimulated = $paytr->isSimulatedMode();
        $paytrTestMode = $paytr->isTestMode();

        return view('admin.automations.index', compact(
            'settings',
            'recentLogs',
            'paytrSimulated',
            'paytrTestMode'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $allowed = [
            'whatsapp_number',
            'whatsapp_gateway_driver',
            'whatsapp_gateway_url',
            'whatsapp_gateway_instance',
            'whatsapp_gateway_token',
            'paytr_mode',
            'paytr_merchant_id',
            'paytr_merchant_key',
            'paytr_merchant_salt',
            'cash_on_delivery_enabled',
            'min_order_amount',
            'custom_bouquet_min_stems',
            'bank_name',
            'bank_account_holder',
            'bank_iban',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                $value = trim((string) $request->input($key));
                if ($key === 'whatsapp_gateway_driver' && ! in_array($value, ['manual', 'ultramsg'], true)) {
                    $value = 'manual';
                }
                Setting::setValue($key, $value);
            }
        }

        if ($request->has('whatsapp_section_submitted')) {
            Setting::setValue('whatsapp_auto_send_order', $request->boolean('whatsapp_auto_send_order') ? '1' : '0');
            Setting::setValue('whatsapp_auto_send_admin', $request->boolean('whatsapp_auto_send_admin') ? '1' : '0');
            Setting::setValue('whatsapp_auto_send_photo', $request->boolean('whatsapp_auto_send_photo') ? '1' : '0');
            Setting::setValue('whatsapp_auto_send_delivery', $request->boolean('whatsapp_auto_send_delivery') ? '1' : '0');
            Setting::setValue('whatsapp_auto_send_delivered', $request->boolean('whatsapp_auto_send_delivered') ? '1' : '0');
        }

        Setting::clearCache();

        return redirect()
            ->route('admin.automations.index', ['tab' => $request->input('active_tab', 'paytr')])
            ->with('status', 'PayTR ve WhatsApp otomasyon ayarları kaydedildi.');
    }

    public function testPaytr(Request $request, PayTRService $paytr): RedirectResponse
    {
        $result = $paytr->testConnection($request->ip());

        if ($result['success']) {
            return redirect()
                ->route('admin.automations.index', ['tab' => 'paytr'])
                ->with('status', $result['message']);
        }

        return redirect()
            ->route('admin.automations.index', ['tab' => 'paytr'])
            ->withErrors(['paytr_test' => $result['message']]);
    }

    public function testWhatsApp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_phone' => ['required', 'string', 'min:10', 'max:25'],
            'test_message' => ['nullable', 'string', 'max:500'],
        ], [
            'test_phone.required' => 'Test göndermek için telefon numarası yazınız.',
        ]);

        $siteName = Setting::getValue('site_name', 'Deste Çiçekçilik');
        $message = trim((string) ($validated['test_message'] ?? ''));
        if ($message === '') {
            $message = "Test Bildirimi — {$siteName} WhatsApp otomasyon bağlantısı başarıyla çalışıyor.";
        }

        $driver = Setting::getValue('whatsapp_gateway_driver', 'manual');

        if ($driver === 'manual') {
            $waUrl = WhatsAppService::buildWaMeUrl($validated['test_phone'], $message);

            return redirect()
                ->route('admin.automations.index', ['tab' => 'whatsapp'])
                ->with('status', 'Şu an Manuel (wa.me) modundasınız. Otomatik API göndermek için yukarıdan bir sağlayıcı seçip kaydedin.')
                ->with('test_wa_url', $waUrl);
        }

        $result = WhatsAppService::sendAutomated($validated['test_phone'], $message);

        if ($result['success']) {
            return redirect()
                ->route('admin.automations.index', ['tab' => 'whatsapp'])
                ->with('status', 'Test mesajı gönderildi! (' . WhatsAppService::sanitizePhone($validated['test_phone']) . ' — ' . strtoupper($driver) . ')');
        }

        return redirect()
            ->route('admin.automations.index', ['tab' => 'whatsapp'])
            ->withErrors(['whatsapp_test' => 'Gönderilemedi (' . strtoupper($driver) . '): ' . ($result['message'] ?? 'Bilinmeyen hata')]);
    }
}
