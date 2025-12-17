<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        // Chart 1: Persentase Gender
        $genderCounts = Pegawai::selectRaw('gender, COUNT(*) as total')
            ->groupBy('gender')
            ->pluck('total', 'gender');

        $genderLabels = $genderCounts->keys(); // ['male', 'female']
        $genderData = $genderCounts->values(); // [jumlah male, jumlah female]

        // Chart 2: Jumlah pegawai per pekerjaan
        $pekerjaanCounts = Pekerjaan::withCount('pegawai')->get();
        $pekerjaanLabels = $pekerjaanCounts->pluck('nama');
        $pekerjaanData = $pekerjaanCounts->pluck('pegawai_count');

        return view('index', compact(
            'genderLabels',
            'genderData',
            'pekerjaanLabels',
            'pekerjaanData'
        ));
    }
}

