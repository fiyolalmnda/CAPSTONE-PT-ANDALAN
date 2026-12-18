<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perintah Mutasi - {{ $noSurat }}</title>
    <style>
        @page {
            margin: 18mm 18mm 18mm 18mm;
        }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #0b1e36;
            padding-bottom: 8px;
        }
        .kop-sub-rule {
            border-top: 1px solid #0b1e36;
            margin-top: 2px;
            margin-bottom: 16px;
        }
        .logo-box {
            width: 52px;
            height: 52px;
            background-color: #0b1e36;
            color: #38bdf8;
            text-align: center;
            vertical-align: middle;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
        }
        .company-name {
            font-size: 15px;
            font-weight: bold;
            color: #0b1e36;
            letter-spacing: 0.6px;
            margin: 0;
        }
        .company-div {
            font-size: 9.5px;
            font-weight: bold;
            color: #334155;
            margin: 2px 0 3px 0;
        }
        .company-addr {
            font-size: 8.5px;
            color: #64748b;
            margin: 0;
            line-height: 1.35;
        }
        .doc-title-wrap {
            text-align: center;
            margin: 14px 0 16px 0;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0b1e36;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0 0 3px 0;
        }
        .doc-number {
            font-size: 10.5px;
            font-weight: bold;
            color: #334155;
            font-family: "DejaVu Sans Mono", monospace;
        }
        .intro-text {
            margin: 0 0 12px 0;
            text-align: justify;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            margin-bottom: 14px;
        }
        .meta-table td {
            padding: 7px 10px;
            vertical-align: top;
            border: 1px solid #e2e8f0;
            width: 50%;
        }
        .meta-label {
            font-size: 8.5px;
            color: #64748b;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }
        .meta-value {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f172a;
        }
        .meta-value-accent {
            font-size: 10.5px;
            font-weight: bold;
            color: #047857;
        }
        .section-heading {
            font-size: 10px;
            font-weight: bold;
            color: #0b1e36;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0 0 6px 0;
        }
        .crew-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .crew-table th {
            background-color: #0b1e36;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #0b1e36;
        }
        .crew-table td {
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            font-size: 9.5px;
        }
        .crew-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .crew-name {
            font-weight: bold;
            color: #0f172a;
        }
        .crew-sub {
            font-size: 8.5px;
            color: #475569;
        }
        .crew-mono {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 8.5px;
            color: #475569;
        }
        .rules-box {
            margin-bottom: 18px;
        }
        .rules-list {
            margin: 4px 0 0 0;
            padding-left: 16px;
            font-size: 9.5px;
            color: #334155;
        }
        .rules-list li {
            margin-bottom: 4px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #cbd5e1;
            padding-top: 12px;
            margin-top: 14px;
        }
        .footer-table td {
            vertical-align: bottom;
            padding-top: 12px;
        }
        .tembusan {
            font-size: 8.5px;
            color: #64748b;
            line-height: 1.5;
        }
        .sign-cell {
            width: 44%;
            text-align: center;
        }
        .sign-date {
            font-size: 9.5px;
            color: #334155;
            margin-bottom: 2px;
        }
        .sign-company {
            font-size: 9.5px;
            font-weight: bold;
            color: #0b1e36;
        }
        .stamp-wrap {
            margin: 10px auto 8px auto;
            width: 140px;
            padding: 8px 6px;
            border: 1.5px solid #0284c7;
            border-radius: 6px;
            color: #0369a1;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            line-height: 1.35;
        }
        .sign-name {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f172a;
            text-decoration: underline;
            margin-top: 4px;
        }
        .sign-role {
            font-size: 9px;
            color: #475569;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Resmi -->
    <table class="kop-table">
        <tr>
            <td style="width: 62px; vertical-align: middle; padding-bottom: 8px;">
                <div class="logo-box" style="line-height: 52px;">AML</div>
            </td>
            <td style="vertical-align: middle; padding-bottom: 8px;">
                <p class="company-name">PT ANDALAN MARITIM LOGISTIK</p>
                <p class="company-div">DIVISI CREW MANAGEMENT &amp; MARINE HUMAN RESOURCES</p>
                <p class="company-addr">
                    Gedung Graha Maritim Lt. 8, Jl. Pelabuhan Utama No. 45, Tanjung Priok, Jakarta Utara 14310<br>
                    Telp: (021) 4390-8821 | Email: crewing.executive@andalanmaritim.co.id
                </p>
            </td>
        </tr>
    </table>
    <div class="kop-sub-rule"></div>

    <!-- Judul Dokumen -->
    <div class="doc-title-wrap">
        <div class="doc-title">SURAT PERINTAH MUTASI PELAUT (SPM)</div>
        <div class="doc-number">Nomor: {{ $noSurat }}</div>
    </div>

    <!-- Narasi Pembuka -->
    <p class="intro-text">
        Menindaklanjuti persetujuan Crewing Manager atas rencana penugasan dan rotasi kru kapal
        <strong>{{ $refPlotting !== '-' ? $refPlotting : 'operasional armada' }}</strong>
        demi kelancaran operasional pelayaran armada PT Andalan Maritim Logistik, dengan ini ditetapkan
        Surat Perintah Mutasi bagi <strong>{{ count($crews) }} orang personil pelaut</strong> sebagaimana tercantum di bawah ini:
    </p>

    <!-- Informasi Penugasan -->
    <table class="meta-table">
        <tr>
            <td>
                <span class="meta-label">Kapal Tujuan Penugasan</span>
                <span class="meta-value">{{ $kapal }}</span>
            </td>
            <td>
                <span class="meta-label">Pelabuhan Serah Terima (Handover)</span>
                <span class="meta-value">{{ $pelabuhan }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="meta-label">Tanggal Efektif Onboard</span>
                <span class="meta-value-accent">{{ $tglEfektif }}</span>
            </td>
            <td>
                <span class="meta-label">Jenis Mutasi</span>
                <span class="meta-value">{{ $jenisMutasi }}</span>
            </td>
        </tr>
    </table>

    <!-- Tabel Daftar Seluruh Kru dalam 1 Dokumen PDF -->
    <div class="section-heading">Daftar Personil Kru Yang Dimutasi ({{ count($crews) }} Kru)</div>
    <table class="crew-table">
        <thead>
            <tr>
                <th style="width: 28px; text-align: center;">No</th>
                <th style="width: 30%;">Kru Naik (Onboard)</th>
                <th style="width: 18%;">Posisi</th>
                <th style="width: 17%;">No. Buku Pelaut</th>
                <th style="width: 27%;">Kru Turun (Offboard)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($crews as $idx => $crew)
                <tr>
                    <td style="text-align: center; font-weight: bold;">{{ $idx + 1 }}</td>
                    <td>
                        <div class="crew-name">{{ $crew['kruOn'] }}</div>
                        <div class="crew-sub">Status: {{ $crew['statusPelaksanaan'] }}</div>
                    </td>
                    <td style="font-weight: bold;">{{ $crew['posisiOn'] }}</td>
                    <td class="crew-mono">{{ $crew['noBukuPelautOn'] }}</td>
                    <td>
                        @if (!empty($crew['kruOff']) && $crew['kruOff'] !== '-')
                            <div class="crew-name">{{ $crew['kruOff'] }}</div>
                            <div class="crew-sub">{{ $crew['posisiOff'] }} &bull; {{ $crew['alasanOff'] }}</div>
                        @else
                            <span class="crew-sub">- (Penugasan Onboard Baru)</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ketentuan Operasional -->
    <div class="rules-box">
        <div class="section-heading">Ketentuan dan Instruksi Operasional:</div>
        <ol class="rules-list">
            <li>Seluruh kru yang tercantum pada surat ini wajib melaksanakan serah terima posisi (handover) secara tertib dengan menandatangani dokumen <em>Master Turn-Over Record</em>.</li>
            <li>Seluruh kru wajib membawa dokumen asli pelaut (Sertifikat, MCU aktif, dan Buku Pelaut) serta mematuhi Sistem Manajemen Keselamatan (ISM Code) PT Andalan Maritim Logistik.</li>
            @if (!empty($catatan))
                <li>{{ $catatan }}</li>
            @endif
        </ol>
    </div>

    <!-- Tembusan & Tanda Tangan -->
    <table class="footer-table">
        <tr>
            <td class="tembusan">
                <strong>Tembusan:</strong><br>
                1. Nahkoda {{ $kapal }}<br>
                2. Head of Support Service<br>
                3. Crewing Manager &amp; Staff Crewing<br>
                4. Arsip Divisi Crewing PT Andalan Maritim Logistik
            </td>
            <td class="sign-cell">
                <div class="sign-date">Jakarta, {{ $tglSurat }}</div>
                <div class="sign-company">PT ANDALAN MARITIM LOGISTIK</div>
                <div class="stamp-wrap">
                    PT ANDALAN MARITIM LOGISTIK<br>
                    &#9733; DISAHKAN SECARA DIGITAL &#9733;<br>
                    CREW MANAGEMENT DEPT.
                </div>
                <div class="sign-name">{{ $penandatangan }}</div>
                <div class="sign-role">{{ $posisiTtd }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
