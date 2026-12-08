<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <p>Isi data mahasiswa pada formulir berikut.</p>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        <div>
            <label for="nim">NIM</label>
            <input
                id="nim"
                type="text"
                name="nim"
                value="{{ old('nim') }}"
                required
            >
            @error('nim')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama">Nama</label>
            <input
                id="nama"
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                required
            >
            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="prodi">Program Studi</label>
            <input
                id="prodi"
                type="text"
                name="prodi"
                value="{{ old('prodi') }}"
                required
            >
            @error('prodi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Mahasiswa</button>
    </form>

    <p>
        <a href="{{ route('mahasiswa.index') }}">
            Kembali ke Daftar Mahasiswa
        </a>
    </p>
</body>
</html>