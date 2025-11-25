<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="{{ route('mahasiswa.store')}}" method="POST">
        @csrf
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" required>
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama" required>
        <input type="submit">
    </form>
</body>

</html>
