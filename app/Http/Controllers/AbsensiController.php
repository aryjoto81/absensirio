<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function create(){
        $nik=Auth::guard("karyawan")->user()->nik;
        $tgl_sekarang=date("Y-m-d");
        $cek=DB::table('absensi')->where('tgl_absen',$tgl_sekarang)->where('nik',$nik)->count();
        return view('absensi.create',compact('cek'));
    }

    public function store(Request $request){
        $nik=Auth::guard("karyawan")->user()->nik;
        $tgl_absen=date("Y-m-d");
        $jam=date("H:i:s");
        $lokasi=$request->lokasi;

        $cek=DB::table('absensi')->where('tgl_absen',$tgl_absen)->where('nik',$nik)->count();

        if($cek>0){
            $ket="out";
        }else{
            $ket="in";
        }
        $image=$request->image;
        $folderPath="public/uploads/absensi/";
        $formatName=$nik."-".$tgl_absen."-".$ket;
        $image_parts=explode(";base64",$image);
        $image_base64=base64_decode($image_parts[1]);
        $fileName=$formatName.".png";
        $file=$folderPath.$fileName;


        if($cek>0){


            $data=[
                'jam_out'=>$jam,
                'foto_out'=>$file,
                'lokasi'=>$lokasi
            ];
            $simpan=DB::table('absensi')->where('tgl_absen',$tgl_absen)->where('nik',$nik)->update($data);
            if($simpan){
                echo "success|Terimakasih, Hati-hati dijalan|out";
                Storage::put($file,$image_base64);
            }else{
                echo "gagal|";
            }

        }else{

            $data=[
                'nik'=>$nik,
                'tgl_absen'=>$tgl_absen,
                'jam_in'=>$jam,
                'foto_in'=>$file,
                'lokasi'=>$lokasi,
            ];
            $simpan=DB::table('absensi')->insert($data);
            if($simpan){
                echo "success|Terimakasih, Selamat Bekerja|in";
                Storage::put($file,$image_base64);
            }else{
                echo "gagal|";
            }

        }


    }
}
