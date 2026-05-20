@extends('layouts.app')

@section('title', 'Hóa đơn ' . $invoice->invoice_number)

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Navigation -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <a href="{{ route('invoices.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">Hóa đơn</a>
                </li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-900 font-medium">{{ $invoice->invoice_number }}</li>
            </ol>
        </nav>

        <!-- Invoice Card -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
            <!-- Header with Actions -->
            <div class="flex justify-between items-start mb-8 pb-8 border-b border-gray-200">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Hóa đơn</h1>
                    <p class="text-2xl font-semibold text-blue-600">{{ $invoice->invoice_number }}</p>
                </div>
                <div class="text-right">
                    <a href="{{ route('invoices.download-pdf', $invoice->id) }}" 
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Tải xuống PDF
                    </a>
                </div>
            </div>

            <!-- Invoice Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Invoice Issuer -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-4">Từ</h3>
                    <div class="text-gray-900">
                        <p class="font-semibold text-lg">E-Learning Platform</p>
                        <p class="text-gray-600">Nền tảng học tập trực tuyến</p>
                        <p class="text-gray-600">support@elearning.vn</p>
                    </div>
                </div>

                <!-- Invoice To (Customer) -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-4">Tới</h3>
                    <div class="text-gray-900">
                        <p class="font-semibold text-lg">{{ $invoice->user_name }}</p>
                        <p class="text-gray-600">{{ $invoice->user_email }}</p>
                        <p class="text-gray-600">SĐT: {{ $invoice->customer_phone ?: data_get($invoice, 'order.user.phone', 'N/A') }}</p>
                        <p class="text-gray-600">Địa chỉ: {{ $invoice->customer_address ?: data_get($invoice, 'order.user.address', 'N/A') }}</p>
                    </div>
                </div>
            </div>

            <!-- Invoice Info -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 bg-gray-50 p-4 rounded-lg">
                <div>
                    <p class="text-sm text-gray-600">Ngày phát hành</p>
                    <p class="font-semibold text-gray-900">{{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Hạn thanh toán</p>
                    <p class="font-semibold text-gray-900">{{ $invoice->due_at ? $invoice->due_at->format('d/m/Y') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Trạng thái</p>
                    <p class="font-semibold">
                        @if($invoice->status === 'paid')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded">
                                ✓ Đã thanh toán
                            </span>
                        @elseif($invoice->status === 'issued')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded">
                                Đã phát hành
                            </span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded">
                                {{ $invoice->status }}
                            </span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Ngày thanh toán</p>
                    <p class="font-semibold text-gray-900">{{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : 'Chưa thanh toán' }}</p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-8 overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-gray-900">
                            <th class="text-left py-3 text-sm font-semibold text-gray-900">Mô tả</th>
                            <th class="text-right py-3 text-sm font-semibold text-gray-900 w-32">Đơn giá</th>
                            <th class="text-right py-3 text-sm font-semibold text-gray-900 w-32">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200">
                            <td class="py-4 text-gray-900">
                                <p class="font-semibold">{{ $invoice->course_title }}</p>
                                <p class="text-sm text-gray-600">Khóa học trực tuyến</p>
                            </td>
                            <td class="text-right py-4 text-gray-900">{{ number_format($invoice->course_price, 0, ',', '.') }} ₫</td>
                            <td class="text-right py-4 text-gray-900">{{ number_format($invoice->course_price, 0, ',', '.') }} ₫</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="flex justify-end mb-8">
                <div class="w-full md:w-1/3">
                    <div class="flex justify-between py-3 border-t-2 border-gray-900">
                        <p class="font-bold text-lg text-gray-900">Tổng cộng</p>
                        <p class="font-bold text-lg text-gray-900">{{ number_format($invoice->total_amount, 0, ',', '.') }} ₫</p>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($invoice->notes)
                <div class="bg-gray-50 p-4 rounded-lg mb-8">
                    <h3 class="font-semibold text-gray-900 mb-2">Ghi chú</h3>
                    <p class="text-gray-600">{{ $invoice->notes }}</p>
                </div>
            @endif

            <!-- Footer -->
            <div class="border-t border-gray-200 pt-6 text-center text-sm text-gray-600">
                <p>Cảm ơn bạn đã sử dụng dịch vụ của E-Learning Platform.</p>
                <p>Đây là hóa đơn điện tử. Vui lòng lưu giữ cho mục đích kế toán.</p>
                <p class="mt-4 text-xs text-gray-500">Được phát hành lúc: {{ $invoice->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('invoices.index') }}" 
               class="inline-flex items-center px-6 py-3 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                ← Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection
