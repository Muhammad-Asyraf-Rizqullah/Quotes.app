<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fdfdfd; }
        
        /* Mengubah warna teks quotes agar lebih kontras dan elegan */
        .quote-content { 
            font-size: 1.15rem; 
            color: #1a1a1a; /* Hitam pekat agar jelas dibaca */
            font-weight: 500;
            line-height: 1.6;
        }

        .quote-card { 
            border: none; 
            border-radius: 15px; 
            background: #fff; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); /* Shadow lebih halus */
            transition: 0.3s; 
        }
        
        .quote-card:hover { transform: translateY(-8px); box-shadow: 0 12px 20px rgba(0,0,0,0.08); }
        
        .btn-custom { border-radius: 10px; padding: 10px 25px; font-weight: 600; background-color: #2d3436; color: white; border: none; }
        
        /* Styling khusus untuk Alert Notifikasi agar terlihat modern */
        #success-alert {
            border-radius: 12px;
            background-color: #2d3436;
            color: #ffffff;
            border: none;
            transition: opacity 0.5s ease-out; /* Animasi saat menghilang */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-white border-bottom py-3">
        <div class="container">
            <span class="navbar-brand fw-bold mb-0">QUOTES.APP</span>
            <a href="{{ route('quotes.create') }}" class="btn btn-custom">Write New</a>
        </div>
    </nav>

    <div class="container py-5">
        @if(session('success'))
            <div id="success-alert" class="alert alert-dark shadow-sm mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            @forelse($quotes as $quote)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 quote-card p-4">
                        <div class="card-body d-flex flex-column">
                            <p class="quote-content mb-4 italic">"{{ $quote->content }}"</p>
                            
                            <div class="mt-auto">
                                <p class="text-muted fw-bold mb-1" style="font-size: 0.9rem;">— {{ $quote->author }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $quote->created_at->format('M d, Y') }}</small>
                                    <div>
                                        <a href="{{ route('quotes.edit', $quote->id) }}" class="btn btn-sm btn-outline-secondary border-0 fw-bold">EDIT</a>
                                        <button onclick="confirmDelete('{{ $quote->id }}')" class="btn btn-sm btn-outline-danger border-0 fw-bold">DELETE</button>
                                        
                                        <form id="delete-form-{{ $quote->id }}" action="{{ route('quotes.destroy', $quote->id) }}" method="POST" style="display: none;">
                                            @csrf @method('DELETE')
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">Belum ada quote.</div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Fitur 1: Konfirmasi Delete di Tengah Layar
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin mau delete?',
                text: "Data ini akan hilang selamanya!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2d3436',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }

        // Fitur 2: Notifikasi menghilang otomatis dalam 3 detik
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0'; // Memulai animasi transparan
                setTimeout(() => alert.remove(), 500); // Menghapus elemen dari HTML setelah animasi selesai
            }, 3000); // 3000ms = 3 detik
        }
    </script>
</body>
</html>