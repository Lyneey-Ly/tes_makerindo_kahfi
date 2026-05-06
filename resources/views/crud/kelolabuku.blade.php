<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
@include('nav.navbar')
    <title>kelola buku</title>
</head>
<body>
    <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kelola Data Buku</h3>
        <a href="{{ route('tambah') }}" class="btn btn-primary">Tambah Buku</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Sampul</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td>
                            <img src="{{ asset($book->sampul_buku . '.jpg') }}" 
                                 alt="Cover" width="50" class="img-thumbnail">
                        </td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->tahun_terbit }}</td>
                        <td>
                            <span class="badge {{ $book->status == 'tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($book->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('hapusbuku', $book->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>