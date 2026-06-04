<?php

namespace App\Http\Controllers;

use App\Models\JadwalLes;
use App\Models\User;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifikasiBelumDibaca = Notifikasi::where('user_id', $user->id)
            ->where('dibaca', false)
            ->count();

        if ($user->role == 'admin') {
            // Data untuk dashboard admin
            $totalGuru = User::where('role', 'guru')->count();
            $totalMahasiswa = User::where('role', 'mahasiswa')->count();
            $totalJadwal = JadwalLes::count();
            $jadwalHariIni = JadwalLes::where('tanggal', Carbon::today())->count();

            // Data detail untuk modal
            $listGuru = User::where('role', 'guru')->get(['id', 'name', 'mata_pelajaran', 'nis_nip']);
            $listMahasiswa = User::where('role', 'mahasiswa')->get(['id', 'name', 'kelas', 'nis_nip']);
            $listJadwal = JadwalLes::with(['guru', 'mahasiswas'])->orderBy('created_at', 'desc')->get();
            $listJadwalHariIni = JadwalLes::with(['guru', 'mahasiswas'])
                ->where('tanggal', Carbon::today())
                ->orderBy('jam_mulai')
                ->get();

            $jadwalTerbaru = JadwalLes::with(['guru', 'mahasiswas'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalGuru',
                'totalMahasiswa',
                'totalJadwal',
                'jadwalHariIni',
                'jadwalTerbaru',
                'notifikasiBelumDibaca',
                'listGuru',
                'listMahasiswa',
                'listJadwal',
                'listJadwalHariIni'
            ));
        } elseif ($user->role == 'guru') {
            // Data untuk dashboard guru
            $jadwalHariIni = JadwalLes::where('guru_id', $user->id)
                ->where('tanggal', Carbon::today())
                ->with('mahasiswas')
                ->get();

            $jadwalMendatang = JadwalLes::where('guru_id', $user->id)
                ->where('tanggal', '>', Carbon::today())
                ->where('status', 'dipesan')
                ->orderBy('tanggal')
                ->limit(5)
                ->with('mahasiswas')
                ->get();

            $totalJadwal = JadwalLes::where('guru_id', $user->id)->count();

            $jadwalTerisi = DB::table('jadwal_mahasiswa')
                ->join('jadwal_les', 'jadwal_mahasiswa.jadwal_id', '=', 'jadwal_les.id')
                ->where('jadwal_les.guru_id', $user->id)
                ->count();

            // Data detail untuk modal
            $listJadwal = JadwalLes::where('guru_id', $user->id)
                ->with('mahasiswas')
                ->orderBy('created_at', 'desc')
                ->get();

            $listMahasiswaTerdaftar = DB::table('jadwal_mahasiswa')
                ->join('jadwal_les', 'jadwal_mahasiswa.jadwal_id', '=', 'jadwal_les.id')
                ->join('users', 'jadwal_mahasiswa.mahasiswa_id', '=', 'users.id')
                ->where('jadwal_les.guru_id', $user->id)
                ->select('users.id', 'users.name', 'users.kelas', 'users.nis_nip', 'jadwal_les.mata_pelajaran', 'jadwal_les.tanggal')
                ->distinct()
                ->get();

            return view('dashboard.guru', compact(
                'jadwalHariIni',
                'jadwalMendatang',
                'totalJadwal',
                'jadwalTerisi',
                'notifikasiBelumDibaca',
                'listJadwal',
                'listMahasiswaTerdaftar'
            ));
        } else {
            // ==================== DASHBOARD MAHASISWA ====================

            // Ambil semua jadwal dimana mahasiswa terdaftar
            $jadwalSaya = JadwalLes::whereHas('mahasiswas', function ($query) use ($user) {
                $query->where('mahasiswa_id', $user->id);
            })->with('guru')->get();

            $jadwalHariIni = $jadwalSaya->filter(function ($jadwal) {
                return $jadwal->tanggal == Carbon::today();
            });

            $jadwalMendatang = $jadwalSaya->filter(function ($jadwal) {
                return $jadwal->tanggal > Carbon::today() && $jadwal->status == 'dipesan';
            });

            // Jadwal tersedia untuk didaftar
            $jadwalTersedia = JadwalLes::where('status', 'tersedia')
                ->where('tanggal', '>=', Carbon::today())
                ->whereRaw('terisi < kuota')
                ->whereDoesntHave('mahasiswas', function ($query) use ($user) {
                    $query->where('mahasiswa_id', $user->id);
                })
                ->with('guru')
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get();

            $totalJadwal = $jadwalSaya->count();
            $listJadwalDiikuti = $jadwalSaya;

            return view('dashboard.mahasiswa', compact(
                'jadwalHariIni',
                'jadwalMendatang',
                'jadwalTersedia',
                'totalJadwal',
                'notifikasiBelumDibaca',
                'listJadwalDiikuti'
            ));
        }
    }
}