<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Perpustakaan</a>
        <a class="navbar-brand" href="{{ route('kelolabuku') }}">Kelola Buku</a>
        
        <div class="d-flex align-items-center">
            <span class="text-white me-3">Halo, {{ auth()->user()->name ?? 'Member' }}</span>
            
            <div class="me-3">
                @if(auth()->user()->profile_foto)
                    <img src="{{ asset('storage/profiles/' . auth()->user()->profile_foto) }}" 
                         alt="Foto Profil" 
                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white;">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'User' }}&background=0d6efd&color=fff" 
                         alt="Foto Profil" 
                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white;">
                @endif
            </div>

            <a href="/logout" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>