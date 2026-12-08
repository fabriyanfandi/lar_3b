@props(['title' => 'Direktori Mahasiswa'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">
    @auth
        <nav class="bg-slate-800 text-white px-6 py-3 flex items-center justify-between">
            <a href="{{ route('mahasiswa.index') }}" class="font-semibold text-lg">
                Direktori Mahasiswa
            </a>
            <div class="flex items-center gap-4 text-sm">
                <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    @endauth

    <main class="max-w-4xl mx-auto p-6">
        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
