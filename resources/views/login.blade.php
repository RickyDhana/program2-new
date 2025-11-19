<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kitir dan Surat Tugas</title>
    <link rel="icon" type="image/png" href="/images/kalibrasi.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        /* Animasi dari referensi */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.98); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes slowZoom {
            0% { background-size: 100% 100%; }
            100% { background-size: 110% 110%; }
        }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        .animate-slide-in-up { opacity: 0; animation: slideInUp 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
        .animate-slow-zoom { background-repeat: no-repeat; background-position: center; animation: slowZoom 40s infinite alternate ease-in-out; }
    </style>
</head>

<body style="background: radial-gradient(circle at center, #0085FF, #003465);"
      class="min-h-screen text-gray-900 flex justify-center items-center p-4">

    <div class="max-w-screen-xl w-full m-0 sm:m-10 bg-white shadow-2xl sm:rounded-lg flex flex-1 animate-fade-in overflow-hidden">

        <div class="lg:w-1/2 xl:w-5/12 p-6 sm:p-12 flex flex-col justify-center items-center relative z-10">

            <img src="/images/logo_pal1.png" class="w-40 mb-8 animate-slide-in-up" style="animation-delay: 0.1s;" alt="Logo" />

            <h1 class="text-2xl xl:text-3xl font-bold mb-6 text-center animate-slide-in-up" style="animation-delay: 0.2s;">
                Login Kitir dan <br> Surat Tugas
            </h1>

            <div class="w-full max-w-xs animate-slide-in-up" style="animation-delay: 0.25s;">
                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm relative" role="alert">
                        <span class="block sm:inline text-sm font-medium">{{ $errors->first('login') }}</span>
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('login.process') }}" class="w-full max-w-xs">
                @csrf

                <div class="mb-2 animate-slide-in-up" style="animation-delay: 0.3s;">
                    <input
                        class="w-full px-8 py-4 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-blue-400 focus:bg-white transition-colors"
                        type="text"
                        name="username"
                        placeholder="Username"
                        required />
                </div>

                <div class="relative mt-5 animate-slide-in-up" style="animation-delay: 0.4s;">
                    <input
                        id="password"
                        class="w-full px-8 py-4 pr-12 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-blue-400 focus:bg-white transition-colors"
                        type="password"
                        name="password"
                        placeholder="Password"
                        required />

                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-4 flex items-center text-gray-500 hover:text-blue-600 transition-colors cursor-pointer">
                        <i id="eyeIcon" class="ph ph-eye text-xl"></i>
                    </button>
                </div>

                <button type="submit"
                    class="mt-8 tracking-wide font-semibold bg-[#0085FF] text-white w-full py-4 rounded-lg hover:bg-[#0063c0] transform hover:scale-[1.02] transition-all duration-300 ease-in-out flex items-center justify-center shadow-lg focus:outline-none animate-slide-in-up"
                    style="animation-delay: 0.5s;">
                    <span class="ml-3 text-base">
                        Login
                    </span>
                </button>
            </form>
        </div>

        <div class="flex-1 hidden lg:flex bg-blue-100 bg-center bg-cover animate-slow-zoom relative"
             style="background-image: url('/images/kanan.png');">
             <div class="absolute inset-0 bg-black opacity-10"></div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('ph-eye');
                eyeIcon.classList.add('ph-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('ph-eye-slash');
                eyeIcon.classList.add('ph-eye');
            }
        }
    </script>
</body>

</html>