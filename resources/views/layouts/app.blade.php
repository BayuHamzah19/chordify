<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chordify - Koleksi Chord Lagu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="font-bold text-lg">Chordify</a>
            <div>
                <a href="/" class="px-3 hover:underline">Home</a>
                <a href="/admin/dashboard" class="px-3 hover:underline">Admin</a>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>

    <footer class="bg-blue-600 text-white text-center p-4">
        <p>© {{ date('Y') }} Chordify. All rights reserved.</p>
    </footer>
</body>
</html>
