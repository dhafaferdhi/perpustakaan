<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Penyerahan Tugas Akhir</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            margin: 0; 
            padding: 20px;
            background: white;
        }
        .wrap { 
            width: 780px; 
            margin: 0 auto; 
            border: 4px double #000; 
            padding: 18px; 
            position: relative;
            background: white;
        }
        .header { 
            text-align: center; 
            border-bottom: 2px solid #000; 
            padding-bottom: 8px; 
            position: relative;
        }
        .logo-left {
            position: absolute;
            left: 0;
            top: 0;
            width: 60px;
            height: 60px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
        .instansi { 
            font-weight: bold; 
            font-size: 26px; 
            letter-spacing: 1px; 
            margin-top: 10px;
        }
        .unit { 
            font-weight: bold; 
            font-size: 22px; 
            margin-top: -6px; 
        }
        .alamat { 
            font-size: 12px; 
            margin-top: 4px; 
        }
        .kode { 
            position: absolute; 
            right: 0; 
            top: 0; 
            border: 1px solid #000; 
            padding: 6px 10px; 
            font-size: 12px; 
        }
        .judul { 
            text-align: center; 
            font-weight: bold; 
            margin: 20px 0 10px; 
            font-size: 18px; 
        }
        .nomor { 
            text-align: center; 
            font-size: 14px; 
            margin-bottom: 16px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            font-size: 14px; 
        }
        td { 
            padding: 4px 2px; 
            vertical-align: top; 
        }
        .label { 
            width: 185px; 
        }
        .colon { 
            width: 12px; 
            text-align: center; 
        }
        .ttd { 
            margin-top: 26px; 
        }
        .qr { 
            text-align: center; 
            margin-top: 28px; 
            font-size: 22px; 
        }
        .footer-name { 
            text-align: right; 
            margin-top: 40px; 
            padding-right: 20px; 
        }
        .signature-logo {
            width: 80px;
            height: 80px;
            border: 1px solid #000;
            display: inline-block;
            margin: 10px 0;
            position: relative;
        }
        .signature-logo::before {
            content: "ITENAS";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            font-size: 12px;
        }
        .signature-logo::after {
            content: "UPT - PERPUSTAKAAN";
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 8px;
            font-weight: bold;
        }
        @media print { 
            .no-print { display: none; } 
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo-left">▲</div>
        <div class="kode">ITENAS.PER/F_PP/03</div>
        <div class="instansi">INSTITUT TEKNOLOGI NASIONAL</div>
        <div class="unit">UPT PERPUSTAKAAN</div>
        <div class="alamat">Jl. PHK. Mustopha No.23 Bandung 40286, Tlp. 022-7272215, pswt 128 dan 199,<br>Website: http://lib.itenas.ac.id, email: library@itenas.ac.id</div>
    </div>

    <div class="judul">BUKTI PENYERAHAN TUGAS AKHIR/THESIS</div>
    <div class="nomor">&laquo;{{ $record->nomor_surat ?? ('TA/'.date('Y').'/'.str_pad($record->id,3,'0',STR_PAD_LEFT)) }}&raquo;</div>

    <table>
        <tr>
            <td class="label">Telah diserahkan</td>
            <td class="colon">:</td>
            <td>&laquo;Tugas Akhir&raquo;</td>
        </tr>
        <tr>
            <td class="label">Nama</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->nama }}&raquo;</td>
        </tr>
        <tr>
            <td class="label">Nomor Induk Mahasiswa</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->nim }}&raquo;</td>
        </tr>
        <tr>
            <td class="label">Judul Tugas Akhir</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->title }}&raquo;</td>
        </tr>
        <tr>
            <td class="label">Pembimbing 1</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->pem1 }}&raquo;</td>
        </tr>
        <tr>
            <td class="label">Pembimbing 2</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->pem2 ?? '-' }}&raquo;</td>
        </tr>
        <tr>
            <td class="label">Tanggal Sidang</td>
            <td class="colon">:</td>
            <td>&laquo;{{ $record->tanggal_sidang }}&raquo;</td>
        </tr>
    </table>

    <div class="ttd">
        <table>
            <tr>
                <td style="width:55%">
                    Bandung, &laquo;{{ \Carbon\Carbon::parse($record->tgl_buat_surat ?? now())->translatedFormat('d F Y') }}&raquo;
                </td>
                <td style="text-align: right;">
                    Yang Menyerahkan
                    <br><br><br><br>
                    &laquo;{{ $record->nama }}&raquo;
                </td>
            </tr>
            <tr>
                <td style="width:55%">
                    Kepala UPT Perpustakaan
                    <br><br>
                    <div class="signature-logo"></div>
                    <br>
                    Azizullah Putri Akbar, S.Pd,
                </td>
                <td></td>
            </tr>
        </table>
    </div>

    <div class="qr">
        &laquo;LINK QR2&raquo;
    </div>
</div>

<div class="no-print" style="text-align:center; margin-top:12px;">
    <a href="javascript:window.print()" class="btn btn-primary">Cetak</a>
</div>
</body>
</html>


