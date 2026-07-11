<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Portfolio Akhmad Noor Wahyuni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Oxanium:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .font-audiowide { font-family: 'Audiowide', sans-serif; }
        body {
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
        }
        .input-field {
            background-color: #f9f9f9;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .input-field:focus {
            background-color: #ffffff;
            border-color: #D92243;
            box-shadow: 0 0 0 3px rgba(217, 34, 67, 0.1);
        }
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .btn-login {
            background: linear-gradient(135deg, #D92243 0%, #b01c34 100%);
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217, 34, 67, 0.3);
        }
        .btn-login:active {
            transform: translateY(0);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
    
    <div class="login-card w-full max-w-md">
        <div class="bg-merah to-merah px-8 pt-8 pb-6 rounded-t-lg">
            <div class="flex items-center justify-center mb-4">
                <svg class="w-12 h-10 group hover:rotate-90 transition duration-300" viewBox="0 0 105 92" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24.3148 37.8203L53.0114 0.806591L53.0138 0.808387L52.2626 16.0403L31.2238 43.1768L24.3148 37.8203Z" fill="#ffffff"/>
                    <path d="M81.0411 54.1794L52.3445 91.1932L52.3422 91.1914L53.0933 75.9594L74.1322 48.8229L81.0411 54.1794Z" fill="#ffffff"/>
                    <path d="M81.3134 37.6814L53.4994 -9.05991e-05L53.4971 0.00164926L53.8881 15.2471L74.2798 42.8732L81.3134 37.6814Z" fill="#ffffff"/>
                    <path d="M24.0428 54.3181L51.8568 91.9996L51.8591 91.9979L51.4681 76.7524L31.0764 49.1264L24.0428 54.3181Z" fill="#ffffff"/>
                    <path class="group-hover:-translate-x-2" d="M31.8723 45.7928L7.88953 58.2832L9.0639 31.2684L31.8723 45.7928Z" fill="#ffffff"/>
                    <path class="group-hover:translate-x-2" d="M72.8045 46.1051L96.7872 58.5955L95.6129 31.5806L72.8045 46.1051Z" fill="#ffffff"/>
                </svg>
            </div>
            <h1 class="text-white text-2xl font-audiowide text-center tracking-wider">LOGIN</h1>
            <p class="text-red-100 text-center text-sm mt-2">Akhmad Noor Wahyuni</p>
        </div>

        <!-- Form -->
        <div class="px-8 py-8">
            @if (session('failed'))
                <div class="bg-merah w-full">{{ session('failed') }}</div>
            @endif
            <form method="POST" action="/login" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-box-arrow-in-right mr-2 text-red-600"></i>Nama
                    </label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="name" 
                        class="input-field w-full px-4 py-3 rounded-lg outline-none"
                        placeholder="Masukkan Nama Anda"
                        required
                    >
                    @error('nama')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="bi bi-lock mr-2 text-red-600"></i>Password
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="input-field w-full px-4 py-3 rounded-lg outline-none pr-12"
                            placeholder="Masukkan password Anda"
                            required
                        >
                        <button 
                            type="button" 
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-red-600 transition"
                            onclick="togglePassword('password')"
                        >
                            <i class="bi bi-eye" id="toggle-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="w-full bg-merah hover:bg-hitam text-white font-semibold py-3 rounded-lg transition duration-300 mt-6"
                >
                    <i class="bi bi-box-arrow-in-right mr-2"></i>Login
                </button>

            </form>
        </div>
    </div>


    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById('toggle-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
