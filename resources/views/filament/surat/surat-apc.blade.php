@extends('filament.surat.layout')

@section('title', 'Surat Penganugerahan APC - ' . ($pegawai->nama ?? ''))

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
            <strong>Ruj. Kami:</strong> JKNPs/PP/APC/{{ $tahun?->tahunapc ?? ($tahun?->tahunnilai + 1) }}/({{ $markah->id }})<br>
            <strong>Tarikh:</strong> {{ date('d F Y') }}
        </td>
    </tr>
</table>

<p style="margin-top: 15px;">Tuan/Puan,</p>

<div class="tajuk-surat">
    PENGANUGERAHAN ANUGERAH PERKHIDMATAN CEMERLANG (APC) JABATAN KESIHATAN NEGERI PERLIS BAGI TAHUN {{ $tahun?->tahunnilai ?? date('Y') }}
</div>

<div class="content-body">
    <p>Dengan sukacitanya perkara di atas adalah dirujuk.</p>

    <p class="paragraph-numbered">
        2.&nbsp;&nbsp;&nbsp;&nbsp;Setinggi-tinggi tahniah diucapkan kepada tuan/puan kerana telah diperakukan dan terpilih sebagai penerima <strong>ANUGERAH PERKHIDMATAN CEMERLANG (APC)</strong> bagi penilaian tahun <strong>{{ $tahun?->tahunnilai ?? date('Y') }}</strong> selaras dengan peruntukan <em>Pekeliling Perkhidmatan Bilangan 13 Tahun 2012</em>.
    </p>

    <p class="paragraph-numbered">
        3.&nbsp;&nbsp;&nbsp;&nbsp;Pemilihan ini dibuat berasaskan kepada penilaian prestasi tahunan tuan/puan yang cemerlang (Purata: <strong>{{ number_format((float)$markah->purata, 2) }}%</strong>), komitmen perkhidmatan yang tinggi, integriti yang terpuji, serta sumbangan berterusan yang telah diberikan kepada jabatan dan masyarakat.
    </p>

    <p class="paragraph-numbered">
        4.&nbsp;&nbsp;&nbsp;&nbsp;Sebagai pengiktirafan kerajaan terhadap kecemerlangan tuan/puan, pihak Jabatan dengan sukacitanya menganugerahkan:
    </p>

    <ul style="margin-left: 45px; margin-bottom: 15px; font-size: 10.5pt; line-height: 1.6;">
        <li><strong>Sijil Perkhidmatan Cemerlang</strong> daripada Ketua Pengarah Kesihatan Malaysia / Pengarah Kesihatan Negeri; dan</li>
        <li><strong>Insentif Prestasi Kewangan</strong> sebanyak <strong>RM1,000.00 (Ringgit Malaysia: Satu Ribu Sahaja)</strong> yang akan dikreditkan terus ke dalam akaun gaji tuan/puan.</li>
    </ul>

    <p class="paragraph-numbered">
        5.&nbsp;&nbsp;&nbsp;&nbsp;Semoga penganugerahan ini menjadi pendorong dan pemangkin semangat kepada tuan/puan untuk terus meningkatkan daya usaha, inovasi, dan profesionalisme dalam menjayakan aspirasi perkhidmatan kesihatan negara.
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
