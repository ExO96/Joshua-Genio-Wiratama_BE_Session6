<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
</head>
<body>
    <h1>Tambah Pasien</h1>

    <form method="POST" action="/patients">
        @csrf
        <input name="name" placeholder="Nama Pasien">
        <input name="phone" placeholder="No HP">
        <button>Tambah Pasien</button>
    </form>

    <br>
    <a href="/patients">Kembali</a>
</body>
</html>
