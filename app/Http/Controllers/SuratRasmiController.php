<?php

namespace App\Http\Controllers;

use App\Models\Markah;
use Illuminate\Http\Request;

class SuratRasmiController extends Controller
{
    protected function checkAccess(Markah $markah)
    {
        $user = auth()->user();
        if (!$user) {
            abort(403, 'Sila log masuk untuk mencetak dokumen.');
        }

        if ($user->isPentadbirPtj() && $user->kodptj) {
            if ($markah->pegawai?->kodptj !== $user->kodptj) {
                abort(403, 'Akses tidak dibenarkan bagi dokumen di luar agensi anda.');
            }
        }
    }

    public function suratLnpt(Markah $markah)
    {
        $this->checkAccess($markah);
        $markah->load(['pegawai.ptj', 'tahun']);
        $pegawai = $markah->pegawai;
        $sandangan = $pegawai?->sandanganTerkini()->with('jawatan')->first();
        $tahun = $markah->tahun;

        return view('filament.surat.surat-keputusan-lnpt', compact('markah', 'pegawai', 'sandangan', 'tahun'));
    }

    public function suratApc(Markah $markah)
    {
        $this->checkAccess($markah);
        $markah->load(['pegawai.ptj', 'tahun']);
        $pegawai = $markah->pegawai;
        $sandangan = $pegawai?->sandanganTerkini()->with('jawatan')->first();
        $tahun = $markah->tahun;

        return view('filament.surat.surat-apc', compact('markah', 'pegawai', 'sandangan', 'tahun'));
    }

    public function sijilApc(Markah $markah)
    {
        $this->checkAccess($markah);
        $markah->load(['pegawai.ptj', 'tahun']);
        $pegawai = $markah->pegawai;
        $sandangan = $pegawai?->sandanganTerkini()->with('jawatan')->first();
        $tahun = $markah->tahun;

        return view('filament.surat.sijil-apc', compact('markah', 'pegawai', 'sandangan', 'tahun'));
    }

    public function suratPgt(Markah $markah)
    {
        $this->checkAccess($markah);
        $markah->load(['pegawai.ptj', 'tahun']);
        $pegawai = $markah->pegawai;
        $sandangan = $pegawai?->sandanganTerkini()->with('jawatan')->first();
        $tahun = $markah->tahun;

        return view('filament.surat.surat-pgt', compact('markah', 'pegawai', 'sandangan', 'tahun'));
    }
}
