<!-- resources/views/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan Digital</title>
    <!-- Memanggil Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans antialiased">

    <!-- Memanggil komponen navbar di sini -->
    @include('navbar')

    <!-- Container Utama untuk Konten -->
    <main class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Bagian ini akan diisi oleh halaman lain -->
        @yield('content')
    </main>

</body>
</html>