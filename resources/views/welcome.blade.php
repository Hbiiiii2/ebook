<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoveReader - Ruang Baca Spesial Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- PDF.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@300;400;500;600;700&family=Merriweather:ital,wght@0,400;1,400&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.5s ease;
        }

        .font-romantis {
            font-family: 'Dancing Script', cursive;
        }

        .glass-morphism {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 182, 193, 0.3);
        }

        .dark .glass-morphism {
            background: rgba(15, 23, 42, 0.85);
            border-bottom: 1px solid rgba(244, 114, 182, 0.2);
        }

        /* Animasi Kelopak Bunga/Hati berguguran */
        .petal {
            position: fixed;
            top: -10%;
            z-index: 9999;
            user-select: none;
            pointer-events: none;
            animation-name: fall;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
        }

        @keyframes fall {
            0% { top: -10%; transform: translateX(0) rotate(0deg); }
            100% { top: 110%; transform: translateX(100px) rotate(360deg); }
        }

        #pdf-render {
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }

        .dark #pdf-render {
            filter: sepia(0.2) contrast(1.1);
        }

        .book-glow:hover {
            box-shadow: 0 0 20px rgba(244, 114, 182, 0.4);
        }

        /* Custom Scrollbar Romantis */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: #fbcfe8;
            border-radius: 10px;
        }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
    </style>
</head>
<body class="bg-[#fff5f7] text-slate-800 dark:bg-[#0f172a] dark:text-pink-50 min-h-screen overflow-x-hidden">

    <!-- Animasi Background -->
    <div id="petal-container"></div>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-morphism px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-gradient-to-br from-pink-400 to-rose-500 p-2 rounded-xl shadow-lg shadow-pink-200 dark:shadow-none">
                <i data-lucide="heart" class="text-white fill-current w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-pink-600 to-rose-500">LoveReader</h1>
                <p class="text-[10px] uppercase tracking-[0.2em] font-semibold text-pink-400 opacity-80">Ruang Baca Kita</p>
            </div>
        </div>
        
        <div class="flex items-center gap-6">
            <button onclick="toggleDarkMode()" class="p-2 hover:bg-pink-100 dark:hover:bg-slate-800 rounded-full transition-all">
                <i data-lucide="moon" id="theme-icon" class="w-5 h-5"></i>
            </button>
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium hidden sm:inline text-pink-600 dark:text-pink-400 font-romantis text-xl">Hai, Cantik</span>
                <div class="h-10 w-10 rounded-full border-2 border-pink-300 p-0.5 shadow-md">
                    <img src="https://ui-avatars.com/api/?name=Your+Girlfriend&background=fda4af&color=fff" class="rounded-full w-full h-full object-cover" alt="Profile">
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-32 pb-20 px-6 max-w-6xl mx-auto relative">
        
        <!-- View: Library -->
        <section id="library-view" class="space-y-12">
            <header class="text-center space-y-4">
                <h2 class="text-4xl md:text-5xl font-bold text-slate-800 dark:text-white">Selamat Datang di <span class="font-romantis text-pink-500 italic">Dunia Imajinasi</span> Kita</h2>
                <p class="text-slate-500 dark:text-slate-400 max-w-md mx-auto italic">"Di antara setiap baris kalimat, ada doa dan cinta yang terselip untukmu."</p>
                <div class="flex justify-center gap-2 py-4">
                    <span class="h-1 w-8 bg-pink-300 rounded-full"></span>
                    <span class="h-1 w-2 bg-pink-300 rounded-full"></span>
                </div>
            </header>

            <!-- Book Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">
                <!-- Example Book -->
                <div class="group cursor-pointer" onclick="loadPDF('https://raw.githubusercontent.com/mozilla/pdf.js/ba2edeae/web/compressed.tracemonkey-pldi-09.pdf', 'Kisah Cinta Abadi', 'Penulis Hatimu')">
                    <div class="relative aspect-[3/4] rounded-2xl overflow-hidden mb-4 shadow-xl shadow-pink-100 dark:shadow-none transform transition-all duration-500 group-hover:scale-105 group-hover:-rotate-2 border-4 border-white dark:border-slate-800">
                        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=600" alt="Cover" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-pink-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-white text-xs font-bold flex items-center gap-1"><i data-lucide="book-open" class="w-3 h-3"></i> Baca Sekarang</span>
                        </div>
                    </div>
                    <h3 class="font-bold text-center group-hover:text-pink-600 transition-colors">Kisah Cinta Abadi</h3>
                    <p class="text-xs text-center text-slate-400 italic">Dibuat khusus untukmu</p>
                </div>

                <!-- Add More Book Card placeholders... -->
            </div>

            <!-- Love Quote Box -->
            <div class="mt-20 p-8 rounded-3xl bg-gradient-to-r from-pink-100 to-rose-100 dark:from-slate-900 dark:to-slate-800 border border-pink-200 dark:border-pink-900/30 text-center relative overflow-hidden">
                <i data-lucide="quote" class="absolute -left-4 -top-4 w-24 h-24 text-pink-200 dark:text-pink-900/20 rotate-12"></i>
                <p id="daily-quote" class="text-lg md:text-xl font-medium text-slate-700 dark:text-pink-200 italic relative z-10">
                    "Membaca buku bersamamu adalah bab favorit dalam hidupku."
                </p>
                <p class="mt-4 font-romantis text-pink-500 text-2xl">— Sayangmu</p>
            </div>
        </section>

        <!-- View: PDF Reader -->
        <section id="reader-view" class="hidden">
            <div class="flex flex-col items-center">
                <div class="w-full flex justify-between items-center mb-8">
                    <button onclick="closeBook()" class="group flex items-center gap-2 text-slate-500 hover:text-pink-500 transition-all">
                        <div class="p-2 group-hover:bg-pink-100 rounded-full">
                            <i data-lucide="arrow-left" class="w-5 h-5"></i>
                        </div>
                        <span class="font-medium">Kembali ke Rak</span>
                    </button>
                    <div class="text-center">
                        <h3 id="book-title-display" class="font-bold text-lg">Judul Buku</h3>
                        <p class="text-[10px] uppercase text-pink-400 font-bold tracking-widest">Reading Mode</p>
                    </div>
                    <div class="w-10"></div> <!-- Spacer -->
                </div>

                <!-- PDF Canvas Container -->
                <div class="relative bg-white dark:bg-slate-900 p-4 rounded-xl shadow-2xl overflow-auto max-w-full flex justify-center mb-32 border-8 border-pink-50 dark:border-slate-800">
                    <canvas id="pdf-render"></canvas>
                </div>

                <!-- Floating Romantic Controls -->
                <div class="fixed bottom-10 left-1/2 -translate-x-1/2 flex items-center gap-6 bg-white dark:bg-slate-900 px-8 py-4 rounded-3xl shadow-[0_10px_40px_rgba(244,114,182,0.3)] dark:shadow-none border border-pink-100 dark:border-pink-900/50 z-50">
                    <div class="flex items-center gap-4">
                        <button onclick="onPrevPage()" class="p-3 hover:bg-pink-50 dark:hover:bg-slate-800 rounded-2xl text-pink-500 transition-all">
                            <i data-lucide="chevron-left" class="w-6 h-6"></i>
                        </button>
                        <div class="flex flex-col items-center min-w-[80px]">
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Halaman</span>
                            <span class="text-sm font-bold"><span id="page-num">1</span> <span class="text-pink-300 mx-1">/</span> <span id="page-count">0</span></span>
                        </div>
                        <button onclick="onNextPage()" class="p-3 hover:bg-pink-50 dark:hover:bg-slate-800 rounded-2xl text-pink-500 transition-all">
                            <i data-lucide="chevron-right" class="w-6 h-6"></i>
                        </button>
                    </div>
                    
                    <div class="w-px h-8 bg-pink-100 dark:bg-slate-700"></div>

                    <div class="flex items-center gap-2">
                        <button onclick="zoomOut()" class="p-2 text-slate-400 hover:text-pink-500 transition-colors"><i data-lucide="zoom-out" class="w-5 h-5"></i></button>
                        <button onclick="zoomIn()" class="p-2 text-slate-400 hover:text-pink-500 transition-colors"><i data-lucide="zoom-in" class="w-5 h-5"></i></button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="text-center py-10 opacity-60">
        <p class="text-sm">Dibuat dengan <i data-lucide="heart" class="inline w-3 h-3 text-rose-500 fill-current"></i> khusus untukmu</p>
    </footer>

    <!-- Feedback Message Box -->
    <div id="feedback-toast" class="fixed bottom-6 right-6 translate-y-20 opacity-0 bg-gradient-to-r from-rose-500 to-pink-500 text-white px-6 py-4 rounded-2xl transition-all duration-500 shadow-xl flex items-center gap-3 z-[60]">
        <div class="bg-white/20 p-1.5 rounded-lg">
            <i data-lucide="sparkles" class="w-4 h-4"></i>
        </div>
        <span id="toast-message" class="font-medium">Pesan disini</span>
    </div>

    <script>
        // PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null,
            pageNum = 1,
            pageRendering = false,
            pageNumPending = null,
            scale = 1.2,
            canvas = document.getElementById('pdf-render'),
            ctx = canvas.getContext('2d');

        const quotes = [
            "Membaca buku bersamamu adalah bab favorit dalam hidupku.",
            "Setiap kata di sini mengingatkanku pada senyumanmu.",
            "Selamat tenggelam dalam cerita, cantik. Aku di sini menunggumu.",
            "Kamu adalah puisi terindah yang pernah kubaca.",
            "Istirahatlah sejenak jika matamu lelah, aku sayang kamu."
        ];

        // Kelopak Bunga Berjatuhan
        function createPetal() {
            const container = document.getElementById('petal-container');
            const petal = document.createElement('div');
            const isHeart = Math.random() > 0.5;
            
            petal.innerHTML = isHeart ? '❤️' : '🌸';
            petal.className = 'petal';
            petal.style.left = Math.random() * 100 + 'vw';
            petal.style.fontSize = (Math.random() * 10 + 10) + 'px';
            petal.style.opacity = Math.random() * 0.5 + 0.2;
            petal.style.animationDuration = (Math.random() * 3 + 4) + 's';
            
            container.appendChild(petal);
            setTimeout(() => petal.remove(), 6000);
        }

        setInterval(createPetal, 500);

        lucide.createIcons();

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            const icon = document.getElementById('theme-icon');
            icon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            lucide.createIcons();
            showToast(isDark ? "Mode Malam Nyaman ✨" : "Mode Terang Cerah ☀️");
        }

        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function(page) {
                const viewport = page.getViewport({scale: scale});
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                const renderTask = page.render(renderContext);

                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });
            document.getElementById('page-num').textContent = num;
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        function onPrevPage() {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        }

        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        }

        function zoomIn() {
            scale += 0.2;
            renderPage(pageNum);
        }

        function zoomOut() {
            if (scale <= 0.5) return;
            scale -= 0.2;
            renderPage(pageNum);
        }

        function loadPDF(url, title, author) {
            const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
            showToast(randomQuote);
            
            document.getElementById('library-view').classList.add('hidden');
            document.getElementById('reader-view').classList.remove('hidden');
            document.getElementById('book-title-display').innerText = title;

            pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
                pdfDoc = pdfDoc_;
                document.getElementById('page-count').textContent = pdfDoc.numPages;
                pageNum = 1;
                renderPage(pageNum);
            }).catch(err => {
                showToast("Maaf sayang, bukunya gagal dibuka.");
            });
        }

        function closeBook() {
            document.getElementById('reader-view').classList.add('hidden');
            document.getElementById('library-view').classList.remove('hidden');
            // Ganti quote di home
            document.getElementById('daily-quote').innerText = quotes[Math.floor(Math.random() * quotes.length)];
        }

        function showToast(message) {
            const toast = document.getElementById('feedback-toast');
            document.getElementById('toast-message').innerText = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 4000);
        }
    </script>
</body>
</html>