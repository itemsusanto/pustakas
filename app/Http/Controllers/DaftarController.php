<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class DaftarController extends Controller{
    public function register(){
        return view ('daftar'); //register.blade.php
    }

    public function kirim(Request $request)
    {
        $judul = $request->input("judul");
        $ringkasan = $request->input("ringkasan");
        return view ('resume',['judul'=>$judul,'ringkasan'=>$ringkasan]);
    }
}