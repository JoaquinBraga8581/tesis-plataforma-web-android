<!DOCTYPE html>
<html>
<head>
    <title>Test Cloudinary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 tacenter">
    <h2>Subir imagen a Cloudinary</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}<br>
            <img src="{{ session('url') }}" alt="Imagen subida" class="mw300px">
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/test-cloudinary" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="image" class="form-label">Selecciona una imagen:</label>
            <input type="file" class="form-control" name="image" required>
        </div>
        <button class="btn btn-primary">Subir</button>
    </form>
</body>
</html>
