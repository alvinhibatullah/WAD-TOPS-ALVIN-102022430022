<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\user;
# 1. Import model User agar dapat digunakan di dalam controller.

class DashboardController extends Controller
{

    public function index()
    {
        # 2. Ambil satu data mahasiswa dari model User menggunakan fungsi first().
        # 3. Tambahkan logika untuk menentukan ucapan salam
        # 4. Buat variabel untuk menampilkan waktu akses dalam format H:i:s.
        # 5. Buat variabel untuk memanggil method getTanggal() pastikan nomor 7 sudah dikerjakan terlebih dahulu.
        # 6. Kirim data ke view dashboard menggunakan fungsi compact().
        $mahasiswa = User::first();
        $hours = date('H');
        $tanggal = $this->getTanggal();
        $salam = match (true) {
            $hours >= 5 &&  $hours < 12 => "Good Morning",
            $hours >= 12 &&  $hours < 5 => "Good Afternoon",
            $hours >= 5 &&  $hours < 18 => "Good Evening",
            default => "Good Night",
        };

    # 7. Buat method private getTanggal() untuk menghasilkan tanggal saat ini dalam format d-m-Y.
    $accessTime = date("H:i:s");
    return view('dashboard', compact('mahasiswa', 'tanggal', 'salam', 'accessTime'));
    }
    private function getTanggal()
    {
        return date('d-m-Y');
    }
}
