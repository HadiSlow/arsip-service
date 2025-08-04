<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah arsip baru</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container"> 
        <h1> Tambah Arsip baru</h1>
        <form action="{{ route('arsips.store')}}"method="post"  enctype="multipart/form-data" >
            @csrf
            <div >
                    <label for="archive_code">Kode Arsip</label>
                    <input type="text" name="archive_code" id="archive_code" required>
                    <label for="title">Judul</label>
                    <input type="text" name="title" id="title" required>
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description"></textarea>
                    <label for="category">Kategori</label>
                    <input type="text" name="category" id="category" required>
                    <label for="upload_at">Tanggal Unggah</label>
                    <input type="date" name="upload_at" id="upload_at" required>
                    <label for="file_path">File Arsip</label>
                    <input type="file" name="file_path" id="file_path">
                </div>

                <button type="submit" class="contrast">Simpan Arsip</button>
        </form>
</body>
</html>