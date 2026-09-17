<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MencobaController extends Controller
{
    public function profil() {
        return view('profil');
    }

    public function kegiatan() {
        return view('kegiatan');
    }

    public function struktur() {
        return view('struktur');
    }

    public function warga() {
        return view('warga');
    }

    public function beranda() {
        return view('layouts/home');
    }

}