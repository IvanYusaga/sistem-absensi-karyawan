<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sistem Absensi Karyawan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-[1500px] space-y-4 px-4 py-4 sm:space-y-6 sm:px-6 sm:py-6 lg:px-7">
        <!-- HEADER -->
        <header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center sm:gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl lg:text-3xl">
                    Selamat Datang Di Sistem Absensi Karyawan
                </h1>

                <p class="mt-1 text-sm text-slate-600 sm:text-base">
                    silahkan memasukkan nama dan lokasi dengan sesuai
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-2.5 text-slate-600 sm:gap-3">
                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>
                <span class="text-sm font-medium sm:text-base">
                    {{ now()->locale('id')->translatedFormat('j F Y') }}
                </span>
            </div>
        </header>

        <!-- SUMMARY CARDS -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
            <!-- TOTAL KARYAWAN -->
            <div class="flex min-h-24 items-center gap-4 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 sm:min-h-28 sm:gap-6 sm:px-6 sm:py-5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-blue-600 sm:h-16 sm:w-16">
                    <svg class="h-10 w-10 sm:h-14 sm:w-14" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-8 9a8 8 0 0 1 16 0v1H4v-1Z"/>
                        <path d="M5 11a3.5 3.5 0 1 1 2.1-6.3A6.9 6.9 0 0 0 7 8a6.9 6.9 0 0 0 .6 2.8A3.5 3.5 0 0 1 5 11Zm14 0a3.5 3.5 0 0 1-2.6-.2A6.9 6.9 0 0 0 17 8a6.9 6.9 0 0 0-.1-3.3A3.5 3.5 0 1 1 19 11Z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                        {{ $employees->count() }}
                    </h2>

                    <p class="mt-0.5 text-sm font-medium text-slate-600 sm:mt-1 sm:text-base">
                        Total Karyawan
                    </p>
                </div>
            </div>

            <!-- HADIR HARI INI -->
            <div class="flex min-h-24 items-center gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 sm:min-h-28 sm:gap-6 sm:px-6 sm:py-5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white sm:h-16 sm:w-16">
                    <svg class="h-7 w-7 sm:h-10 sm:w-10" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m5 12 5 5L20 7"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                        {{ $todayAttendanceCount }}
                    </h2>
                    <p class="mt-0.5 text-sm font-medium text-slate-600 sm:mt-1 sm:text-base">
                        Hadir Hari Ini
                    </p>
                </div>
            </div>
        </section>

        <!-- ABSENSI KARYAWAN -->
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-5 flex items-center gap-3 sm:mb-6">
                <svg class="h-7 w-7 shrink-0 text-blue-600 sm:h-9 sm:w-9"
                    fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 11a2 2 0 0 0 2-2V7a2 2 0 0 0-4 0v2a2 2 0 0 0 2 2Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 9v2a6 6 0 0 0 12 0V9M4 10v1a8 8 0 0 0 16 0v-1M12 19v3m-4 0h8"/>
                </svg>
                <h2 class="text-lg font-bold text-slate-900 sm:text-2xl">
                    Absensi Karyawan
                </h2>
            </div>

            <div class="max-w-3xl">
                <!-- PILIH KARYAWAN -->
                <div class="mb-5">
                    <div id="attendanceAlert"
                        class="mb-4 hidden items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm"
                        role="alert">
                        <div class="space-y-0.5">
                            <p id="attendanceAlertTitle" class="font-semibold"></p>
                            <p id="attendanceAlertDetail" class="hidden text-xs opacity-90"></p>
                        </div>
                        <button type="button"
                            id="closeAttendanceAlert"
                            aria-label="Tutup notifikasi"
                            class="shrink-0 rounded-lg p-1 opacity-70 transition hover:opacity-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <label for="employeeSearch"
                        class="mb-2 block text-base font-semibold text-slate-900">
                        Pilih Karyawan
                    </label>
                    <div class="relative">
                        <!-- Input pencarian -->
                        <input type="text"
                            id="employeeSearch"
                            placeholder="Ketik nama karyawan..."
                            autocomplete="off"
                            class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 text-base text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <!-- ID karyawan yang dikirim ke backend -->
                        <input type="hidden" id="employee">
                        <!-- Hasil pencarian -->
                        <div id="employeeList"
                            class="absolute z-20 mt-1 hidden max-h-60 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg">
                            @foreach ($employees as $employee)
                                @php
                                    $todayAttendance = $employee->absensi->first();
                                    $hasMasuk = $todayAttendance && $todayAttendance->jam_masuk !== null;
                                    $hasPulang = $todayAttendance && $todayAttendance->jam_pulang !== null;
                                @endphp
                                <button type="button"
                                    class="employee-option w-full border-b border-slate-100 px-4 py-3 text-left transition hover:bg-blue-50"
                                    data-id="{{ $employee->id_karyawan }}"
                                    data-name="{{ $employee->nama_lengkap }}"
                                    data-site="{{ $employee->lokasi_penempatan }}"
                                    data-has-masuk="{{ $hasMasuk ? '1' : '0' }}"
                                    data-has-pulang="{{ $hasPulang ? '1' : '0' }}">
                                    <p class="font-semibold text-slate-900">
                                        {{ $employee->nama_lengkap }}
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        {{ sprintf('OS%03d', $employee->id_karyawan) }}
                                        - Site {{ $employee->lokasi_penempatan }}
                                    </p>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TOMBOL ABSENSI -->
                <div id="attendanceActions" data-store-url="{{ route('absensi.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                    <button type="button"
                        id="btnMasuk"
                        class="flex h-12 items-center justify-center gap-2.5 rounded-xl bg-emerald-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 sm:h-14 sm:gap-3 sm:text-base">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4m-5-4 5-5-5-5m5 5H3"/>
                        </svg>
                        Absen Masuk
                    </button>
                    <button type="button"
                        id="btnPulang"
                        disabled
                        class="flex h-12 items-center justify-center gap-2.5 rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 sm:h-14 sm:gap-3 sm:text-base">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h4m5-4 5-5-5-5m5 5H9"/>
                        </svg>
                        Absen Pulang
                    </button>
                </div>
            </div>

            <!-- INFORMASI -->
            <div class="mt-5 flex items-start gap-2.5 border-t border-slate-200 pt-4 text-sm text-slate-600 sm:mt-6 sm:items-center sm:gap-3 sm:text-base">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600 sm:mt-0 sm:h-6 sm:w-6"
                    fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                </svg>
                <p>
                    Tanggal dan waktu akan tercatat otomatis oleh sistem.
                </p>
            </div>
        </section>

        <!-- RIWAYAT ABSENSI -->
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <!-- HEADER RIWAYAT -->
            <div class="mb-5 flex flex-col justify-between gap-4 xl:flex-row xl:items-center xl:gap-5">
                <div class="flex items-center gap-3">
                    <svg class="h-7 w-7 shrink-0 text-blue-600 sm:h-9 sm:w-9"
                        fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.2">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7v5l4 2"/>
                    </svg>
                    <h2 class="text-lg font-bold text-slate-900 sm:text-2xl">
                        Riwayat Absensi
                    </h2>
                </div>

                <!-- FILTER -->
                <form id="filterForm" method="GET" action="{{ route('dashboard') }}"
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-4 xl:flex xl:items-center">
                    <!-- TANGGAL MULAI -->
                    <div class="min-w-0">
                        <label for="startDate" class="mb-1 block text-xs font-medium text-slate-600 xl:sr-only">
                            Tanggal Mulai
                        </label>
                        <input type="date"
                            id="startDate"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            class="h-11 w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:h-12 xl:w-44">
                    </div>
                    <!-- TANGGAL SELESAI -->
                    <div class="min-w-0">
                        <label for="endDate" class="mb-1 block text-xs font-medium text-slate-600 xl:sr-only">
                            Tanggal Selesai
                        </label>
                        <input type="date"
                            id="endDate"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            class="h-11 w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:h-12 xl:w-44">
                    </div>
                    <!-- FILTER SITE -->
                    <div class="min-w-0">
                        <label for="siteFilter" class="mb-1 block text-xs font-medium text-slate-600 xl:sr-only">
                            Site
                        </label>
                        <select id="siteFilter"
                            name="site"
                            class="h-11 w-full min-w-0 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:h-12 xl:w-48">
                            <option value="">Semua Site</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site }}" @selected(request('site') === $site)>
                                    {{ $site }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- TOMBOL CARI -->
                    <div class="flex items-end">
                        <button type="submit"
                            class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white transition hover:bg-blue-700 sm:h-12 xl:w-auto">
                            <svg class="h-5 w-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m16 16 5 5"/>
                            </svg>
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- LIST KARTU (MOBILE) -->
            <div class="space-y-3 md:hidden">
                @forelse ($attendances as $index => $attendance)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-slate-400">
                                    #{{ $attendances->firstItem() + $index }}
                                </span>
                                <h3 class="truncate text-base font-semibold text-slate-900">
                                    {{ $attendance->karyawan->nama_lengkap ?? '-' }}
                                </h3>
                            </div>
                            <span class="shrink-0 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                {{ $attendance->karyawan->lokasi_penempatan ?? '-' }}
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-3 gap-2 border-t border-slate-200 pt-3 text-xs">
                            <div>
                                <p class="text-slate-500">Tanggal</p>
                                <p class="mt-0.5 font-medium text-slate-800">
                                    {{ $attendance->tanggal->format('d/m/Y') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-slate-500">Jam Masuk</p>
                                <p class="mt-0.5 font-semibold text-emerald-700">
                                    {{ $attendance->jam_masuk ? \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i') : '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-slate-500">Jam Pulang</p>
                                <p class="mt-0.5 font-semibold text-blue-700">
                                    {{ $attendance->jam_pulang ? \Carbon\Carbon::parse($attendance->jam_pulang)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-slate-200 px-4 py-6 text-center text-sm text-slate-500">
                        Tidak ada data absensi
                    </div>
                @endforelse
            </div>

            <!-- TABEL (TABLET & DESKTOP) -->
            <div class="hidden overflow-x-auto rounded-xl border border-slate-200 md:block">
                <table class="w-full min-w-[700px] border-collapse text-left">
                    <thead class="bg-slate-100">
                        <tr class="text-sm font-bold text-slate-900">
                            <th class="border-r border-slate-200 px-4 py-3">
                                No
                            </th>
                            <th class="border-r border-slate-200 px-4 py-3">
                                Nama Karyawan
                            </th>
                            <th class="border-r border-slate-200 px-4 py-3">
                                Site
                            </th>
                            <th class="border-r border-slate-200 px-4 py-3">
                                Tanggal
                            </th>
                            <th class="border-r border-slate-200 px-4 py-3">
                                Jam Masuk
                            </th>
                            <th class="px-4 py-3">
                                Jam Pulang
                            </th>
                        </tr>
                    </thead>

                    <tbody id="attendanceTable">
                        @forelse ($attendances as $index => $attendance)
                            <tr class="border-t border-slate-200 text-sm text-slate-800 transition hover:bg-slate-50">
                                <td class="border-r border-slate-200 px-4 py-3">
                                    {{ $attendances->firstItem() + $index }}
                                </td>
                                <td class="border-r border-slate-200 px-4 py-3 font-medium">
                                    {{ $attendance->karyawan->nama_lengkap ?? '-' }}
                                </td>
                                <td class="border-r border-slate-200 px-4 py-3">
                                    {{ $attendance->karyawan->lokasi_penempatan ?? '-' }}
                                </td>
                                <td class="border-r border-slate-200 px-4 py-3">
                                    {{ $attendance->tanggal->format('d/m/Y') }}
                                </td>
                                <td class="border-r border-slate-200 px-4 py-3">
                                    {{ $attendance->jam_masuk ? \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $attendance->jam_pulang ? \Carbon\Carbon::parse($attendance->jam_pulang)->format('H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-slate-200">
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                                    Tidak ada data absensi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- FOOTER TABEL -->
            <div class="mt-5 flex flex-col items-center justify-between gap-3 sm:flex-row sm:gap-4">
                <p id="tableInfo" class="text-center text-sm text-slate-700 sm:text-left">
                    @if ($attendances->total() > 0)
                        Menampilkan {{ $attendances->firstItem() }} - {{ $attendances->lastItem() }}
                        dari {{ $attendances->total() }} data
                    @else
                        Tidak ada data absensi
                    @endif
                </p>

                <!-- PAGINATION -->
                <div class="flex items-center gap-2">

                    <button type="button"
                        id="prevPage"
                        @disabled($attendances->onFirstPage())
                        onclick="window.location.href='{{ $attendances->previousPageUrl() }}'"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-5 w-5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>
                    <button type="button"
                        id="currentPage"
                        class="h-10 min-w-10 rounded-lg bg-blue-600 px-3 text-sm font-semibold text-white">
                        {{ $attendances->currentPage() }}
                    </button>
                    <button type="button"
                        id="nextPage"
                        @disabled(!$attendances->hasMorePages())
                        onclick="window.location.href='{{ $attendances->nextPageUrl() }}'"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-5 w-5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
