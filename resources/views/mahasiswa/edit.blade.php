<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <p>Perbarui data mahasiswa di bawah ini.</p>

    <form
        action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div>
            <label for="nim">NIM</label>
            <input
                type="text"
                id="nim"
                name="nim"
                value="{{ old('nim', $mahasiswa->nim) }}"
                required
            >

            @error('nim')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama">Nama</label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $mahasiswa->nama) }}"
                required
            >

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="prodi">Program Studi</label>
            <input
                type="text"
                id="prodi"
                name="prodi"
                value="{{ old('prodi', $mahasiswa->prodi) }}"
                required
            >

            @error('prodi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p>
        <a href="{{ route('mahasiswa.index') }}">
            Batal
        </a>
    </p>
</body>
</html>