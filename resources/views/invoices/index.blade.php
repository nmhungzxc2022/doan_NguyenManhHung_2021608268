@extends('layouts.app')

@section('title', 'Lịch sử Hóa đơn')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Hóa đơn của tôi</h1>
            <p class="text-lg text-gray-600">Quản lý và tải xuống các hóa đơn thanh toán của bạn</p>
        </div>

        @if($invoices->count() > 0)
            <!-- Invoices Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Số Hóa đơn</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Khóa học</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Số tiền</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Ngày phát hành</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Trạng thái</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($invoices as $invoice)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    <a href="{{ route('invoices.show', $invoice->id) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $invoice->course_title }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                    {{ number_format($invoice->total_amount, 0, ',', '.') }} ₫
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y H:i') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($invoice->status === 'paid')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 rounded-full">
                                            ✓ Đã thanh toán
                                        </span>
                                    @elseif($invoice->status === 'issued')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 rounded-full">
                                            Đã phát hành
                                        </span>
                                    @elseif($invoice->status === 'draft')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold text-gray-800 bg-gray-100 rounded-full">
                                            Nháp
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold text-red-800 bg-red-100 rounded-full">
                                            Đã hủy
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('invoices.show', $invoice->id) }}" 
                                       class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                                        Xem
                                    </a>
                                    <a href="{{ route('invoices.download-pdf', $invoice->id) }}" 
                                       class="inline-flex items-center px-3 py-1 text-sm font-medium text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition">
                                        ⬇️ PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $invoices->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-lg font-medium text-gray-900 mb-1">Bạn chưa có hóa đơn nào</p>
                <p class="text-gray-600 mb-6">Khi bạn mua khóa học, hóa đơn sẽ xuất hiện ở đây</p>
                <a href="{{ route('courses.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    Khám phá khóa học
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
