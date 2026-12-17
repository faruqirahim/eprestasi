<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sijil Anugerah Perkhidmatan Cemerlang - {{ $pegawai->nama ?? '' }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background: #0f172a;
            padding: 20px 0;
            color: #1e293b;
        }
        .cert-container {
            width: 297mm;
            min-height: 210mm;
            margin: auto;
            background: #fff;
            padding: 12mm;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            position: relative;
        }
        .outer-border {
            border: 4px double #b45309;
            padding: 8mm;
            height: 100%;
            min-height: 186mm;
            position: relative;
            background: radial-gradient(circle at center, #ffffff 60%, #fffbeb 100%);
        }
        .inner-border {
            border: 1px solid #d97706;
            padding: 10mm;
            height: 100%;
            min-height: 170mm;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .gov-title {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: #92400e;
            text-transform: uppercase;
        }
        .dept-title {
            font-size: 11pt;
            font-weight: 600;
            letter-spacing: 1px;
            color: #475569;
            text-transform: uppercase;
            margin-top: 4px;
        }
        .main-heading {
            font-size: 26pt;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 15px 0 10px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }
        .sub-heading {
            font-size: 12pt;
            font-style: italic;
            color: #64748b;
            margin-bottom: 20px;
        }
        .cert-recipient {
            font-size: 24pt;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #b45309;
            display: inline-block;
            padding: 0 40px 6px;
            margin: 10px auto;
            letter-spacing: 1px;
        }
        .cert-meta {
            font-size: 12pt;
            color: #334155;
            margin-top: 6px;
        }
        .cert-reason {
            font-size: 11pt;
            line-height: 1.6;
            color: #334155;
            max-width: 80%;
            margin: 15px auto;
        }
        .sign-area {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            margin-top: 25px;
            padding: 0 50px;
        }
        .sign-box {
            text-align: center;
            width: 250px;
        }
        .sign-line {
            border-top: 1px dashed #475569;
            margin-bottom: 8px;
        }
        .seal-gold {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 3px double #b45309;
            background: radial-gradient(circle, #fef3c7 20%, #fde68a 80%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9pt;
            font-weight: bold;
            color: #92400e;
            text-align: center;
            margin: auto;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: #0f172a;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            font-family: sans-serif;
            font-size: 13px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .no-print button {
            background: #d97706;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .no-print button:hover {
            background: #b45309;
        }
        .no-print a {
            color: #cbd5e1;
            text-decoration: none;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .cert-container {
                margin: 0;
                padding: 5mm;
                box-shadow: none;
                width: 100%;
                min-height: auto;
                page-break-after: avoid;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 landscape;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <span>🏆 Sijil Anugerah Perkhidmatan Cemerlang:</span>
    <button onclick="window.print()">Cetak Sijil (Landscape PDF)</button>
    <a href="javascript:window.close()">Tutup</a>
</div>

<div class="cert-container">
    <div class="outer-border">
        <div class="inner-border">
            <div>
                <div class="gov-title">KEMENTERIAN KESIHATAN MALAYSIA</div>
                <div class="dept-title">JABATAN KESIHATAN NEGERI PERLIS</div>
                <div class="main-heading">SIJIL PERKHIDMATAN CEMERLANG</div>
                <div class="sub-heading">Dengan ini disahkan bahawa</div>
            </div>

            <div>
                <div class="cert-recipient">{{ strtoupper($pegawai->nama) }}</div>
                <div class="cert-meta">
                    No. Kad Pengenalan: <strong>{{ $pegawai->nokp }}</strong> &bull; {{ $sandangan?->jawatan?->jawatan ?? 'Pegawai Perkhidmatan Awam' }} (Gred {{ $sandangan?->gred_lengkap ?? '-' }})
                </div>

                <div class="cert-reason">
                    Telah dianugerahkan <strong>ANUGERAH PERKHIDMATAN CEMERLANG (APC)</strong> bagi tahun <strong>{{ $tahun?->tahunnilai ?? date('Y') }}</strong> sebagai pengiktirafan rasmi kerajaan terhadap khidmat bakti, dedikasi, integriti dan prestasi kerja cemerlang yang telah disumbangkan kepada negara.
                </div>
            </div>

            <div class="sign-area">
                <div class="sign-box">
                    <div class="seal-gold">MOHOR<br>RASMI</div>
                    <div style="font-size: 9pt; margin-top: 6px; color: #64748b;">Tarikh: {{ date('d F Y') }}</div>
                </div>

                <div class="sign-box">
                    <div class="sign-line"></div>
                    <div style="font-weight: bold; font-size: 11pt; color: #0f172a;">( PENGARAH KESIHATAN NEGERI )</div>
                    <div style="font-size: 9.5pt; color: #475569;">Jabatan Kesihatan Negeri Perlis</div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
