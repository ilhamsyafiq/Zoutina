<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoutina Agent Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-8">
        <!-- Header -->
         @if(session('success'))
    <div id="success-popup" class="fixed top-5 right-5 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-2">
        <span>{{ session('success') }}</span>
        <button onclick="document.getElementById('success-popup').style.display='none'" class="ml-4 font-bold">✕</button>
    </div>

    <script>
        // auto hide after 3 seconds
        setTimeout(() => {
            const popup = document.getElementById('success-popup');
            if(popup) popup.style.display = 'none';
        }, 3000);
    </script>
@endif
@if ($errors->any())
    <div class="bg-red-100 p-4 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <h2 class="text-2xl font-bold text-center mb-6">Zoutina Agent Registration</h2>

    <form action="{{ route('agent.register') }}" method="POST" class="space-y-5">
      @csrf
      <div>
        <label class="block text-sm font-medium">Full Name</label>
        <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg">
      </div>

      <div>
        <label class="block text-sm font-medium">Email Address</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg">
      </div>

      <div>
        <label class="block text-sm font-medium">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg">
      </div>

      <div>
        <label class="block text-sm font-medium">Confirm Password</label>
        <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border rounded-lg">
      </div>

      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg">
        Register
      </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-6">
      Already have an account?
    <a href="{{ route('agent.login') }}" class="text-blue-600 hover:underline font-medium">Login here</a>

    </p>
  </div>
</div>
</body>
</html>
