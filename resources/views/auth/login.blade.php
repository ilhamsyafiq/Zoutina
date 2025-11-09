<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoutina Agent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
        <h2 class="text-center text-xl font-semibold mb-6">Zoutina Agent Portal</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm mb-1">Email</label>
<input type="text" name="email" id="email" class="border border-gray-300 rounded w-full px-3 py-2" placeholder="Enter your email">

            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm mb-1">Password</label>
                <input type="password" name="password" id="password" class="border border-gray-300 rounded w-full px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400" placeholder="Value">
            </div>
            <button type="submit" class="w-full bg-black text-white py-2 rounded hover:bg-gray-800 transition">Sign In</button>
        </form>

       <!-- Register Link -->
        <div class="mt-6 text-center">
            <a href="{{ route('agent.register') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                Register Here
            </a>
        </div>
    </div>
</body>
</html>
