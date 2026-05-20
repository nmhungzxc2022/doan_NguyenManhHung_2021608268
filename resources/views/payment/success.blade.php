@extends('layouts.app')

@section('title', 'Hóa đơn')

@section('content')
@if(isset($invoice))
<div class="py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800">
                    Thanh toán thành công! Bạn đã mua khóa học <strong>{{ $order->course->title }}</strong> thành công.
                </p>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="mb-6">
            <a href="{{ route('invoices.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">← Quay lại danh sách hóa đơn</a>
        </div>

        <!-- Invoice Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <!-- Header -->
            <div class="flex justify-between items-start mb-8 pb-6 border-b">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Hóa đơn</h1>
                    <p class="text-gray-600 mt-1">{{ $invoice->invoice_number }}</p>
                </div>
                <div>
                    <a href="{{ route('invoices.download-pdf', $invoice->id) }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        ⬇️ Tải PDF
                    </a>
                </div>
            </div>

            <!-- From/To Section -->
            <div class="grid grid-cols-2 gap-12 mb-8">
                <!-- From -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-2">Từ</h3>
                    <p class="text-gray-700">E-Learning Platform</p>
                    <p class="text-gray-600 text-sm">Platform học tập trực tuyến</p>
                </div>
                <!-- To -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-2">Khách hàng</h3>
                    <p class="text-gray-700">{{ $invoice->user_name }}</p>
                    <p class="text-gray-600 text-sm">{{ $invoice->user_email }}</p>
                    <p class="text-gray-600 text-sm">SĐT: {{ $invoice->customer_phone ?: data_get($invoice, 'order.user.phone', 'N/A') }}</p>
                    <p class="text-gray-600 text-sm">Địa chỉ: {{ $invoice->customer_address ?: data_get($invoice, 'order.user.address', 'N/A') }}</p>
                </div>
            </div>

            <!-- Invoice Info Grid -->
            <div class="grid grid-cols-4 gap-4 mb-8 p-4 bg-gray-50 rounded-lg">
                <div>
                    <p class="text-gray-600 text-sm">Ngày phát hành</p>
                    <p class="text-gray-900 font-medium">{{ $invoice->issued_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Hạn thanh toán</p>
                    <p class="text-gray-900 font-medium">{{ $invoice->due_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Trạng thái</p>
                    <p class="text-gray-900 font-medium">
                        @if($invoice->status === 'paid')
                            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Đã thanh toán</span>
                        @elseif($invoice->status === 'issued')
                            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Đã phát hành</span>
                        @elseif($invoice->status === 'draft')
                            <span class="inline-block bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">Bản nháp</span>
                        @else
                            <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">{{ $invoice->status }}</span>
                        @endif
                    </p>
                </div>
                @if($invoice->paid_at)
                <div>
                    <p class="text-gray-600 text-sm">Ngày thanh toán</p>
                    <p class="text-gray-900 font-medium">{{ $invoice->paid_at->format('d/m/Y') }}</p>
                </div>
                @endif
            </div>

            <!-- Items Table -->
            <div class="mb-8 border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Mô tả</th>
                            <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Đơn giá</th>
                            <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <p class="font-medium">{{ $invoice->course_title }}</p>
                                <p class="text-gray-500 text-xs mt-1">Khóa học trực tuyến</p>
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-gray-700">{{ number_format($invoice->course_price, 0, ',', '.') }}₫</td>
                            <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">{{ number_format($invoice->total_amount, 0, ',', '.') }}₫</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="flex justify-end mb-8">
                <div class="w-full md:w-1/3">
                    <div class="space-y-2 p-4 border-t-2 border-gray-200">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Tổng cộng:</span>
                            <span>{{ number_format($invoice->total_amount, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-gray-900 pt-2">
                            <span>Tổng thanh toán:</span>
                            <span class="text-blue-600">{{ number_format($invoice->total_amount, 0, ',', '.') }}₫</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($invoice->notes)
            <!-- Notes -->
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg mb-8">
                <p class="text-sm text-gray-700">
                    <strong>Ghi chú:</strong> {{ $invoice->notes }}
                </p>
            </div>
            @endif

            <!-- Footer -->
            <div class="pt-8 border-t text-center text-sm text-gray-500">
                <p>Cảm ơn bạn đã mua khóa học từ E-Learning Platform</p>
                <p>Hóa đơn này được tạo lúc {{ $invoice->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 space-y-3 max-w-3xl mx-auto">
            <a href="{{ route('lessons.index', $order->course_id) }}" class="block w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition text-center">
                Vào học ngay
            </a>
            <a href="{{ route('invoices.index') }}" class="block w-full border border-blue-600 text-blue-600 font-bold py-3 rounded-lg hover:bg-blue-50 transition text-center">
                Danh sách hóa đơn
            </a>
        </div>
    </div>
</div>
@else
<div class="py-12 bg-gray-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-700">Đang tải hóa đơn...</p>
        </div>
    </div>
</div>
@endif
@endsection
