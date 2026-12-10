<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat - {{ $serviceRequest->service_type_name }}</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            background: #f1f5f9;
            margin: 0;
            padding: 24px;
            line-height: 1.55;
            font-size: 12pt;
        }
        .toolbar {
            max-width: 21cm;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 16px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            font-family: system-ui, -apple-system, sans-serif;
        }
        .toolbar-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print {
            background: #0f766e;
            color: #ffffff;
        }
        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }
        .paper {
            max-width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            background: #ffffff;
            padding: 2cm;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .kop {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000000;
            padding-bottom: 12px;
            margin-bottom: 24px;
            text-align: center;
        }
        .kop-logo {
            width: 72px;
            height: 72px;
            border: 2px solid #0f766e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 26px;
            color: #0f766e;
            flex-shrink: 0;
        }
        .kop-text {
            flex: 1;
            padding: 0 12px;
        }
        .kop-text h1 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-text h2 {
            margin: 2px 0;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .kop-text p {
            margin: 2px 0 0 0;
            font-size: 10pt;
        }
        .title-block {
            text-align: center;
            margin-bottom: 24px;
        }
        .title-block h3 {
            margin: 0;
            font-size: 13pt;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .title-block p {
            margin: 4px 0 0 0;
            font-size: 11pt;
        }
        .content p {
            text-align: justify;
            margin: 0 0 14px 0;
        }
        .identity-table {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0 20px 24px;
        }
        .identity-table td {
            padding: 4px 6px;
            vertical-align: top;
        }
        .identity-table td:first-child {
            width: 180px;
        }
        .identity-table td:nth-child(2) {
            width: 16px;
        }
        .signature-wrapper {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            width: 260px;
            text-align: center;
        }
        .signature-space {
            height: 75px;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .paper {
                box-shadow: none;
                padding: 0;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span style="font-size: 13px; color: #475569;">Preview Cetak Surat Resmi Desa</span>
        <div style="display: flex; gap: 8px;">
            <a href="javascript:window.close()" class="toolbar-btn btn-back">Tutup</a>
            <button type="button" onclick="window.print()" class="toolbar-btn btn-print">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="paper">
        <div class="kop">
            <div class="kop-logo">DB</div>
            <div class="kop-text">
                <h1>Pemerintah Kabupaten Subang</h1>
                <h1>Kecamatan Blanakan</h1>
                <h2>Pemerintah Desa Blanakan</h2>
                <p>{{ \App\Models\Setting::get('address', 'Jl. Raya Blanakan No. 1, Kec. Blanakan, Kab. Subang, Jawa Barat') }}</p>
            </div>
        </div>

        <div class="title-block">
            <h3>{{ $serviceRequest->service_type_name }}</h3>
            <p>Nomor: {{ $serviceRequest->letter_number ?: '470/' . str_pad($serviceRequest->id, 3, '0', STR_PAD_LEFT) . '/DS-BLN/' . date('Y') }}</p>
        </div>

        <div class="content">
            <p>
                Yang bertanda tangan di bawah ini Kepala Desa Blanakan, Kecamatan Blanakan, Kabupaten Subang, dengan ini menerangkan bahwa:
            </p>

            <table class="identity-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong>{{ $serviceRequest->name }}</strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td>{{ $serviceRequest->nik }}</td>
                </tr>
                <tr>
                    <td>Nomor Telepon</td>
                    <td>:</td>
                    <td>{{ $serviceRequest->phone }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>{{ $serviceRequest->address }}</td>
                </tr>
                @if($serviceRequest->purpose)
                <tr>
                    <td>Keperluan</td>
                    <td>:</td>
                    <td>{{ ucwords(str_replace('_', ' ', $serviceRequest->purpose)) }}</td>
                </tr>
                @endif
            </table>

            <p>
                Berdasarkan data dan catatan administrasi yang ada di Pemerintah Desa Blanakan, yang bersangkutan adalah benar warga yang berdomisili di wilayah Desa Blanakan, Kecamatan Blanakan, Kabupaten Subang, dan mengajukan permohonan <strong>{{ $serviceRequest->service_type_name }}</strong>.
            </p>

            @if($serviceRequest->notes)
            <p>
                Keterangan tambahan: {{ $serviceRequest->notes }}.
            </p>
            @endif

            <p>
                Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
            </p>
        </div>

        <div class="signature-wrapper">
            <div class="signature-box">
                <p style="margin: 0;">Blanakan, {{ ($serviceRequest->processed_at ?? now())->translatedFormat('d F Y') }}</p>
                <p style="margin: 2px 0 0 0;">Kepala Desa Blanakan</p>
                <div class="signature-space"></div>
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">
                    {{ $headOfficial?->name ?? 'Kepala Desa Blanakan' }}
                </p>
            </div>
        </div>
    </div>
</body>
</html>
