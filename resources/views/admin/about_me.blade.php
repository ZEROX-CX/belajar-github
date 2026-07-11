<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About me - Akhmad Noor Wahyuni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Oxanium:wght=200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        .font-audiowide { font-family: 'Audiowide', sans-serif; }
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
                <a href="/homeAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Home</a>
                <a href="#" class="px-3 py-1 rounded bg-hitam transition">About me</a>
                <a href="skillAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Skills</a>
                <a href="projectAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Project</a>
                <a href="certificateAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Certificate</a>
                <a href="contactAdmin" class="px-3 py-1 rounded hover:bg-hitam transition">Contact</a>
                <a href="/logout" class="px-3 py-1 rounded hover:bg-hitam transition">Log Out</a>
            </div>
        </div>

        <div id="mobile-menu" class="bg-merah mt-4 rounded-lg lg:hidden flex flex-col">
            <a href="/homeAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Home</a>
            <a href="#" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">About me</a>
            <a href="skillAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Skills</a>
            <a href="projectAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Project</a>
            <a href="certificateAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Certificate</a>
            <a href="contactAdmin" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Contact</a>
            <a href="/logout" class="transition p-4 text-white border-b border-red-400 hover:bg-hitam">Log Out</a>
        </div>
    </nav>

    {{-- Bagian Perkenalan --}}
    <main class="flex flex-col items-center p-4 mb-[80px]">
        <div class="bg-white border border-gray-100 shadow-xl w-full max-w-[1200px] flex flex-col md:flex-row rounded-2xl overflow-hidden p-6 gap-6 items-center">
            <div class="w-full md:w-1/2">
                <img src="{{ asset('image/fotomuka.jpg') }}" class="w-full h-[250px] md:h-[300px] rounded-xl object-cover shadow-sm transition duration-300 hover:scale-[1.01]" alt="Project Photo">
            </div>

            <div class="w-full md:w-1/2 flex flex-col justify-between h-full py-2">
                <div>
                    <h1 class="text-[32px] font-bold text-merah uppercase tracking-widest font-audiowide">Perkenalkan</h1>
                    <p class="text-gray-600 text-[16px]">Nama saya Akhmad Noor Wahyuni bisa dipanggil Wahyu umur saya 16 tahun seorang backend developer, 
                        saya lahir di Indonesia kota Banjarmasin, saat ini saya masih sekolah di SMKN2 BJM di jurusan PPLG kelas 11, Sekolah di SMKN2 membuat 
                        saya tahu banyak hal tentang programming </p>
            </div>
        </div>
    </main>

    {{-- Bagian Pendidikan & Entrepreneurshi --}}
    <div class="w-full max-w-[1200px] mx-auto px-4 mb-[80px] flex flex-col lg:flex-row gap-8 items-start">
        
        <div class="w-full lg:w-1/2 bg-white border border-gray-100 shadow-xl rounded-2xl p-6">
            <div class="text-merah mb-6">
                <h1 class="text-xl font-bold uppercase tracking-wider font-audiowide">Pendidikan</h1>
            </div>

            <div class="relative border-l-2 border-gray-300 ml-3 space-y-6">
                <div class="relative pl-6">
                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 bg-merah rounded-full ring-4 ring-white"></div>
                    <h2 class="font-semibold text-hitam text-lg">SDN Antasan Besar 1</h2>
                </div>

                <div class="relative pl-6">
                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 bg-merah rounded-full ring-4 ring-white"></div>
                    <h2 class="font-semibold text-hitam text-lg">SMP Kartika V-3</h2>
                </div>

                <div class="relative pl-6">
                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 bg-merah rounded-full ring-4 ring-white"></div>
                    <div class="flex flex-col sm:flex-row sm:justify-between text-hitam">
                        <div>
                            <h2 class="font-bold text-lg text-merah">SMKN 2 BJM</h2>
                            <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium bg-merah text-white rounded-full">Sekarang</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 bg-white border border-gray-100 shadow-xl rounded-2xl p-6 h-full min-h-[236px]">
            <div class="text-merah mb-6">
                <h1 class="text-xl font-bold uppercase tracking-wider font-audiowide">Entrepreneurship</h1>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100 hover:border-red-200 transition duration-300">
                    <div class="bg-merah/10 text-merah p-3 rounded-lg flex items-center justify-center text-xl">
                        <i class="bi bi-controller"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-hitam text-lg">Freelance Script Game</h2>
                        <p class="text-gray-600 text-sm mt-1">Berpengalaman dalam mengembangkan, melakukan debugging, dan mengoptimalkan script untuk berbagai kebutuhan mekanik game digital.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <main class="flex flex-col items-center p-4 mb-[80px]">
        <div class="bg-white border border-gray-100 shadow-xl w-full max-w-[1200px] flex flex-col md:flex-row rounded-2xl overflow-hidden p-6 gap-6 items-center">
            <div class="w-full md:w-1/2 flex flex-col justify-between h-full py-2">
                <div>
                    <h1 class="text-[32px] font-bold text-merah uppercase tracking-widest font-audiowide">Programming</h1>
                    <p class="text-gray-600 text-[16px]">apa yang membuat saya masuk ke jurusan pplg?, itu karena sejak SMP kelas 9 mimpi 
                        saya adalah untuk menjadi game developer, karena itu saya memilih jurusan PPLG. Awalnya memmang susah dan sulit dimengerti, 
                        namun saya terus belajar sampai akhirnya bisa. Ada beberapa momen dimana saya merasa tertinggal dengan teman-teman saya, tapi 
                        itu tidak membuat saya menyerah namun menjadi motivasi agar saya bisa bersanding dengan mereka.</p>
                </div>
            </div>

            <div class="w-full md:w-1/2">
                <img class="w-full h-[250px] md:h-[300px] rounded-xl object-cover shadow-sm transition duration-300 hover:scale-[1.01]" src="{{ asset('image/coding.jfif') }}" alt="">
            </div>
        </div>
    </main>

    {{-- bagian game --}}
    <main class="flex flex-col items-center p-4 mb-[80px]">
        <div class="relative w-full max-w-[1200px] h-[600px] rounded-2xl overflow-hidden">
            <img class="w-full h-full object-cover" id="gif" src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExY2wweGNkaGM5MXN4aDk4dGc0M2wxempvMWdtbWk3b2xjZ21wNXJ6ZSZlcD12MV9naWZzX3NlYXJjaCZjdD1n/r0IS9QlvElCNsMyfIE/giphy.gif" alt="">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-center px-12">
                <h1 class="text-4xl font-bold mb-4 text-merah">GAME</h1>
                <p class="text-lg leading-relaxed max-w-3xl text-putih">Gaming. Hobi favorit saya, sejak masih sd saya sdh bermain game mau itu game tradisional seperti petak umpet, gunting batu kertas ataupun game digital. Salah satu alasan saya masuk jurusan PPLG adalah karena gaming, saya berharap suatu hari nanti saya bisa menjadi gave developer dan membuat game sendiri.
                </p>
            </div>
        </div>
    </main>

    {{-- gallery plk --}}
    <main class="flex flex-col items-center p-4 bg-gray-50 min-h-screen">
        <h1 class="text-[32px] font-bold mb-6">Gallery PLK</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-[1200px]">
            @foreach ($fotos as $foto)
            <div class="relative group overflow-hidden rounded-2xl shadow-md h-[300px]">
                <img title="{{ $foto->foto }}" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                    src="{{ file_exists(public_path('storage/fotos/' . $foto->foto)) ? url('storage/fotos/' . rawurlencode($foto->foto)) : asset('image/fotbarmalam.jpg') }}" 
                    alt="Foto {{ $loop->iteration }}">

                <div class="absolute inset-0 bg-black/40 flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <button type="button" onclick="openModal('edit', '{{ $foto->id }}')" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-1 transition-colors shadow-lg">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    
                    <button type="button" onclick="openModal('delete', '{{ $foto->id }}')" 
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-1 transition-colors shadow-lg">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
            @endforeach

            <div class="border-2 border-dashed border-gray-300 bg-gray-50 rounded-2xl flex items-center justify-center hover:border-red-500 hover:bg-red-50/30 transition duration-300 min-h-[300px]">
                <button onclick="openModal('add')" class="text-[18px] text-gray-600 hover:text-red-600 font-medium flex flex-col items-center gap-2">
                    <i class="bi bi-plus-circle text-3xl text-red-500"></i>
                    <span>Tambah Foto</span>
                </button>
            </div>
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

    <div id="modal-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden transform transition-all">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modal-title" class="text-xl font-bold text-hitam font-audiowide uppercase">Judul Modal</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-merah transition">
                        <i class="bi bi-x-lg text-2xl"></i>
                    </button>
                </div>

                <form id="modal-form" method="POST" enctype="multipart/form-data">
                    @csrf
        
                    <div id="method-container"></div>
                    
                    <div id="form-fields" class="space-y-4">

                    </div>
                    
                    <div id="delete-confirm-text" class="hidden text-gray-600 mb-6">
                        Tindakan ini tidak dapat dibatalkan. Foto akan dihapus permanen dari server.
                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" id="modal-submit-btn" class="flex-1 px-4 py-2.5 text-white rounded-lg hover:bg-opacity-90 transition font-medium">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleNavbar() {
            const menu = document.getElementById("mobile-menu");
            menu.classList.toggle("active");
        }

        const gif = document.getElementById('gif');
        const gifLink = [
            'https://media.giphy.com/media/v1.Y2lkPWVjZjA1ZTQ3dmtwcjRveGlyMXAycXp3ZTJkZDNmbzR0d2t2bm42d2tpbWJ4eWNhbyZlcD12MV9naWZzX3NlYXJjaCZjdD1n/r8GMmlV8qGrfZ3txfX/giphy.gif',
            'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExY2wweGNkaGM5MXN4aDk4dGc0M2wxempvMWdtbWk3b2xjZ21wNXJ6ZSZlcD12MV9naWZzX3NlYXJjaCZjdD1n/r0IS9QlvElCNsMyfIE/giphy.gif',
            'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExa3JyZWFkNjEydWRtdmVobm9qdWY5a2JmMDBvMmo2MnlmeTg0YnAwOSZlcD12MV9naWZzX3NlYXJjaCZjdD1n/B8GeyUQIIySma1808i/giphy.gif',
            'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExM2NwaW1wOHl2NGRnZjhscW5scDU3Ynd4NzJpeDh0ZGlnMG1ucHozeCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/mYtAVlMlWsuT24bCy4/giphy.gif'
        ];
        let currentIndex = 0;

        function changeGif() {
            currentIndex = (currentIndex + 1) % gifLink.length;
            gif.src = gifLink[currentIndex];
        }

        setInterval(changeGif, 3000);

        const modal = document.getElementById('modal-overlay');
        const modalTitle = document.getElementById('modal-title');
        const formFields = document.getElementById('form-fields');
        const deleteText = document.getElementById('delete-confirm-text');
        const submitBtn = document.getElementById('modal-submit-btn');
        const modalForm = document.getElementById('modal-form');
        const methodContainer = document.getElementById('method-container');

        function openModal(type, id = null) {
            modal.classList.remove('hidden');
            
            formFields.innerHTML = '';
            methodContainer.innerHTML = '';
            deleteText.classList.add('hidden');
            
            
            submitBtn.className = "flex-1 px-4 py-2.5 text-white rounded-lg hover:bg-opacity-90 transition font-medium";

            if (type === 'add') {
                modalTitle.innerText = 'Tambah Foto';
                submitBtn.innerText = 'Simpan Foto';
                submitBtn.classList.add('bg-merah'); 
                
                modalForm.action = "{{ route('foto.store') }}";
                
                formFields.innerHTML = `
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Foto</label>
                        <input type="file" id="file" name="file" accept="image/*" required 
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-merah hover:file:bg-red-100 border rounded-lg p-2">
                    </div>
                `;
            } 
            else if (type === 'edit') {
                modalTitle.innerText = 'Edit Foto';
                submitBtn.innerText = 'Simpan Perubahan';
                submitBtn.classList.add('bg-blue-600');
                
                modalForm.action = `/about_meAdmin/${id}`;
                methodContainer.innerHTML = `@method('PUT')`;
                
                formFields.innerHTML = `
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto Baru</label>
                        <input type="file" id="file" name="file" accept="image/*" required 
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border rounded-lg p-2">
                    </div>
                `;
            } 
            else if (type === 'delete') {
                modalTitle.innerText = 'Konfirmasi Hapus';
                deleteText.classList.remove('hidden');
                submitBtn.innerText = 'Ya, Hapus';
                submitBtn.classList.add('bg-merah');
                

                modalForm.action = `/about_meAdmin/${id}`;
                methodContainer.innerHTML = `@method('DELETE')`;
            }
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>