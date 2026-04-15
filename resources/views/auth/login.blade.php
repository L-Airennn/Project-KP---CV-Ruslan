{{-- resources/views/auth/login.blade.php --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CV. Ruslan Jaya Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-md w-full max-w-md p-8">

        {{-- Logo / Header --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">CV. Ruslan Jaya Indonesia</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem Absensi & Penggajian Karyawan</p>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="contoh@email.com"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                           @error('email') border-red-400 @enderror"
                >
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            {{-- Tombol Login --}}
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium
                       py-2.5 rounded-lg text-sm transition duration-200">
                Masuk
            </button>

        </form>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-8">
            &copy; {{ date('Y') }} CV. Ruslan Jaya Indonesia
        </p>

    </div>

</body>
</html>