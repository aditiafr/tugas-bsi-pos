<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/icon_univ_bsi.png') }}" />
    <title>tokoonline - Login</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Logo Section -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-8 text-center">
                <!-- <img src="{{ asset('image/logo.png') }}" alt="logo" class="mx-auto h-20 mb-4" /> -->
                <h1 class="text-white text-2xl font-bold">Sistem Point Of Sale</h1>
                <!-- <p class="text-blue-100 mt-2">Sistem Point Of Sale</p> -->
            </div>

            <!-- Error Message -->
            @if(session()->has('error'))
            <div class="mx-6 mt-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            </div>
            @endif

            <!-- Login Form -->
            <div id="loginform" class="p-8">
                <form action="{{ route('backend.login') }}" method="post">
                    @csrf

                    <!-- Email Field -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">
                            <i class="fas fa-user mr-2 text-blue-600"></i>Username
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:border-blue-500 transition-colors @error('username') border-red-500 @enderror"
                                placeholder="Masukkan username Anda" />
                            @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-blue-600"></i>Password
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                name="password"
                                class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:border-blue-500 transition-colors @error('password') border-red-500 @enderror"
                                placeholder="Masukkan password Anda" />
                            @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-8 py-4 text-center text-sm text-gray-600">
                <p>Kelompok 3 - Sistem Point Of Sale</p>
                <p class="mt-1">
                    <a href="https://bsi.ac.id/" class="text-blue-600 hover:underline font-semibold">Kuliah..? BSI Aja !!!</a>
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
</body>

</html>