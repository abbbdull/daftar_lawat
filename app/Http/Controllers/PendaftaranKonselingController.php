<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PendaftaranKonseling;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PendaftaranKonselingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'nik' => 'required|unique:users,nik',
            'nama_lengkap' => 'required',
            'nomor_hp' => 'required|min:10|max:15',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        // Hitung umur otomatis
        $umur = Carbon::parse($request->tanggal_lahir)->age;

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nik' => $request->nik,
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_hp' => $request->nomor_hp,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nrp' => $request->nrp,
            'nama_orang_tua' => $request->nama_orang_tua,
            'pekerjaan_orang_tua' => $request->pekerjaan_orang_tua,
            'umur' => $umur, // ✅ simpan ke database
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran konseling berhasil! Silakan login.');
    }
}
