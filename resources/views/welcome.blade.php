<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-900 flex items-center justify-center h-screen">

    <div class="bg-white p-10 rounded-xl shadow-xl text-center w-96">

        <h1 class="text-4xl font-bold mb-4 text-gray-800">
            📚 Perpustakaan App
        </h1>

        <p class="text-gray-500 mb-8">
            Sistem Manajemen Buku Laravel
        </p>

        <div class="space-y-4">

            <a href="{{ route('login') }}"
                class="block w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg">

                Login

            </a>

            <a href="{{ route('register') }}"
                class="block w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg">

                Register

            </a>

        </div>

    </div>

</body>
</html>