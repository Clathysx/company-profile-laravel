<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan News</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        .header p {
            margin: 4px 0;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th {
            background-color: #eeeeee;
            text-align: center;
        }

        th, td {
            padding: 8px;
            vertical-align: top;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Laporan Data News</h2>
    <p>PT Pippeline Technologies Indonesia</p>
    <p>Company Profile Backend System</p>
</div>

<div class="info">
    <p>
    <strong>Tanggal Cetak:</strong>
    {{ now()->translatedFormat('d F Y, H:i') }} WIB
</p>
</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="25%">Judul</th>
            <th width="20%">Tanggal Publish</th>
            <th width="50%">Isi Berita</th>
        </tr>
    </thead>

    <tbody>
        @foreach($news as $item)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $item->title }}</td>
                <td style="text-align: center;">{{ $item->published_date }}</td>
                <td>{{ Str::limit($item->content, 180) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>Mengetahui,</p>
    <br><br>
    <p><strong>Administrator</strong></p>
</div>

</body>
</html>