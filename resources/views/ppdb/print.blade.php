<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Bukti Pendaftaran PPDB - {{ $registration->registration_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 13px;
        }
        .card {
            border: 2px solid #047857;
            border-radius: 8px;
            padding: 25px;
            max-width: 750px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px double #047857;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #064e3b;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 14px;
            color: #d97706;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }
        .reg-number {
            text-align: center;
            background: #ecfdf5;
            border: 1px dashed #059669;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #064e3b;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table td {
            padding: 7px 5px;
            vertical-align: top;
        }
        .label {
            width: 32%;
            font-weight: bold;
            color: #555;
        }
        .colon {
            width: 3%;
        }
        .signatures {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            text-align: center;
            width: 40%;
        }
        .sig-space {
            height: 60px;
        }
        .notice {
            background: #f8fafc;
            border-left: 3px solid #047857;
            padding: 10px;
            font-size: 11px;
            color: #555;
            margin-top: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
            .card {
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="background: #047857; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer;">
            🖨️ Cetak / Simpan sebagai PDF
        </button>
    </div>

    <div class="card">
        <div class="header" style="display: flex; align-items: center; justify-content: center; gap: 20px; text-align: left;">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo LP Ma'arif NU" style="width: 85px; height: 60px; object-fit: contain;">
            <div>
                <h1 style="font-size: 16px;">LEMBAGA PENDIDIKAN MA'ARIF NU & YAYASAN HIDAYATUL MUBTADIIN</h1>
                <h2 style="font-size: 15px; margin: 2px 0;">MTs MA'ARIF NU 01 SIDAREJA (MANUSASI)</h2>
                <p style="margin: 2px 0;">NPSN: 69788336 • Akreditasi Madrasah</p>
                <p style="margin: 2px 0;">Alamat: Jl. Serbaguna RT. 001/RW. 003, Sudagaran, Kec. Sidareja, Kab. Cilacap, Jawa Tengah 53261</p>
            </div>
        </div>

        <div class="reg-number">
            BUKTI PENDAFTARAN SISWA BARU (PPDB 2026/2027)<br>
            NO: {{ $registration->registration_number }}
        </div>

        <table>
            <tr>
                <td class="label">Nama Lengkap Siswa</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($registration->full_name) }}</strong></td>
            </tr>
            <tr>
                <td class="label">NISN</td>
                <td class="colon">:</td>
                <td>{{ $registration->nisn }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="colon">:</td>
                <td>{{ $registration->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="colon">:</td>
                <td>{{ $registration->birth_place }}, {{ $registration->birth_date ? $registration->birth_date->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Asal Sekolah (SD/MI)</td>
                <td class="colon">:</td>
                <td>{{ $registration->school_origin }}</td>
            </tr>
            <tr>
                <td class="label">Pilihan Program</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($registration->program_choice) }}</strong></td>
            </tr>
            <tr>
                <td class="label">Nama Orang Tua / Wali</td>
                <td class="colon">:</td>
                <td>{{ $registration->parent_name }}</td>
            </tr>
            <tr>
                <td class="label">No. Telepon / WhatsApp</td>
                <td class="colon">:</td>
                <td>{{ $registration->parent_phone }}</td>
            </tr>
            <tr>
                <td class="label">Alamat Domisili</td>
                <td class="colon">:</td>
                <td>{{ $registration->address }}</td>
            </tr>
            <tr>
                <td class="label">Status Verifikasi</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($registration->status) }}</strong></td>
            </tr>
        </table>

        <div class="notice">
            <strong>Catatan untuk Calon Siswa & Wali Murid:</strong>
            <ol style="margin: 5px 0 0 15px; padding: 0;">
                <li>Kartu bukti pendaftaran ini wajib dibawa saat penyerahan berkas fisik dan daftar ulang di madrasah.</li>
                <li>Pantau pengumuman kelulusan melalui menu <em>Cek Status PPDB</em> di website resmi https://www.mtsnu1sdr.sch.id.</li>
            </ol>
        </div>

        <table style="margin-top: 40px; border: none;">
            <tr>
                <td style="width: 50%; text-align: center;">
                    Calon Siswa / Wali Murid,
                    <div class="sig-space"></div>
                    ( {{ $registration->parent_name }} )
                </td>
                <td style="width: 50%; text-align: center;">
                    Sidareja, {{ date('d F Y') }}<br>
                    Panitia PPDB MTs NU 1 Sidareja,
                    <div class="sig-space"></div>
                    ( _______________________ )
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
