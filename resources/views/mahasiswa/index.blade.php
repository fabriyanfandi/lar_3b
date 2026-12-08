<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Mahasiswa</title>
</head>
<body>
    <h1>Direktori Mahasiswa</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('mahasiswa.create') }}">
            Tambah Mahasiswa
        </a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->prodi }}</td>
                    <td><a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a> |
                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display: inline;"
                            onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                            @csrf
                            @method('DELETE')
                            <a href="#" onclick="event.preventDefault(); this.closest('form').requestSubmit();" style="color: red;">Hapus</a>
                        </form></td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Belum ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>