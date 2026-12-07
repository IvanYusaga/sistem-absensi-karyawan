<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController
{
    public function index(Request $request): View
    {
        $employees = Karyawan::with(['absensi' => function ($query) {
            $query->whereDate('tanggal', today());
        }])
            ->orderBy('nama_lengkap')
            ->get();

        $sites = Karyawan::select('lokasi_penempatan')
            ->distinct()
            ->orderBy('lokasi_penempatan')
            ->pluck('lokasi_penempatan');

        $todayAttendanceCount = Absensi::whereDate('tanggal', today())
            ->whereNotNull('jam_masuk')
            ->count();

        $attendances = Absensi::with('karyawan')
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->whereDate('tanggal', '>=', $request->input('start_date'));
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->whereDate('tanggal', '<=', $request->input('end_date'));
            })
            ->when($request->filled('site'), function ($query) use ($request) {
                $query->whereHas('karyawan', function ($q) use ($request) {
                    $q->where('lokasi_penempatan', $request->input('site'));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('index', compact(
            'employees',
            'sites',
            'todayAttendanceCount',
            'attendances'
        ));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_karyawan' => ['required', 'integer', 'exists:karyawan,id_karyawan'],
            'type' => ['required', 'in:masuk,pulang'],
        ]);

        $karyawan = Karyawan::findOrFail($validated['id_karyawan']);
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        $absensi = Absensi::where('id_karyawan', $karyawan->id_karyawan)
            ->whereDate('tanggal', $today)
            ->first();

        if ($validated['type'] === 'masuk') {
            if ($absensi && $absensi->jam_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Karyawan sudah melakukan absen masuk hari ini.',
                ], 422);
            }

            if ($absensi) {
                $absensi->update(['jam_masuk' => $nowTime]);
            } else {
                Absensi::create([
                    'id_karyawan' => $karyawan->id_karyawan,
                    'tanggal' => $today,
                    'jam_masuk' => $nowTime,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Absen Masuk berhasil dicatat.',
                'data' => [
                    'name' => $karyawan->nama_lengkap,
                    'site' => $karyawan->lokasi_penempatan,
                    'time' => now()->format('H:i'),
                ],
            ]);
        }

        if (!$absensi || !$absensi->jam_masuk) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan belum melakukan absen masuk hari ini.',
            ], 422);
        }

        if ($absensi->jam_pulang) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan sudah melakukan absen pulang hari ini.',
            ], 422);
        }

        $absensi->update(['jam_pulang' => $nowTime]);

        return response()->json([
            'success' => true,
            'message' => 'Absen Pulang berhasil dicatat.',
            'data' => [
                'name' => $karyawan->nama_lengkap,
                'site' => $karyawan->lokasi_penempatan,
                'time' => now()->format('H:i'),
            ],
        ]);
    }
}
