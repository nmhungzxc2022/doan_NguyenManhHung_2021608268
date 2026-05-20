@extends('layouts.app')

@section('title', 'Thống Kê Doanh Thu - E-Learning')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Revenue Dashboard</p>
                <h1 class="mt-2 text-4xl font-black text-slate-900">Thống kê doanh thu</h1>
                <p class="mt-2 text-slate-600">Dữ liệu thực từ các đơn hàng đã thanh toán thành công</p>
            </div>
            <div class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm">
                Năm {{ now()->year }}
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3 mb-8">
            <div class="rounded-3xl bg-white p-6 shadow-lg shadow-blue-100/50 ring-1 ring-slate-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Tổng doanh thu</p>
                        <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($totalRevenue, 0, ',', '.') }} <span class="text-lg text-slate-500">đ</span></p>
                    </div>
                    <div class="rounded-2xl bg-emerald-100 p-3 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 2a1 1 0 011 1v1.07c1.305.24 2.416.9 3.12 1.94.4.59.24 1.39-.35 1.79-.59.4-1.39.24-1.79-.35C11.45 6.38 10.42 6 9.5 6 8.12 6 7 6.78 7 8c0 1.22 1.12 2 2.5 2 2.49 0 4.5 1.79 4.5 4s-2.01 4-4.5 4v1a1 1 0 11-2 0v-1.07c-1.305-.24-2.416-.9-3.12-1.94-.4-.59-.24-1.39.35-1.79.59-.4 1.39-.24 1.79.35.52.76 1.55 1.14 2.47 1.14 1.38 0 2.5-.78 2.5-2 0-1.22-1.12-2-2.5-2-2.49 0-4.5-1.79-4.5-4s2.01-4 4.5-4V3a1 1 0 011-1z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-lg shadow-sky-100/50 ring-1 ring-slate-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Số khóa học hiện có</p>
                        <p class="mt-3 text-3xl font-black text-slate-900">{{ $currentCourses }}</p>
                    </div>
                    <div class="rounded-2xl bg-sky-100 p-3 text-sky-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 3l7 4-7 4-7-4 7-4zm-7 6l7 4 7-4v4l-7 4-7-4V9z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-lg shadow-violet-100/50 ring-1 ring-slate-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Số khóa học đã bán</p>
                        <p class="mt-3 text-3xl font-black text-slate-900">{{ $totalCoursesSold }}</p>
                    </div>
                    <div class="rounded-2xl bg-violet-100 p-3 text-violet-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M4 5a2 2 0 012-2h8a2 2 0 012 2v10a1 1 0 01-1.447.894L10 14.118l-4.553 1.776A1 1 0 014 15V5z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-100">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Doanh thu theo tháng</h2>
                        <p class="mt-1 text-sm text-slate-500">Bấm vào một tháng để xem chi tiết khóa học đã bán trong tháng đó</p>
                    </div>
                    <div class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                        Click để xem chi tiết
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($monthlyDetails as $monthData)
                        @php
                            $percentage = $maxMonthlyRevenue > 0 ? (($monthData['revenue'] ?? 0) / $maxMonthlyRevenue) * 100 : 0;
                        @endphp
                        <button type="button"
                                onclick="openMonthDetails({{ $monthData['month'] }})"
                                class="group text-left rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:-translate-y-0.5 hover:border-blue-300 hover:bg-white hover:shadow-lg">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-500">{{ $monthData['month_name'] }}</p>
                                    <p class="mt-2 text-xl font-black text-slate-900">{{ number_format($monthData['revenue'], 0, ',', '.') }} <span class="text-sm font-semibold text-slate-500">đ</span></p>
                                </div>
                                <div class="rounded-xl bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">
                                    {{ $monthData['items_count'] }} khóa học
                                </div>
                            </div>

                            <div class="mt-4 h-2 w-full rounded-full bg-slate-200">
                                <div class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500" style="width: {{ $percentage }}%"></div>
                            </div>

                            <div class="mt-4 flex items-center justify-between text-xs font-semibold text-slate-500">
                                <span>Xem chi tiết</span>
                                <span class="transition group-hover:text-blue-600">→</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-100">
                <h2 class="text-2xl font-bold text-slate-900">Tổng quan</h2>
                <div class="mt-6 space-y-4">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-500">Đơn hàng thành công</p>
                        <p class="mt-2 text-2xl font-black text-slate-900">{{ $totalOrders }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-500">Doanh thu trung bình / tháng</p>
                        <p class="mt-2 text-2xl font-black text-slate-900">
                            {{ number_format($totalRevenue / 12, 0, ',', '.') }} <span class="text-sm text-slate-500">đ</span>
                        </p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-500">Doanh thu trung bình / khóa học đã bán</p>
                        <p class="mt-2 text-2xl font-black text-slate-900">
                            {{ $totalCoursesSold > 0 ? number_format($totalRevenue / $totalCoursesSold, 0, ',', '.') : '0' }} <span class="text-sm text-slate-500">đ</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 rounded-3xl bg-white shadow-xl ring-1 ring-slate-100 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-2xl font-bold text-slate-900">Doanh thu theo khóa học</h2>
                <p class="mt-1 text-sm text-slate-500">Dữ liệu được tính từ `courses` + `order_items` + `orders` đã thanh toán thành công</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">STT</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Tên khóa học</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Giá bán</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Số lượt đã bán</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Tổng doanh thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($courseRevenue as $index => $course)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $course['title'] }}</div>
                                    <div class="text-xs text-slate-500">Khóa học thực tế đã phát sinh giao dịch</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ number_format($course['price'], 0, ',', '.') }} đ</td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $course['total_sold'] }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-emerald-700">{{ number_format($course['total_revenue'], 0, ',', '.') }} đ</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                    Chưa có khóa học nào phát sinh doanh thu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="monthModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 px-4">
    <div class="w-full max-w-4xl rounded-3xl bg-white shadow-2xl">
        <div class="flex items-start justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 id="monthModalTitle" class="text-2xl font-bold text-slate-900">Chi tiết tháng</h3>
                <p id="monthModalSummary" class="mt-1 text-sm text-slate-500"></p>
            </div>
            <button type="button" onclick="closeMonthModal()" class="rounded-full bg-slate-100 p-2 text-slate-500 hover:bg-slate-200 hover:text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div class="px-6 py-6">
            <div class="mb-4 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-blue-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Tổng doanh thu tháng</p>
                    <p id="monthRevenueValue" class="mt-2 text-2xl font-black text-slate-900">0 đ</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Số khóa học bán được</p>
                    <p id="monthCourseCount" class="mt-2 text-2xl font-black text-slate-900">0</p>
                </div>
                <div class="rounded-2xl bg-violet-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-violet-600">Doanh thu trung bình / khóa</p>
                    <p id="monthAverageValue" class="mt-2 text-2xl font-black text-slate-900">0 đ</p>
                </div>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Tên khóa học</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Giá bán</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Số lượng</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody id="monthModalBody" class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const monthlyDetails = @json($monthlyDetails);

    function formatMoney(value) {
        return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
    }

    function openMonthDetails(month) {
        const monthData = monthlyDetails[month];
        if (!monthData) {
            return;
        }

        document.getElementById('monthModalTitle').textContent = monthData.month_name;
        document.getElementById('monthModalSummary').textContent = `${monthData.items_count} khóa học đã phát sinh giao dịch trong tháng này`;
        document.getElementById('monthRevenueValue').textContent = formatMoney(monthData.revenue);
        document.getElementById('monthCourseCount').textContent = monthData.items_count;
        document.getElementById('monthAverageValue').textContent = monthData.items_count > 0
            ? formatMoney(monthData.revenue / monthData.items_count)
            : '0 đ';

        const tbody = document.getElementById('monthModalBody');
        tbody.innerHTML = '';

        if (!monthData.items.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-slate-500">Không có dữ liệu trong tháng này.</td>
                </tr>
            `;
        } else {
            monthData.items.forEach((item, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-4 py-3 text-sm font-semibold text-slate-900">${item.course_title}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">${formatMoney(item.course_price)}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-slate-900">${item.sold_count}</td>
                        <td class="px-4 py-3 text-sm font-bold text-emerald-700">${formatMoney(item.revenue)}</td>
                    </tr>
                `;
            });
        }

        document.getElementById('monthModal').classList.remove('hidden');
        document.getElementById('monthModal').classList.add('flex');
    }

    function closeMonthModal() {
        const modal = document.getElementById('monthModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMonthModal();
        }
    });

    document.getElementById('monthModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeMonthModal();
        }
    });
</script>
@endsection
