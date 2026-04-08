<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LoveReader - Premium Reading Experience')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- PDF.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap');

        :root {
            --bg-light: #fdfcfb;
            --text-main: #1a1a1a;
            --accent: #a38a7e;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            transition: all 0.4s ease;
        }

        .font-serif-premium {
            font-family: 'Cormorant Garamond', serif;
        }

        .nav-blur {
            background: rgba(253, 252, 251, 0.8);
            backdrop-filter: saturate(180%) blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dark .nav-blur {
            background: rgba(18, 18, 18, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .book-shadow {
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.15);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .book-shadow:hover {
            box-shadow: 0 20px 40px -15px rgba(163, 138, 126, 0.3);
            transform: translateY(-8px);
        }

        #pdf-render {
            max-width: 100%;
            height: auto;
            border-radius: 2px;
        }

        .fade-enter {
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dark {
            --bg-light: #121212;
            --text-main: #e5e5e5;
        }

        input:focus {
            outline: none;
            border-color: #a38a7e !important;
        }
    </style>
</head>
<body class="dark:bg-[#121212] dark:text-stone-200">
    <nav class="fixed top-0 w-full z-50 nav-blur px-8 py-5 flex justify-between items-center transition-all duration-300">
        <div class="flex items-center gap-4">
            <span class="text-xs uppercase tracking-[0.3em] font-medium opacity-60">Archive / 01</span>
            <div class="h-px w-8 bg-stone-300 dark:bg-stone-700"></div>
            <h1 class="text-xl font-serif-premium italic tracking-wide cursor-pointer" onclick="window.location.href='{{ route('books.index') }}'">LoveReader.</h1>
        </div>

        <div class="flex items-center gap-8">
            <a href="{{ route('books.create') }}" class="text-stone-500 hover:text-stone-900 dark:hover:text-white transition-colors flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span class="text-xs uppercase tracking-widest hidden md:inline">Tambah Buku</span>
            </a>
            <button onclick="toggleDarkMode()" class="text-stone-400 hover:text-stone-800 dark:hover:text-white transition-colors">
                <i data-lucide="sun-moon" class="w-5 h-5"></i>
            </button>
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] uppercase tracking-widest opacity-50">Keluar</p>
                    <p class="text-xs font-semibold">Senja</p>
                </div>
                <div class="h-9 w-9 rounded-full overflow-hidden grayscale hover:grayscale-0 transition-all duration-500">
                    <img src="https://ui-avatars.com/api/?name=Senja&background=a38a7e&color=fff" class="rounded-full w-full h-full object-cover" alt="Profile">
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-40 pb-20 px-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center py-10 opacity-60">
        <p class="text-sm">Dibuat dengan <i data-lucide="heart" class="inline w-3 h-3 text-rose-500 fill-current"></i> khusus untukmu</p>
    </footer>

    <!-- Feedback Toast -->
    <div id="feedback-toast" class="fixed bottom-8 right-8 translate-y-20 opacity-0 bg-stone-900 text-white dark:bg-white dark:text-stone-900 px-6 py-3 rounded-sm text-xs uppercase tracking-widest transition-all duration-500 z-[60] font-medium">
        Message Here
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
            ctx = canvas ? canvas.getContext('2d') : null;

        console.log('Canvas element:', canvas);
        console.log('Canvas context:', ctx);

        const quotes = [
            "Membaca buku bersamamu adalah bab favorit dalam hidupku.",
            "Setiap kata di sini mengingatkanku pada senyumanmu.",
            "Selamat tenggelam dalam cerita, cantik. Aku di sini menunggumu.",
            "Kamu adalah puisi terindah yang pernah kubaca.",
            "Istirahatlah sejenak jika matamu lelah, aku sayang kamu."
        ];

        lucide.createIcons();

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            showToast(isDark ? "Dark Mode" : "Light Mode");
        }

        function renderPage(num) {
            if (!pdfDoc || !ctx) return;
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
            const debug = document.getElementById('pdf-debug');
            if (debug) {
                debug.innerHTML = `<strong>PDF URL:</strong> ${url}<br><strong>Worker src:</strong> ${pdfjsLib.GlobalWorkerOptions.workerSrc}`;
            }

            console.log('Loading PDF from URL:', url);
            console.log('PDF.js version:', pdfjsLib.version);
            console.log('Worker src:', pdfjsLib.GlobalWorkerOptions.workerSrc);

            showToast("Loading " + title);

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.status);
                    }
                    return response.arrayBuffer();
                })
                .then(data => pdfjsLib.getDocument({ data, disableStream: true, disableRange: true }).promise)
                .then(function(pdfDoc_) {
                    console.log('PDF loaded successfully, pages:', pdfDoc_.numPages);
                    if (debug) {
                        debug.innerHTML += `<br><strong>Pages:</strong> ${pdfDoc_.numPages}`;
                    }
                    pdfDoc = pdfDoc_;
                    document.getElementById('page-count').textContent = pdfDoc.numPages;
                    pageNum = 1;
                    renderPage(pageNum);
                })
                .catch(err => {
                    console.error('Error loading PDF:', err);
                    console.error('Error details:', err.message, err.name);
                    if (debug) {
                        debug.innerHTML += `<br><strong>Error:</strong> ${err.message}`;
                    }
                    showToast("Failed to load PDF. Check console for details.");
                });
        }

        function closeBook() {
            document.getElementById('reader-view').classList.add('hidden');
            document.getElementById('library-view').classList.remove('hidden');
            // Ganti quote di home
            const quoteEl = document.getElementById('daily-quote');
            if (quoteEl) {
                quoteEl.innerText = quotes[Math.floor(Math.random() * quotes.length)];
            }
        }

        function showToast(message) {
            const toast = document.getElementById('feedback-toast');
            toast.textContent = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 4000);
        }

        // Show success message from Laravel
        @if(session('success'))
            showToast("{{ session('success') }}");
        @endif
    </script>
</body>
</html>