<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="{{ route('mahasiswa.update', $mahasiswa->id)}}" method="POST">
        @csrf
        @method('PUT')
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" value="{{ $mahasiswa->nim }}">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama" value="{{ $mahasiswa->nama }}">
        <input type="submit">
    </form>
</body>

</html>
