<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Quote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .card { border-radius: 20px; border: none; }
        .label-custom { font-weight: 600; font-size: 0.85rem; color: #636e72; text-transform: uppercase; }
        .btn-save { background: #2d3436; color: white; border-radius: 12px; padding: 12px; font-weight: 600; border: none; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <a href="{{ route('quotes.index') }}" class="text-decoration-none text-muted small mb-3 d-inline-block">← Back</a>
                <div class="card shadow-sm p-4">
                    <h3 class="fw-bold mb-4">Share Wisdom</h3>
                    <form action="{{ route('quotes.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="label-custom mb-2">The Author</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="label-custom mb-2">The Message</label>
                            <textarea name="content" class="form-control" rows="6" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-save shadow-sm">Publish Quote</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>