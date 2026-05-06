<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Tambah</title>
    @include('nav.navbar')
</head>
<body>
    <form action="{{ route('postbuku') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ISBN</label>
        <input type="text" name="isbn" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Sampul Buku</label>
        <input type="file" name="sampul_buku" class="form-control">
    </div>
    <div class="mb-3">
        <label>ID Rak</label>
        <input type="number" name="rak_buku_id" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Buku</button>
</form>
    
</body>
</html>