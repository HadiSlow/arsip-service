<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Arsip</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h1>Edit Arsip</h1>
        <form action="{{ route('arsips.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Archive Code
                <input type="text" name="archive_code" value="{{ old('archive_code', $arsip->archive_code) }}" required>
            </label>

            <label>Title
                <input type="text" name="title" value="{{ old('title', $arsip->title) }}" required>
            </label>

            <label>Description
                <textarea name="description">{{ old('description', $arsip->description) }}</textarea>
            </label>

            <label>Category
                <input type="text" name="category" value="{{ old('category', $arsip->category) }}" required>
            </label>

            <label>Upload Date
               <input type="date" name="upload_at" value="{{ old('upload_at', \Carbon\Carbon::parse($arsip->upload_at)->format('Y-m-d')) }}">

            </label>

            <label>Upload File (Opsional)
                <input type="file" name="file_path">
            </label>

            @if ($arsip->file_path)
                <p>File sekarang: <a href="{{ asset('storage/' . $arsip->file_path) }}" target="_blank">Lihat File</a></p>
            @endif

            <button type="submit">Update</button>
        </form>
    </main>
</body>
</html>
