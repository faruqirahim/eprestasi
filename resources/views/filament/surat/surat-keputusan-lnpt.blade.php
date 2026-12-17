@extends('filament.surat.layout')

@section('title', 'Surat Pemberitahuan Keputusan LNPT - ' . ($pegawai->nama ?? ''))

@section('content')
<div class="header-letterhead">
    <div class="inst-title">JABATAN KESIHATAN NEGERI PERLIS</div>
    <div class="inst-sub">KEMENTERIAN KESIHATAN MALAYSIA</div>
    <div class="inst-address">Jalan Raja Syed Alwi, 01000 Kangar, Perlis &bull; Tel: 04-976 2500 &bull; Faks: 04-976 4321</div>
</div>

<table class="meta-table">
    <tr>
        <td style="width: 60%;">
            <strong>{{ $pegawai->nama }}</strong><br>
            No. K/P: {{ $pegawai->nokp }}<br>
            {{ $sandangan?->jawatan?->jawatan ?? 'Pegawai Kerajaan' }} (Gred {{ $sandangan?->gred_lengkap ?? '-' }})<br>
            {{ $pegawai->ptj?->ptj ?? 'Jabatan Kesihatan Negeri Perlis' }}
        </td>
        <td style="width: 40%; text-align: right;">
            <strong>Ruj. Kami:</strong> JKNPs/PP/LNPT/{{ $tahun?->tahunnilai ?? date('Y') }}/({{ $markah->id }})<br>
            <strong>Tarikh:</strong> {{ date('d F Y') }}
        </td>
    </tr>
</table>

<p style="margin-top: 15px;">Tuan/Puan,</p>

<div class="tajuk-surat">
    PEMBERITAHUAN KEPUTUSAN PENILAIAN PRESTASI TAHUNAN (LNPT) BAGI TAHUN {{ $tahun?->tahunnilai ?? date('Y') }}
</div>

<div class="content-body">
    <p>Dengan segala hormatnya saya merujuk kepada perkara di atas.</p>

    <p class="paragraph-numbered">
        2.&nbsp;&nbsp;&nbsp;&nbsp;Sukacita dimaklumkan bahawa Panel Pembangunan Sumber Manusia (PPSM) Jabatan Kesihatan Negeri Perlis dalam persidangannya telah memperakukan markah Laporan Nilaian Prestasi Tahunan (LNPT) tuan/puan bagi tahun <strong>{{ $tahun?->tahunnilai ?? date('Y') }}</strong> seperti ketetapan berikut:
    </p>

    <table style="width: 85%; margin: 15px auto; border-collapse: collapse; font-size: 10.5pt;">
        <tr style="background: #f1f5f9;">
            <th style="border: 1px solid #94a3b8; padding: 8px; text-align: left;">Kriteria Penilaian</th>
            <th style="border: 1px solid #94a3b8; padding: 8px; text-align: center; width: 35%;">Keputusan</th>
        </tr>
        <tr>
            <td style="border: 1px solid #94a3b8; padding: 8px;">Markah Penilai Pertama (PPP)</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold;">{{ number_format((float)$markah->markahp1, 2) }}%</td>
        </tr>
        <tr>
            <td style="border: 1px solid #94a3b8; padding: 8px;">Markah Penilai Kedua (PPK)</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold;">{{ number_format((float)$markah->markahp2, 2) }}%</td>
        </tr>
        <tr style="background: #f8fafc;">
            <td style="border: 1px solid #94a3b8; padding: 8px; font-weight: bold;">Markah Purata Akhir Keseluruhan</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold; font-size: 12pt; color: #1e3a8a;">{{ number_format((float)$markah->purata, 2) }}%</td>
        </tr>
        <tr>
            <td style="border: 1px solid #94a3b8; padding: 8px;">Tahap Pencapaian Prestasi</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold;">
                @if($markah->purata >= 85)
                    CEMERLANG
                @elseif($markah->purata >= 75)
                    BAIK
                @elseif($markah->purata >= 65)
                    SEDERHANA / MEMUASKAN
                @else
                    KURANG MEMUASKAN
                @endif
            </td>
        </tr>
    </table>

    <p class="paragraph-numbered">
        3.&nbsp;&nbsp;&nbsp;&nbsp;Jabatan merakamkan setinggi-tinggi penghargaan dan terima kasih atas komitmen serta sumbangan bakti yang telah tuan/puan berikan sepanjang tahun perkhidmatan. Adalah diharapkan pencapaian ini dapat dikekalkan dan dipertingkatkan lagi demi kecemerlangan perkhidmatan awam.
    </p>
</div>

<div class="signature-block">
    <div class="cogan-kata">"MALAYSIA MADANI"<br>"BERKHIDMAT UNTUK NEGARA"</div>
    
    <p>Saya yang menjalankan amanah,</p>
    <br><br><br>
    <p>
        <strong>( PENGARAH KESIHATAN NEGERI )</strong><br>
        Jabatan Kesihatan Negeri Perlis<br>
        Kementerian Kesihatan Malaysia
    </p>
</div>
@endsection
