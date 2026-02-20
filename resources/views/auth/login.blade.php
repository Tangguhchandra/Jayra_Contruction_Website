<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex bg-gray-100">

    <!-- KIRI : GAMBAR -->
    <div class="hidden md:block w-1/2">
        <img
            src="{{ asset('images/login-bg.png') }}"
            class="w-full h-full object-cover"
            alt="Construction Background">
    </div>

    <!-- KANAN : FORM LOGIN -->
    <div
        class="w-full md:w-1/2 flex items-center justify-center bg-white
               rounded-l-[60px] shadow-xl
               md:-ml-20 z-10">

        <div class="w-full max-w-md px-10 py-12">

            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Welcome Admin!
            </h1>
            <p class="text-gray-500 mb-8">
                Silahkan login untuk melanjutkan
            </p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-5">
                    <label class="block text-gray-600 mb-1">Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="example@gmail.com"
                        class="w-full px-4 py-3 border rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        required autofocus>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- PASSWORD -->
                <div class="mb-6">
                    <label class="block text-gray-600 mb-1">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full px-4 py-3 border rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        required>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- FORGOT -->
                <div class="flex justify-end mb-6">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm text-gray-400 hover:text-gray-600">
                            Forgot your Password?
                        </a>
                    @endif
                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-custom-orange hover:bg-yellow-500
                           text-white py-3 rounded-lg font-semibold transition">
                    Login
                </button>

            </form>
        </div>
    </div>

</body>
</html>
