<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){
        $hariini=date('Y-m-d');
        $bulanini=date('m');
        $tahunini=date('Y');
        $nik=Auth::guard('karyawan')->user()->nik;
        $absensihariini=DB::table('absensi')->where('nik',$nik)->where('tgl_absen',$hariini)->first();
        $laporanbulanini=DB::table('absensi')->whereRaw('MONTH(tgl_absen)="'. $bulanini .'"')
        ->whereRaw('YEAR(tgl_absen)="'. $tahunini .'"')
        ->orderBy('tgl_absen')
        ->get();
        return view('dashboard.dashboard',compact('absensihariini','laporanbulanini'));
    }
}
