<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Customer' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans flex">

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold">{{ $title ?? 'Customer' }}</h2>
        </header>

        <!-- Content -->
        <main class="p-6 flex-1 overflow-auto">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
