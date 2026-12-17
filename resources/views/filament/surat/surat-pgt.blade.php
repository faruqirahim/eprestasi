@extends('filament.surat.layout')

@section('title', 'Perakuan Pergerakan Gaji Tahunan (PGT) - ' . ($pegawai->nama ?? ''))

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
            <strong>Ruj. Kami:</strong> JKNPs/PP/PGT/{{ $tahun?->tahunnilai ?? date('Y') }}/({{ $markah->id }})<br>
            <strong>Tarikh:</strong> {{ date('d F Y') }}
        </td>
    </tr>
</table>

<p style="margin-top: 15px;">Tuan/Puan,</p>

<div class="tajuk-surat">
    PERAKUAN PERGERAKAN GAJI TAHUNAN (PGT) BERASASKAN LAPORAN NILAIAN PRESTASI TAHUNAN (LNPT) BAGI TAHUN {{ $tahun?->tahunnilai ?? date('Y') }}
</div>

<div class="content-body">
    <p>Dengan hormatnya perkara di atas adalah dirujuk.</p>

    <p class="paragraph-numbered">
        2.&nbsp;&nbsp;&nbsp;&nbsp;Sukacita dimaklumkan bahawa berasaskan kepada keputusan Laporan Nilaian Prestasi Tahunan (LNPT) bagi tahun <strong>{{ $tahun?->tahunnilai ?? date('Y') }}</strong>, Panel Pembangunan Sumber Manusia (PPSM) telah memperakukan syor Pergerakan Gaji Tahunan (PGT) bagi tuan/puan seperti butiran berikut:
    </p>

    <table style="width: 85%; margin: 15px auto; border-collapse: collapse; font-size: 10.5pt;">
        <tr style="background: #f1f5f9;">
            <th style="border: 1px solid #94a3b8; padding: 8px; text-align: left;">Perkara</th>
            <th style="border: 1px solid #94a3b8; padding: 8px; text-align: center; width: 45%;">Ketetapan Panel PPSM</th>
        </tr>
        <tr>
            <td style="border: 1px solid #94a3b8; padding: 8px;">Markah Purata LNPT</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold;">{{ number_format((float)$markah->purata, 2) }}%</td>
        </tr>
        <tr>
            <td style="border: 1px solid #94a3b8; padding: 8px;">Kategori Prestasi</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold;">
                @if($markah->purata >= 85)
                    Cemerlang
                @elseif($markah->purata >= 75)
                    Baik
                @elseif($markah->purata >= 50)
                    Memuaskan
                @else
                    Kurang Memuaskan
                @endif
            </td>
        </tr>
        <tr style="background: #f8fafc;">
            <td style="border: 1px solid #94a3b8; padding: 8px; font-weight: bold;">Syor Pergerakan Gaji</td>
            <td style="border: 1px solid #94a3b8; padding: 8px; text-align: center; font-weight: bold; font-size: 11pt; color: #047857;">
                @if($markah->purata >= 50)
                    PERGERAKAN GAJI SEBENAR (PGS)
                @else
                    STATIK / TIADA PERGERAKAN GAJI
                @endif
            </td>
        </tr>
    </table>

    <p class="paragraph-numbered">
        3.&nbsp;&nbsp;&nbsp;&nbsp;Pemberian Pergerakan Gaji Sebenar ini adalah tertakluk kepada pengesahan Bahagian Kewangan serta pematuhan syarat-syarat perkhidmatan semasa mengikut Pekeliling Perkhidmatan yang sedang berkuatkuasa.
    </p>

    <p class="paragraph-numbered">
        4.&nbsp;&nbsp;&nbsp;&nbsp;Tahniah diucapkan dan semoga tuan/puan terus berdedikasi dalam menjalankan tugas dan amanah yang dipertanggungjawabkan.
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
