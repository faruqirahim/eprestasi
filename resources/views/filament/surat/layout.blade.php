<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dokumen Rasmi Kerajaan')</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Times New Roman', Times, serif, 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #111;
            background: #f8fafc;
        }
        .page-container {
            max-width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 25mm 20mm 20mm 25mm;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            position: relative;
        }
        .header-letterhead {
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .jata-negara {
            width: 75px;
            height: auto;
            margin-bottom: 6px;
        }
        .inst-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .inst-sub {
            font-size: 10.5pt;
            font-weight: 600;
        }
        .inst-address {
            font-size: 9pt;
            color: #333;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        .meta-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .tajuk-surat {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0;
            line-height: 1.4;
        }
        .content-body {
            text-align: justify;
            margin-bottom: 20px;
        }
        .content-body p {
            margin-bottom: 12px;
            text-indent: 0;
        }
        .content-body p.paragraph-numbered {
            margin-bottom: 12px;
        }
        .signature-block {
            margin-top: 30px;
        }
        .cogan-kata {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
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
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            font-family: sans-serif;
            font-size: 13px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .no-print button {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .no-print button:hover {
            background: #1d4ed8;
        }
        .no-print a {
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
        }
        .no-print a:hover {
            color: #fff;
        }
        @media print {
            body {
                background: #fff;
            }
            .page-container {
                margin: 0;
                padding: 15mm 15mm 15mm 20mm;
                box-shadow: none;
                width: 100%;
                min-height: auto;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <span>🖨️ Tindakan Dokumen:</span>
    <button onclick="window.print()">Cetak Dokumen (Print / PDF)</button>
    <a href="javascript:window.close()">Tutup</a>
</div>

<div class="page-container">
    @yield('content')
</div>

</body>
</html>
