<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Mahasiswa</title>
</head>
<body>
    <h1>Direktori Mahasiswa</h1>

    <p>
    Login sebagai: <strong>{{ auth()->user()->name }}</strong>
    ({{ auth()->user()->role }})
</p>

<form action="{{ route('logout') }}" method="POST" style="margin-bottom: 16px;">
    @csrf
    <button type="submit">Logout</button>
</form>


    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @can('create', App\Models\Mahasiswa::class)
    <p>
        <a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
    </p>
@endcan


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
                    <td>
    @can('update', $mhs)
        <a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a>
    @endcan

    @can('delete', $mhs)
        |
        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display: inline;"
              onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" style="color: red;">Hapus</button>
        </form>
    @endcan
</td>

                </tr>
            @empty
    <tr>
        <td colspan="4">
            Belum ada data mahasiswa.
        </td>
    </tr>
@endforelse

        </tbody>
    </table>
</body>
</html>