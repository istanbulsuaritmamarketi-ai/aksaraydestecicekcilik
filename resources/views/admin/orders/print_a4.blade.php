<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A4 Fiş & Kart Notu #{{ $order->order_number }} — Deste Çiçekçilik</title>
    <style>
        /* A4 Sayfa Yapısı */
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #111827;
            background: #f3f4f6;
            line-height: 1.35;
            font-size: 11px;
        }

        .screen-bar {
            background: #18201a;
            color: #ffffff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .screen-bar button {
            background: #1f6f43;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
        }

        .screen-bar button:hover {
            background: #185a36;
        }

        .screen-bar a {
            color: #d1d5db;
            text-decoration: none;
            font-size: 13px;
            margin-right: 15px;
        }

        .a4-page {
            width: 210mm;
            min-height: 297mm;
            max-height: 297mm;
            margin: 15px auto;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            padding: 8mm 10mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Üst Bölüm: Atölye Hazırlık & Kurye Dağıtım Fişi */
        .section-workshop {
            flex: 0 0 138mm;
            max-height: 138mm;
            overflow: hidden;
            border-bottom: 2px dashed #9ca3af;
            padding-bottom: 6mm;
            position: relative;
        }

        /* Kesim / Katlama Çizgisi */
        .cut-line {
            text-align: center;
            margin: 3mm 0;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            position: relative;
        }

        .cut-line span {
            background: #fff;
            padding: 0 10px;
            position: relative;
            z-index: 1;
        }

        /* Alt Bölüm: Katlanabilir Çiçek Kart Notu */
        .section-card {
            flex: 0 0 132mm;
            max-height: 132mm;
            border: 2px solid #2d5a3c;
            border-radius: 8px;
            padding: 8mm 12mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #fdfcf9;
            position: relative;
            box-shadow: inset 0 0 0 4px #f4eee2;
        }

        /* Ortak Tablolar & Izgaralar */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #1f6f43;
            letter-spacing: -0.5px;
        }

        .order-badge {
            display: inline-block;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
        }

        .delivery-highlight {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 6px;
        }

        .info-box {
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            padding: 5px 8px;
            background: #fafafa;
        }

        .info-box-title {
            font-size: 9px;
            text-transform: uppercase;
            font-weight: 800;
            color: #6b7280;
            margin-bottom: 2px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 2px;
        }

        .info-box-text {
            font-size: 11px;
            color: #111827;
        }

        .info-box-text strong {
            font-size: 12px;
        }

        /* Ürün Listesi */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 10.5px;
        }

        .items-table th {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 3px 6px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .items-table td {
            border: 1px solid #e5e7eb;
            padding: 3px 6px;
            vertical-align: middle;
        }

        .totals-table {
            width: 45%;
            margin-left: auto;
            border-collapse: collapse;
            font-size: 10px;
        }

        .totals-table td {
            padding: 1px 4px;
        }

        .totals-table tr.total-row td {
            font-size: 12px;
            font-weight: 800;
            color: #1f6f43;
            border-top: 1px solid #111827;
            padding-top: 2px;
        }

        .checklist {
            display: flex;
            gap: 12px;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px dotted #d1d5db;
            font-size: 9.5px;
            font-weight: 600;
            color: #4b5563;
        }

        .check-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .check-square {
            display: inline-block;
            width: 11px;
            height: 11px;
            border: 1.5px solid #4b5563;
            border-radius: 2px;
        }

        /* Kart Notu Özel Stilleri */
        .card-inner-frame {
            border: 1px solid #d4c5a9;
            padding: 12mm 14mm;
            border-radius: 4px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .card-brand-header {
            text-align: center;
            border-bottom: 1px solid #ecdcc4;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .card-brand-name {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 16px;
            letter-spacing: 2px;
            color: #1f6f43;
            font-weight: bold;
            text-transform: uppercase;
        }

        .card-brand-sub {
            font-size: 8.5px;
            letter-spacing: 1.5px;
            color: #8c7355;
            text-transform: uppercase;
        }

        .card-message-body {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 15px;
            line-height: 1.6;
            color: #2b1f14;
            text-align: center;
            font-style: italic;
            padding: 8px 16px;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-signature {
            text-align: right;
            padding-top: 10px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 13px;
            font-weight: 600;
            color: #4a3828;
            border-top: 1px solid #ecdcc4;
        }

        .card-footer-note {
            text-align: center;
            font-size: 8px;
            color: #9c8e7d;
            margin-top: 6px;
            letter-spacing: 0.5px;
        }

        @media print {
            body {
                background: #ffffff;
            }
            .screen-bar, .no-print {
                display: none !important;
            }
            .a4-page {
                margin: 0 !important;
                box-shadow: none !important;
                width: 100% !important;
                height: 100% !important;
                max-height: none !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>

    {{-- Ekran Kontrol Çubuğu (Yazdırmada Gizlenir) --}}
    <div class="screen-bar no-print">
        <div>
            <span style="font-weight: 700; font-size: 14px;">Deste Çiçekçilik — A4 Fiş & Kart Baskı Önizleme</span>
            <span style="font-size: 12px; color: #9ca3af; margin-left: 10px;">(Sipariş #{{ $order->order_number }})</span>
        </div>
        <div>
            <a href="{{ route('admin.orders.show', $order) }}">← Sipariş Detayına Dön</a>
            <button onclick="window.print()">🖨️ Sayfayı Yazdır (A4)</button>
        </div>
    </div>

    {{-- A4 Ana Sayfası --}}
    <div class="a4-page">

        {{-- ÜST YARI: ATÖLYE HAZIRLIK & KURYE DAĞITIM FİŞİ --}}
        <div class="section-workshop">
            <table class="header-table">
                <tr>
                    <td style="width: 55%;">
                        <div class="brand-title">DESTE ÇİÇEKÇİLİK</div>
                        <div style="font-size: 9.5px; color: #4b5563;">Aksaray Çiçek Atölyesi • Sipariş & Kurye Fişi</div>
                    </td>
                    <td style="text-align: right; width: 45%;">
                        <div class="order-badge">NO: #{{ $order->order_number }}</div>
                        <div style="margin-top: 3px;">
                            <span class="delivery-highlight">
                                📅 {{ \Carbon\Carbon::parse($order->delivery_date)->format('d.m.Y') }} | {{ $order->deliveryTimeSlot?->name_label ?? $order->delivery_time_slot }}
                            </span>
                        </div>
                    </td>
                </tr>
            </table>

            {{-- Alıcı & Sipariş Veren Bilgileri --}}
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-box-title">🌸 ALICI BİLGİLERİ (TESLİMAT)</div>
                    <div class="info-box-text">
                        <strong>{{ $order->recipient_name }}</strong> &nbsp;—&nbsp; 📞 {{ $order->recipient_phone }}<br>
                        <strong>Bölge:</strong> {{ $order->deliveryRegion?->name ?? 'Aksaray Merkez' }} / {{ $order->delivery_city }}<br>
                        <strong>Adres:</strong> {{ $order->delivery_address }}<br>
                        @if($order->delivery_building_no || $order->delivery_notes)
                            <span style="color: #4b5563;"><em>Tarif / Not:</em> {{ $order->delivery_building_no }} {{ $order->delivery_notes }}</span>
                        @endif
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-box-title">👤 SİPARİŞ VEREN & ÖDEME BİLGİSİ</div>
                    <div class="info-box-text">
                        <strong>{{ $order->customer_name }}</strong> &nbsp;—&nbsp; 📞 {{ $order->customer_phone }}<br>
                        <strong>Sipariş Tarihi:</strong> {{ $order->created_at->format('d.m.Y H:i') }}<br>
                        <strong>Ödeme Şekli:</strong> {{ $order->payment_method->label() }}<br>
                        <strong>Ödeme Durumu:</strong>
                        <span style="font-weight: 700; color: {{ $order->payment_status === \App\Enums\PaymentStatus::Paid ? '#065f46' : '#92400e' }};">
                            {{ $order->payment_status->label() }}
                        </span>
                        @if($order->is_anonymous)
                            <div style="margin-top: 2px; color: #b45309; font-weight: 700;">🔒 İSİMSİZ GÖNDERİCİ (Alıcıya bildirilmez)</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kalemler Tablosu --}}
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Hazırlanacak Ürün / Çiçek</th>
                        <th style="width: 25%;">Boyut / Varyant</th>
                        <th style="width: 10%; text-align: center;">Adet</th>
                        <th style="width: 15%; text-align: right;">Tutar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><strong>{{ $item->product_name }}</strong></td>
                            <td>{{ $item->variant_name ?: 'Standart' }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ $item->quantity }}</td>
                            <td style="text-align: right; font-weight: 700;">{{ number_format((float) $item->line_total, 2, ',', '.') }} ₺</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Alt Notlar & Fiyat Özeti --}}
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: top; width: 55%;">
                        @if($order->workshop_notes)
                            <div style="background: #fffbeb; border: 1px solid #fef3c7; padding: 4px 6px; border-radius: 4px; font-size: 10px; color: #92400e;">
                                <strong>⚠️ Usta Notu:</strong> {{ $order->workshop_notes }}
                            </div>
                        @endif
                        <div class="checklist">
                            <span class="check-item"><span class="check-square"></span> Çiçek Hazırlandı</span>
                            <span class="check-item"><span class="check-square"></span> Fotoğraf Çekildi</span>
                            <span class="check-item"><span class="check-square"></span> Kart İliştirildi</span>
                            <span class="check-item"><span class="check-square"></span> Kurye Teslim</span>
                        </div>
                    </td>
                    <td style="vertical-align: top; width: 45%;">
                        <table class="totals-table">
                            <tr>
                                <td style="text-align: right; color: #6b7280;">Ara Toplam:</td>
                                <td style="text-align: right; font-weight: 600;">{{ number_format((float) $order->subtotal, 2, ',', '.') }} ₺</td>
                            </tr>
                            <tr>
                                <td style="text-align: right; color: #6b7280;">Teslimat:</td>
                                <td style="text-align: right; font-weight: 600;">
                                    {{ (float) $order->delivery_fee > 0 ? number_format((float) $order->delivery_fee, 2, ',', '.') . ' ₺' : '0,00 ₺' }}
                                </td>
                            </tr>
                            @if((float) $order->slot_fee > 0)
                                <tr>
                                    <td style="text-align: right; color: #6b7280;">Özel Saat:</td>
                                    <td style="text-align: right; font-weight: 600;">{{ number_format((float) $order->slot_fee, 2, ',', '.') }} ₺</td>
                                </tr>
                            @endif
                            <tr class="total-row">
                                <td style="text-align: right;">TOPLAM:</td>
                                <td style="text-align: right;">{{ $order->formatted_total }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ORTA KESİM / KATLAMA ÇİZGİSİ --}}
        <div class="cut-line">
            <span>✂ - - - - - - BURADAN KESİNİZ VEYA KATLAYINIZ (ZARFLI ÇİÇEK KART NOTU) - - - - - - ✂</span>
        </div>

        {{-- ALT YARI: ZARFLI ÇİÇEK KART NOTU --}}
        <div class="section-card">
            <div class="card-inner-frame">
                {{-- Kart Başlığı & Zarif Çiçek Damgası --}}
                <div class="card-brand-header">
                    <div style="font-size: 15px; margin-bottom: 2px;">🌸</div>
                    <div class="card-brand-name">DESTE ÇİÇEKÇİLİK</div>
                    <div class="card-brand-sub">Özel Duygu Kartı • Aksaray</div>
                </div>

                {{-- Kart Mesajı --}}
                <div class="card-message-body">
                    @if($order->card_note)
                        <div>
                            "{{ $order->card_note }}"
                        </div>
                    @else
                        <div style="color: #9c8e7d; font-size: 13px;">
                            (Bu buket için özel kart notu eklenmemiştir)
                        </div>
                    @endif
                </div>

                {{-- Gönderici İmzası --}}
                <div class="card-signature">
                    @if($order->is_anonymous)
                        — Bir Dostunuz
                    @else
                        — {{ $order->card_sender_name ?: $order->customer_name }}
                    @endif
                </div>

                @if($order->digitalCard)
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 4px; padding: 4px 8px; background: #fff; border: 1px dashed #ecdcc4; border-radius: 6px;">
                        <img src="{{ $order->digitalCard->qr_code_image_url }}" alt="QR Dijital Mesaj" style="width: 44px; height: 44px;">
                        <div style="text-align: left; font-size: 8px; color: #4a3828; line-height: 1.25;">
                            <strong>📱 Özel Dijital Sürpriz Mesajı</strong><br>
                            Kameranızla QR kodu okutarak size bırakılan özel mektubu açabilirsiniz.
                        </div>
                    </div>
                @endif

                <div class="card-footer-note">
                    Deste Çiçekçilik • En Güzel Duygularınız İçin Özenle Hazırlandı
                </div>
            </div>
        </div>

    </div>

</body>
</html>
