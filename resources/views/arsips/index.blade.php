<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Arsip</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
</head>
<body>
    <main class="container">
        <nav>
            <ul><li><strong>Archive online</strong></li></ul>
            <ul><li><a href="{{ route('arsip.index') }}">Daftar Arsip</a></li></ul>
        </nav>
        <h1> Daftar Arsip </h1>
        <a href="{{ route('arsips.create') }}" role="button">tambah arsip</a>

        <figure>
    <table>
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">archive_code</th>
                <th scope="col">Title</th>
                <th scope="col">Category</th>
                <th scope="col">Uploaded_at</th>
                <th scope="col">File_Path</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($arsips as $arsip)
                <tr>
                   <th scope="row">{{ $arsip->id }}</th>
                    <td>{{ $arsip->archive_code }}</td>
                    <td>{{ $arsip->title }}</td>
                    <td>{{ $arsip->category }}</td>
                    <td>{{ \carbon\carbon::parse($arsip->upload_at)->format('d M Y') }}</td>
                    <td>
                        @if ($arsip->file_path)
                            <a href="{{ asset('storage/' .$arsip->file_path) }}" target="_blank">Download</a>
                        @else
                            No file available
                        @endif
                    </td>
                    <td>{{ $arsip->created_at ? $arsip->created_at->format('d M Y') : '-' }}</td>
                    <td>
                    <form action="{{ route ('arsips.destroy', $arsip) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this archive?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="Secondary outline">Hapus</button>
                    </form>    
                    </td>

                    <td>
                        <a href="{{ route('arsips.edit', $arsip->id) }}" role="button">Edit</a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5">Tidak ada data di databases</td>
                </tr>
            @endforelse
        </tbody>
    </main>
</body>
</html>