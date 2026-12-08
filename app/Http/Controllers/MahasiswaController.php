<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

// Di dalam create() dan store():


// Di dalam edit() dan update() (setelah $mahasiswa = Mahasiswa::findOrFail($id);):


// Di dalam destroy() (setelah $mahasiswa = Mahasiswa::findOrFail($id);):


class MahasiswaController extends Controller
{
    public function index()
    {
     $mahasiswa = Mahasiswa::all();
     return view('mahasiswa.index', [
        'mahasiswa' => $mahasiswa,
        ]);
    }

    public function create()
    {
        return view('mahasiswa.create');
        Gate::authorize('create', Mahasiswa::class);
    }
    
    public function store(Request $request)
    {
    $validated = $request->validate([
        'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
        'nama' => ['required', 'string', 'max:100'],
        'prodi' => ['required', 'string', 'max:100'],
    ]);
    $mahasiswa = new Mahasiswa();
    $mahasiswa->nim = $validated['nim'];
    $mahasiswa->nama = $validated['nama'];
    $mahasiswa->prodi = $validated['prodi'];
    $mahasiswa->save();
    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil disimpan.');
    Gate::authorize('create', Mahasiswa::class);
    }

    public function edit($id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);
    return view('mahasiswa.edit', [
        'mahasiswa' => $mahasiswa,
    ]);
    Gate::authorize('update', $mahasiswa);
    }

    public function update(Request $request, $id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);
    Gate::authorize('update', $mahasiswa);
    Gate::authorize('delete', $mahasiswa);
    $validated = $request->validate([
        'nim' => [
            'required',
            'string',
            'max:20',
            Rule::unique('mahasiswa', 'nim')
                ->ignore($mahasiswa->id),
        ],
        'nama' => ['required', 'string', 'max:100'],
        'prodi' => ['required', 'string', 'max:100'],
    ]);

    $mahasiswa->nim = $validated['nim'];
    $mahasiswa->nama = $validated['nama'];
    $mahasiswa->prodi = $validated['prodi'];

    $mahasiswa->save();

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui.');
    Gate::authorize('update', $mahasiswa);
    }

    public function destroy($id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->delete();
    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
    Gate::authorize('delete', $mahasiswa);
    }
}
