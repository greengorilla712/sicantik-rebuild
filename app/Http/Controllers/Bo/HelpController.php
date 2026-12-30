<?php

namespace App\Http\Controllers\Bo;

use App\Http\Controllers\Controller;
use App\Support\Access;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HelpController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Tentukan level akun (sesuai pola SiCantik)
        $level = 'kelurahan';
        if (Access::isSuperUser() || empty($user->id_kec) || (int) $user->id_kec === 32) {
            $level = 'kota';
        } elseif (empty($user->id_kel)) {
            $level = 'kecamatan';
        }

        $aturanAkses = [
            'kota'      => ['Panduan Penggunaan SiCantik Kota.pdf'],
            'kecamatan' => ['Panduan Penggunaan SiCantik Kecamatan.pdf'],
            'kelurahan' => ['Panduan Penggunaan SiCantik Kelurahan.pdf'],
        ];

        $bolehLihat = $aturanAkses[$level] ?? [];

        $panduanList = collect(Storage::disk('public')->files('panduan'))
            ->filter(fn ($f) => strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf')
            ->filter(fn ($f) => in_array(basename($f), $bolehLihat, true))
            ->sort()
            ->values()
            ->map(function ($file) {
                $namaFile = pathinfo($file, PATHINFO_FILENAME);

                return [
                    'nama'     => Str::title(str_replace(['-', '_'], ' ', $namaFile)),
                    'filename' => basename($file),
                    'url'      => asset('storage/' . $file),
                ];
            });

        return view('bo.pages.help', [
            'title'       => 'Panduan Penggunaan SiCantik',
            'level'       => $level,
            'panduanList' => $panduanList,
        ]);
    }
}