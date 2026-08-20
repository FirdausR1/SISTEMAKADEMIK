<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title ?? 'RPP_Modul_Ajar' }}</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
            size: a4 portrait;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #1a202c;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1a365d;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: middle;
            border: none;
        }
        .school-logo {
            width: 65px;
            height: auto;
        }
        .school-name {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #1a365d;
            margin: 0;
        }
        .school-info {
            font-size: 8.5pt;
            color: #4a5568;
            margin: 2px 0 0 0;
        }
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            color: #1a365d;
            margin: 10px 0 15px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        pre {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt;
            line-height: 1.45;
            white-space: pre-wrap;
            word-wrap: break-word;
            color: #2d3748;
            margin: 0;
        }
        .footer-note {
            margin-top: 20px;
            font-size: 7.5pt;
            color: #718096;
            text-align: right;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    @if(isset($sekolah))
    <table class="header-table">
        <tr>
            @if(!empty($sekolah->logo) && file_exists(public_path($sekolah->logo)))
            <td style="width: 75px; text-align: center;">
                <img src="{{ public_path($sekolah->logo) }}" class="school-logo" alt="Logo">
            </td>
            @endif
            <td style="text-align: center;">
                <div class="school-name">{{ $sekolah->nama_sekolah ?? 'SISTEM AKADEMIK SEKOLAH' }}</div>
                <div class="school-info">{{ $sekolah->alamat ?? '' }}</div>
                <div class="school-info">NPSN: {{ $sekolah->npsn ?? '-' }} | Dokumen Resmi Perangkat Ajar Kurikulum Nasional</div>
            </td>
        </tr>
    </table>
    @endif

    <div class="content-body">
        <pre>{{ $content }}</pre>
    </div>

    <div class="footer-note">
        Dicetak secara otomatis melalui Sistem Informasi Akademik Sekolah (SIAKAD) — {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
