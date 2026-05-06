<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
@include('nav.navbar')
    <title>edit</title>
</head>
<body>
    <form action="{{ route('postedit', $buku->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $buku->id }}">

    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
    </div>
    <div class="mb-3">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" value="{{ $buku->tahun_terbit }}" required>
    </div>
    <div class="mb-3">
        <label>Sampul Buku (Kosongkan jika tidak ganti)</label>
        <br>
        <img src="{{ asset($buku->sampul_buku . '.jpg') }}" width="100" class="mb-2">
        <input type="file" name="sampul_buku" class="form-control">
    </div>
    <button type="submit" class="btn btn-warning">Update Buku</button>
</form>
</body>
</html>