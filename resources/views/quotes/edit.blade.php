<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .card { border-radius: 20px; border: none; }
        .btn-save { background: #2d3436; color: white; border-radius: 12px; padding: 12px; font-weight: 600; border: none; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <a href="{{ route('quotes.index') }}" class="text-decoration-none text-muted small mb-3 d-inline-block">← Batal</a>
                <div class="card shadow-sm p-4">
                    <h3 class="fw-bold mb-4">Edit Wisdom</h3>
                    <form action="{{ route('quotes.update', $quote->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="small fw-bold text-uppercase text-muted mb-2 d-block">Penulis</label>
                            <input type="text" name="author" class="form-control" value="{{ $quote->author }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-uppercase text-muted mb-2 d-block">Isi Quote</label>
                            <textarea name="content" class="form-control" rows="6" required>{{ $quote->content }}</textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-save shadow-sm">Update Quote</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>