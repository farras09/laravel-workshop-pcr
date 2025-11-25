<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>


</head>
<body>
    <a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa  </a>
<table border="1">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $mhs)
        <tr>
            <td>{{$mhs->nama}}</td>
            <td>{{$mhs->nim}}</td>
            <td>
                <a href="{{route('mahasiswa.edit', $mhs->id)}}">Edit Mahasiswa</a>
                <form action="{{route('mahasiswa.destroy', $mhs->id)}}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus Mahasiswa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
