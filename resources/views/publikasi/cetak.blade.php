<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Rekap Publikasi</title>
  <style>
    body { font-family: Arial; } table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 4px; font-size: 12px; word-break: break-all; }
  </style>
</head>
<body onload="window.print()">
  <h3>Rekapitulasi Publikasi Media DISKOMINFOTIK NTB</h3>
  <table>
    <tr><th>No</th><th>Tanggal</th><th>Judul</th><th>Platform</th><th>Kategori</th><th>Tautan</th></tr>
    @foreach($publikasis as $item)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $item->tanggal_tayang->format('d-m-Y') }}</td>
      <td>{{ $item->judul_konten }}</td>
      <td>{{ $item->platform->nama_platform }}</td>
      <td>{{ $item->kategori->nama_kategori }}</td>
      <td>{{ $item->link_publikasi }}</td>
    </tr>
    @endforeach
  </table>
</body>
</html>