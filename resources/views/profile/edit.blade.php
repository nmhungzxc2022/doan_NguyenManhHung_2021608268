@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')
@php
    $currentUser = $user ?? auth()->user();
    $roleLabel = match ($currentUser->role ?? 'student') {
        'admin' => 'Quản trị viên',
        'instructor' => 'Giảng viên',
        default => 'Học viên',
    };

    $avatarPath = $currentUser->avatar ? asset(ltrim($currentUser->avatar, '/')) : asset('images/avatar/avatar.jpg');
    $initials = mb_strtoupper(mb_substr($currentUser->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8');
@endphp

<div class="bg-slate-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-2 rounded-3xl bg-white px-6 py-5 shadow-sm ring-1 ring-slate-200 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Hồ sơ cá nhân</h1>
                <p class="mt-1 text-sm text-gray-600">Quản lý thông tin học viên, giảng viên và tài khoản của bạn.</p>
            </div>

            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <aside class="lg:col-span-4">
                <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-900 to-sky-800 p-6 text-white shadow-xl ring-1 ring-white/10">
                    <div class="flex items-center gap-4">
                        <div class="relative h-24 w-24 shrink-0 overflow-hidden rounded-full border-4 border-white/20 bg-white/10 shadow-lg">
                            <img src="{{ $avatarPath }}" alt="Avatar" class="h-full w-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                            <div class="hidden h-full w-full items-center justify-center text-3xl font-bold text-white">{{ $initials }}</div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm uppercase tracking-[0.3em] text-white/65">Tài khoản</p>
                            <h3 class="mt-1 truncate text-2xl font-bold">{{ $currentUser->name }}</h3>
                            <p class="mt-1 truncate text-sm text-white/80">{{ $currentUser->email }}</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                            <p class="text-xs uppercase tracking-[0.2em] text-white/60">Vai trò</p>
                            <p class="mt-2 text-base font-semibold">{{ $roleLabel }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                            <p class="text-xs uppercase tracking-[0.2em] text-white/60">Trạng thái</p>
                            <p class="mt-2 text-base font-semibold">Đang hoạt động</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-white/85">
                        <p class="font-semibold text-white">Thông tin cố định</p>
                        <div class="mt-3 space-y-2">
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-white/60">Email</span>
                                <span class="text-right font-medium">{{ $currentUser->email }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-white/60">Loại tài khoản</span>
                                <span class="text-right font-medium">{{ $roleLabel }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <section class="lg:col-span-8 space-y-6">
                <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200/80">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="grid gap-6 xl:grid-cols-2">
                    <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200/80">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200/80">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
