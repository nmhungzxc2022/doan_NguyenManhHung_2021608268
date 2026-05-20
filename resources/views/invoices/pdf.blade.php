<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1f2937;
            line-height: 1.45;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }

        .page {
            position: relative;
            width: 100%;
            background: #ffffff;
            padding: 40px 34px;
        }

        .shape {
            display: none;
        }

        .shape.top-left {
            display: none;
        }

        .shape.top-right {
            display: none;
        }

        .shape.bottom-left {
            display: none;
        }

        .shape.bottom-center {
            display: none;
        }

        .sheet {
            position: relative;
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            padding: 0;
            border: 1px solid #e5e7eb;
        }

        .sheet-corner {
            display: none;
        }

        .top-bar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            padding: 34px 34px 0 34px;
        }

        .brand-wrap {
            width: 55%;
            vertical-align: top;
        }

        .brand-box {
            display: inline-block;
            vertical-align: top;
            margin-right: 12px;
            width: 54px;
            height: 54px;
            border: 2px solid #39529a;
            border-radius: 8px;
            text-align: center;
            line-height: 50px;
            color: #39529a;
            font-size: 22px;
            font-weight: 700;
        }

        .brand-text {
            display: inline-block;
            vertical-align: top;
            padding-top: 4px;
        }

        .brand-name {
            font-size: 22px;
            line-height: 1;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #111827;
        }

        .website {
            text-align: right;
            font-size: 15px;
            font-weight: 700;
            color: #111827;
        }

        .invoice-head {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            padding: 0 34px;
        }

        .invoice-meta {
            width: 60%;
            vertical-align: middle;
            font-size: 15px;
            color: #111827;
        }

        .invoice-meta .label {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .invoice-title {
            width: 40%;
            vertical-align: middle;
            text-align: right;
            font-size: 32px;
            line-height: 1;
            font-weight: 700;
            color: #111827;
            letter-spacing: 0.5px;
        }

        .divider {
            border-top: 2px solid #d1d5db;
            margin: 18px 34px;
        }

        .customer-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 0.2px;
            padding: 0 34px;
        }

        .customer-lines {
            font-size: 14px;
            margin-bottom: 3px;
            padding: 0 34px;
        }

        .customer-lines strong {
            font-weight: 700;
        }

        .section-gap {
            height: 0;
        }

        .items-table {
            width: calc(100% - 68px);
            border-collapse: collapse;
            margin: 12px 34px 0;
        }

        .items-table thead th {
            font-size: 14px;
            font-weight: 700;
            color: #202020;
            padding: 10px 0 10px;
            border-top: 2px solid #d1d5db;
            border-bottom: 2px solid #d1d5db;
            text-align: left;
        }

        .items-table tbody td {
            font-size: 15px;
            padding: 14px 0 12px;
            vertical-align: top;
        }

        .items-table tbody tr + tr td {
            border-top: 1px solid rgba(67, 94, 168, 0.12);
        }

        .item-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .item-desc {
            font-size: 14px;
            color: #4b5563;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            width: calc(100% - 68px);
            border-collapse: collapse;
            margin: 12px 34px 12px;
        }

        .summary .left-note {
            width: 48%;
            vertical-align: top;
            font-size: 14px;
            color: #202020;
            padding-right: 20px;
        }

        .summary .total-box {
            width: 52%;
            vertical-align: middle;
            text-align: right;
            color: #1f2937;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .payment-title {
            margin-top: 34px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .payment-box {
            margin-top: 12px;
            font-size: 15px;
            line-height: 1.55;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            font-weight: 400;
            padding: 24px 34px 34px;
            border-top: 1px solid #e5e7eb;
            margin-top: 20px;
        }

        .footer span {
            font-weight: 400;
        }

        .muted {
            color: #4b5563;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            background: #435ea8;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="shape top-left"></div>
        <div class="shape top-right"></div>
        <div class="shape bottom-left"></div>
        <div class="shape bottom-center"></div>

        <div class="sheet">
            <div class="sheet-corner"></div>

            @php
                $companyName = 'E-learning';
                $companyWebsite = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost';
                $brandInitial = mb_substr($companyName, 0, 1, 'UTF-8');
                $invoiceDate = $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : now()->format('d/m/Y');
                $dueDate = $invoice->due_at ? $invoice->due_at->format('d/m/Y') : 'N/A';
                $phone = $invoice->customer_phone ?: data_get($invoice, 'order.user.phone', 'N/A');
                $address = $invoice->customer_address ?: data_get($invoice, 'order.user.address', 'N/A');
                $companyCustomer = $invoice->user_name ?: 'Khách hàng';
                $lineItems = [
                    [
                        'name' => $invoice->course_title,
                        'description' => 'Khóa học trực tuyến',
                        'quantity' => 1,
                        'unit_price' => (float) $invoice->course_price,
                        'total' => (float) $invoice->course_price,
                    ],
                ];
            @endphp

            <table class="top-bar">
                <tr>
                    <td class="brand-wrap">
                        <div class="brand-box">{{ $brandInitial }}</div>
                        <div class="brand-text">
                            <div class="brand-name">{{ $companyName }}</div>
                        </div>
                    </td>
                    <td class="website">{{ $companyWebsite }}</td>
                </tr>
            </table>

            <table class="invoice-head">
                <tr>
                    <td class="invoice-meta">
                        <div class="label">Hóa đơn số {{ $invoice->invoice_number }}</div>
                        <div>{{ $invoiceDate }}</div>
                    </td>
                    <td class="invoice-title">HÓA ĐƠN</td>
                </tr>
            </table>

            <div class="divider"></div>

            <div class="customer-name">{{ $companyCustomer }}</div>
            <div class="customer-lines"><strong>Số điện thoại của khách hàng:</strong> {{ $phone }}</div>
            <div class="customer-lines"><strong>Địa chỉ của khách hàng:</strong> {{ $address }}</div>

            <div class="divider" style="margin-top: 28px;"></div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 60%;">KHÓA HỌC</th>
                        <th class="text-center" style="width: 20%;">ĐƠN GIÁ</th>
                        <th class="text-right" style="width: 20%;">THÀNH TIỀN</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lineItems as $item)
                        <tr>
                            <td>
                                <div class="item-name">{{ $item['name'] }}</div>
                                <div class="item-desc">{{ $item['description'] }}</div>
                            </td>
                            <td class="text-center">{{ number_format($item['unit_price'], 0, ',', '.') }}đ</td>
                            <td class="text-right">{{ number_format($item['total'], 0, ',', '.') }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider" style="margin-top: 14px; margin-bottom: 16px;"></div>

            <table class="summary">
                <tr>
                    <td class="left-note">
                        <div>Tổng phụ: {{ number_format($invoice->course_price, 0, ',', '.') }}đ</div>
                        <div>Thuế (8%): {{ number_format(max(0, (float) $invoice->total_amount - (float) $invoice->course_price), 0, ',', '.') }}đ</div>
                    </td>
                    <td class="total-box">TỔNG CỘNG: {{ number_format($invoice->total_amount, 0, ',', '.') }}đ</td>
                </tr>
            </table>

            @if(!empty($invoice->notes))
                <div style="padding: 0 34px 12px; margin-bottom: 8px;" class="muted">{{ $invoice->notes }}</div>
            @endif

            <!-- Payment Info Section -->
            <div style="margin: 18px 34px 0; padding: 12px 14px; background: #f3f4f6; border-left: 4px solid #1f2937;">
                <div style="font-size: 12px; color: #374151; line-height: 1.6;">
                    <strong>Tài khoản thanh toán:</strong> NGUYEN VAN A
                </div>
                <div style="font-size: 12px; color: #374151; line-height: 1.6;">
                    <strong>Thời gian giao dịch:</strong> {{ $invoiceDate }}
                </div>
            </div>

            <div class="footer">
                <span>{{ strtolower($companyWebsite) }} | 123 Đường ABC, Thành phố DEF | +84 912 345 678</span>
            </div>
        </div>
    </div>
</body>
</html>
