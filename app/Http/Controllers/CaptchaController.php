<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class CaptchaController extends Controller
{
    public function random()
    {
        // Ambil semua file gambar di folder public/captcha
        $path = public_path('captcha');
        $files = File::files($path);

        if (count($files) === 0) {
            abort(404, 'Tidak ada gambar captcha');
        }

        // Pilih gambar random
        $file = $files[array_rand($files)];

        // Return gambar langsung
        return response()->file($file);
    }
}
