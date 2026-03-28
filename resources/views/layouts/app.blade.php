<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanban Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex flex-col">

        <header class="bg-blue-600 text-white p-4 shadow-md">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold">Kanban Clone</a>
                <div>
                    <a href="{{ route('boards.create') }}"
                        class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">Create
                        Board</a>
                </div>
            </div>
        </header>

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-500 text-white p-3 rounded-md mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-500 text-white p-3 rounded-md mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

</body>

</html>