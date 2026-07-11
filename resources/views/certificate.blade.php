<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Certificate - Akhmad Noor Wahyuni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Oxanium:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .font-audiowide { fontj-family: 'Audiowide', sans-serif; }
        .cursor { font-weight: bold; animation: blink 0.7s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
        #mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out, opacity 0.3s ease;
            opacity: 0;
        }

        #mobile-menu.active {
            max-height: 500px;
            opacity: 1;
        }
    </style>
</head>
<body class="bg-putih min-h-screen flex flex-col font-sans">
    <nav class="bg-putih px-4 md:px-8 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-[60px] h-[52px] md:w-[105px] md:h-[92px] hover:rotate-90 group transition duration-300" viewBox="0 0 105 92" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24.3148 37.8203L53.0114 0.806591L53.0138 0.808387L52.2626 16.0403L31.2238 43.1768L24.3148 37.8203Z" fill="#722F37"/>
                    <path d="M81.0411 54.1794L52.3445 91.1932L52.3422 91.1914L53.0933 75.9594L74.1322 48.8229L81.0411 54.1794Z" fill="#722F37"/>
                    <path d="M81.3134 37.6814L53.4994 -9.05991e-05L53.4971 0.00164926L53.8881 15.2471L74.2798 42.8732L81.3134 37.6814Z" fill="#722F37"/>
                    <path d="M24.0428 54.3181L51.8568 91.9996L51.8591 91.9979L51.4681 76.7524L31.0764 49.1264L24.0428 54.3181Z" fill="#722F37"/>
                    <path class="group-hover:-translate-x-2" d="M31.8723 45.7928L7.88953 58.2832L9.0639 31.2684L31.8723 45.7928Z" fill="#722F37"/>
                    <path class="group-hover:translate-x-2" d="M72.8045 46.1051L96.7872 58.5955L95.6129 31.5806L72.8045 46.1051Z" fill="#722F37"/>
                </svg>
                <h1 class="ml-2 md:ml-4 text-merah text-sm md:text-[20px] font-audiowide uppercase tracking-wider">Akhmad Noor Wahyuni</h1>
            </div>

            <button id="burger" class="lg:hidden text-2xl text-merah" onclick="toggleNavbar()">
                <i class="bi bi-list"></i>
            </button>

            <div class="hidden lg:flex items-center justify-around bg-merah w-[600px] h-[55px] text-white rounded-lg px-4">
                <a href="/" class="px-3 py-1 rounded hover:bg-hitam transition">Home</a>
                <a href="about_me" class="px-3 py-1 rounded hover:bg-hitam transition">About me</a>
                <a href="skill" class="px-3 py-1 rounded hover:bg-hitam transition">Skills</a>
                <a href="project" class="px-3 py-1 rounded hover:bg-hitam transition">Project</a>
                <a href="#" class="px-3 py-1 rounded bg-hitam transition">Certificate</a>
                <a href="contact" class="px-3 py-1 rounded hover:bg-hitam transition">Contact</a>
            </div>
        </div>

        <div id="mobile-menu" class="bg-merah mt-4 rounded-lg lg:hidden flex flex-col">
            <a href="/" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Home</a>
            <a href="about_me" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">About me</a>
            <a href="skill" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Skills</a>
            <a href="project" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Project</a>
            <a href="#" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Certificate</a>
            <a href="contact" class="p-4 text-white hover:bg-hitam">Contact</a>
        </div>
    </nav>

    <main class="bg-putih flex justify-center">
        @if($certificates->count() > 0)
            <div class="ml-[4px] md:ml-[64px] lg:ml-[80px] flex flex-wrap gap-6 p-4">
                @foreach ($certificates as $certificate)
                    <div class="w-full max-w-[500px] bg-merah rounded-2xl p-4 grid grid-cols-2 gap-4 h-full items-center">
                        
                        <div class="flex flex-col items-center justify-center overflow-hidden rounded-xl h-full">
                            <img class="transform grayscale-0 md:grayscale lg:grayscale hover:grayscale-0 max-h-full object-contain p-2 transition duration-300" 
                                src="{{ file_exists(public_path('storage/CertificateFoto/' . $certificate->foto)) ? url('storage/CertificateFoto/' . rawurlencode($certificate->foto)) : asset('image/coding.jfif') }}" 
                                alt="">
                        </div>
                        
                        <div class="text-white p-4 bg-hitam rounded-xl h-full flex flex-col justify-between">
                            <div>
                                <h1 class="text-lg font-bold truncate">{{ $certificate->judul }}</h1>
                                <p class="text-sm text-gray-300 line-clamp-2 mt-2">{{ $certificate->deskripsi }}</p>
                            </div>
                            
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <h1 class="text-xl">Belum ada certificate</h1>
        @endif
    </main>

    <footer class="mt-auto py-8 bg-putih flex flex-col items-center gap-4 bg-gray-50">
        <div class="flex gap-4">
            <div class="hover:bg-hitam hover:scale-[1.05] hover:-translate-y-[5px] duration-300 transition bg-merah text-white flex items-center justify-center w-10 h-10 rounded-md">
                <a href="https://www.instagram.com/kuroshanki/" target="_blank"><i class="bi bi-instagram"></i></a>
            </div>
            <div class="hover:bg-hitam hover:scale-[1.05] hover:-translate-y-[5px] duration-300 transiiton bg-merah text-white flex items-center justify-center w-10 h-10 rounded-md">
                <a href="https://www.facebook.com/profile.php?id=61556996572847"><i class="bi bi-facebook"></i></a>
            </div>
        </div>
        <p class="text-sm text-gray-600 px-4 text-center">
            Copyright &copy; 2026 **Akhmad Noor Wahyuni**. All rights reserved.
        </p>
    </footer>

    <script>
        function toggleNavbar() {
            const menu = document.getElementById("mobile-menu");
            menu.classList.toggle("active");
        }
    </script>
</body>
</html>