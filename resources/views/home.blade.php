<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Katalog Perpustakaan</title>
    @include('nav.navbar')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container">
        <h3 class="mb-4">Daftar Buku Tersedia</h3>

        <div class="row">
            @foreach($books as $book)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $book->sampul_buku ? asset($book->sampul_buku . '.jpg') : 'https://via.placeholder.com/150' }}" 
     class="card-img-top p-2" 
     alt="Cover" 
     style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->judul }}</h5>
                        <p class="card-text text-muted small">Penulis: {{ $book->penulis }}</p>
                        <p class="card-text small"><strong>Rak:</strong> {{ $book->rak_buku->name }} ({{ $book->rak_buku->lokasi }})</p>
                    </div>
                    
                    <div class="card-footer bg-white border-0">
                        @if($book->status == 'tersedia')
                            <form action="{{ route('pinjam.buku', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">Pinjam Buku</button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Sedang Dipinjam</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>