<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Surat Pergerakan Gaji Tahunan</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #1a1a1a;
            margin: 30px 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h2 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 3px 0;
            font-size: 10pt;
            color: #444;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .meta-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .tajuk {
            font-weight: bold;
            text-transform: uppercase;
            margin: 20px 0 15px 0;
            text-decoration: underline;
        }
        .isi {
            text-align: justify;
            margin-bottom: 15px;
        }
        .isi p {
            margin-bottom: 12px;
            text-indent: 25px;
        }
        .signature {
            margin-top: 40px;
        }
        .signature p {
            margin: 2px 0;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            background-color: #f1f5f9;
            border-left: 3px solid #2563eb;
            margin: 10px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>KERAJAAN MALAYSIA</h2>
        <p><strong>{{ $ptj }}</strong></p>
        <p>Sistem Pengurusan e-Prestasi & Panel Pembangunan Sumber Manusia</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 60%;">
                Kepada:<br>
                <strong>{{ $nama }}</strong><br>
                No. K/P: {{ $nokp }}<br>
                {{ $ptj }}
            </td>
            <td style="width: 40%; text-align: right;">
                Ruj. Tuan: -<br>
                Ruj. Kami: JKN/PPSM/{{ $tahun }}/{{ substr($nokp, -4) }}<br>
                Tarikh: {{ $tarikh }}
            </td>
        </tr>
    </table>

    <div class="tajuk">
        KEPUTUSAN PENILAIAN PRESTASI TAHUNAN DAN PERGERAKAN GAJI TAHUN {{ $tahun }}
    </div>

    <div class="isi">
        <p>
            Dengan hormatnya saya merujuk kepada perkara di atas dan persidangan Panel Pembangunan Sumber Manusia (PPSM) bagi tahun penilaian berkenaan.
        </p>

        <p>
            2. Sukacita dimaklumkan bahawa berasaskan Laporan Nilaian Prestasi Tahunan (LNPT) bagi tahun {{ $tahun - 1 }}, pihak Panel telah memperakukan pencapaian prestasi tuan/puan seperti ketetapan berikut:
        </p>

        <div class="badge">
            MARKAH PURATA KESELURUHAN (LNPT): {{ number_format($purata, 2) }}%
        </div>

        <p>
            3. Sehubungan dengan pencapaian tersebut, Panel Pembangunan Sumber Manusia telah meluluskan <strong>Pergerakan Gaji Tahunan (PGT)</strong> bagi tahun <strong>{{ $tahun }}</strong> mengikut peraturan dan pekeliling perkhidmatan yang sedang berkuat kuasa.
        </p>

        <p>
            4. Jabatan ini merakamkan setinggi-tinggi penghargaan dan ucapan tahniah atas komitmen serta sumbangan tuan/puan. Diharapkan kecemerlangan ini dapat diteruskan bagi meningkatkan mutu penyampaian perkhidmatan awam.
        </p>
    </div>

    <div class="signature">
        <p>Sekian, terima kasih.</p>
        <p><strong>"MALAYSIA MADANI"</strong></p>
        <p><strong>"BERKHIDMAT UNTUK NEGARA"</strong></p>
        <br><br>
        <p>Saya yang menjalankan amanah,</p>
        <br><br>
        <p><strong>( URUS SETIA PPSM )</strong><br>
        b.p. Ketua Pengarah / Pengarah Kesihatan Negeri<br>
        {{ $ptj }}</p>
    </div>

</body>
</html>
