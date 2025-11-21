<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat {{ $surat->jenisSurat->nama_jenis ?? '' }}</title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.6; margin: 40px; }
        .kop-surat { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 25px; }
        .kop-surat img { position:absolute; top:30px; left:40px; width:85px; }
        .kop-text { display:inline-block; max-width:80%; }
        .kop-text h2, .kop-text h3, .kop-text p { margin: 0; padding: 0; }
        .kop-text h2 { font-size: 16pt; font-weight: bold; }
        .kop-text h3 { font-size: 14pt; font-weight: bold; }
        .kop-text p { font-size: 11pt; }

        .judul { text-align:center; font-weight:bold; text-decoration: underline; margin-top:10px; }
        .nomor { text-align:center; margin-bottom:25px; }

        .isi { margin: 0 20px; text-align: justify; }
        .isi table { margin-top:10px; margin-left:20px; }
        .isi td { padding: 2px 6px; vertical-align: top; }

        .ttd { text-align: right; margin-top: 60px; margin-right: 40px; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        <div class="kop-text">
            <h2>PEMERINTAH KABUPATEN PANDEGLANG</h2>
            <h3>KECAMATAN BANJAR</h3>
            <h2>PEMERINTAH DESA KADULIMUS</h2>
            <p>Jln. Salinggara Ds. Kadulimus Kec. Banjar Kab. Pandeglang 42252</p>
        </div>
    </div>

    {{-- JUDUL & NOMOR --}}
    <p class="judul">{{ strtoupper($surat->jenisSurat->nama_jenis ?? 'SURAT KETERANGAN') }}</p>
    <p class="nomor">Nomor : {{ $surat->nomor_surat }}</p>

    {{-- ISI SURAT --}}
    <div class="isi">
        <p>Yang bertanda tangan di bawah ini Kepala Desa Kadulimus Kecamatan Banjar Kabupaten Pandeglang dengan ini menerangkan bahwa :</p>

        <table>
            @foreach($surat->persyaratan as $item)
                <tr>
                    <td style="width:150px;">{{ $item->field }}</td>
                    <td style="width:10px;">:</td>
                    <td>{{ $item->value }}</td>
                </tr>
            @endforeach
        </table>

        <p style="margin-top:15px;">
            Demikian surat keterangan ini dibuat dengan sebenarnya, agar dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    {{-- TANDA TANGAN --}}
    <div class="ttd">
        <p>Kadulimus, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Desa Kadulimus</p>
        <br><br><br>
        <p><u>H. JAMIL</u></p>
    </div>

</body>
</html>
