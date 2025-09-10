<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Prodi</th>
            <th>Fakultas</th>
            <th>Semester</th>
        </tr>
        @foreach($mahasiswa as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->npm }}</td>
            <td>{{ $m->prodi }}</td>
            <td>{{ $m->fakultas }}</td>
            <td>{{ $m->semester }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
