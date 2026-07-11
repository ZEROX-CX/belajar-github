<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Portfolio - Akhmad Noor Wahyuni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Oxanium:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .font-audiowide { font-family: 'Audiowide', sans-serif; }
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

            <div class="hidden lg:flex items-center justify-around bg-merah w-[700px] h-[55px] text-white rounded-lg px-4">
                <a href="#" class="px-3 py-1 rounded bg-hitam transition">Home</a>
                <a href="about_meAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">About me</a>
                <a href="skillAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Skills</a>
                <a href="projectAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Project</a>
                <a href="certificateAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Certificate</a>
                <a href="contactAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Contact</a>
                <a href="/logout" class="px-3 py-1 rounded hover:bg-hitam transition">Log Out</a>
            </div>
        </div>

        <div id="mobile-menu" class="bg-merah mt-4 rounded-lg lg:hidden flex flex-col">
            <a href="#" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Home</a>
            <a href="about_meAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">About me</a>
            <a href="skillAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Skills</a>
            <a href="projectAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Project</a>
            <a href="certificateAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Certificate</a>
            <a href="contactAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Contact</a>
            <a href="/logout" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Log Out</a>
        </div>
    </nav>

    <main class="flex flex-col-reverse lg:flex-row items-center justify-between px-8 md:px-20 py-10 lg:py-20 gap-10">
        <div class="flex flex-col items-center lg:items-start text-center lg:text-left">
            <h1 class="text-4xl md:text-6xl lg:text-[64px] font-bold text-merah leading-tight">
                BACKEND <br> DEVELOPER
            </h1>
            <h2 class="text-2xl text-hitam md:text-4xl lg:text-[48px] mt-4 min-h-[60px]">
                <span  id="typing-text"></span><span class="cursor">_</span>
            </h2>
            
            <div class="flex mt-8 gap-4">
                <a href="contact" class="bg-merah hover:bg-hitam hover:scale-[1.05] duration-300 hover:-translate-y-[5px] text-white transition  px-8 py-3 rounded-md font-semibold">
                    Contact
                </a>
                <a href="https://github.com/ZEROX-CX" class="bg-merah hover:bg-hitam hover:scale-[1.05] hover:-translate-y-[5px] duration-300 text-white transition flex items-center justify-center w-12 h-12 rounded-md">
                    <i class="bi bi-github text-xl"></i>
                </a>
            </div>
        </div>

        <div class="relative animate-float">
            <img class="w-64 h-64 md:w-80 md:h-80 lg:w-[400px] lg:h-[400px] rounded-full border-4 border-merah object-cover shadow-xl" 
                src="{{ asset('image/fotomuka.jpg') }}" alt="Profile Photo">
        </div>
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
        // Toggle Mobile Navbar
        function toggleNavbar() {
            const menu = document.getElementById("mobile-menu");
            menu.classList.toggle("active");
        }

        // Typing Effect
        const textElement = document.getElementById("typing-text");
        const phrases = ["Who am i?", "Wahyu", "Backend Developer", "SUGEI!", "MONO SUGEI!"];
        let phraseIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;

        function type() {
            const currentPhrase = phrases[phraseIndex];
            
            if (isDeleting) {
                textElement.textContent = currentPhrase.substring(0, charIndex - 1);
                charIndex--;
                typeSpeed = 50;
            } else {
                textElement.textContent = currentPhrase.substring(0, charIndex + 1);
                charIndex++;
                typeSpeed = 100;
            }

            if (!isDeleting && charIndex === currentPhrase.length) {
                isDeleting = true;
                typeSpeed = 1500;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                typeSpeed = 500;
            }

            setTimeout(type, typeSpeed);
        }

        document.addEventListener("DOMContentLoaded", type);
    </script>
</body>
</html>