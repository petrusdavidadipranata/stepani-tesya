<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Curated Picks</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold-accent': '#D4AF37',
                        'dark-charcoal': '#1a1a1a',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        script: ['Dancing Script', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #d4af37; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #b5952f; }
        
        /* Hamburger Animation */
        .hamburger-line { transition: all 0.3s ease-in-out; }
        .nav-open .line-1 { transform: rotate(45deg) translate(5px, 5px); }
        .nav-open .line-2 { opacity: 0; }
        .nav-open .line-3 { transform: rotate(-45deg) translate(5px, -5px); }
    </style>
</head>
<body class="bg-[#F9F9F9] text-gray-800 font-sans antialiased pt-20">

    <nav class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md z-50 border-b border-gray-100 transition-all duration-300" id="mainNav">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            
            <div class="flex items-center gap-4">
                <div class="relative w-10 h-10 rounded-full overflow-hidden border border-gray-200 shadow-sm group">
                    <a href="/about">
                        <img src="https://media.canva.com/v2/image-resize/format:PNG/height:800/quality:100/uri:ifs%3A%2F%2FM%2Fb91855c0-13ae-46a7-bb38-fff21d0a8f70/watermark:F/width:533?csig=AAAAAAAAAAAAAAAAAAAAAJDizPXfAWZ4BzRle0GDY1s4bnS0YRZp7zCm_8ScNoL8&exp=1769706090&osig=AAAAAAAAAAAAAAAAAAAAAKspXdxgLvipg9Q_OJ_YnqJ2jqbkb87UHWKZkXsp5BBV&signer=media-rpc&x-canva-quality=screen" 
                             alt="Profile" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </a>
                </div>
                <span class="hidden sm:block font-script text-xl font-bold text-dark-charcoal">Stepani T.</span>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <a href="#" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-gold-accent transition-colors">Home</a>
                <a href="/about" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-gold-accent transition-colors">Me</a>
                <a href="/contact" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-gold-accent transition-colors">Contact</a>
                
                <div class="relative group">
                    <input type="text" 
                           id="navbarSearch" 
                           placeholder="Search..." 
                           class="pl-3 pr-8 py-1 bg-transparent border-b border-gray-300 focus:border-gold-accent outline-none text-sm font-serif w-32 focus:w-48 transition-all duration-300 placeholder-gray-400">
                    <svg class="w-4 h-4 text-gray-400 absolute right-0 top-2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <button id="menuBtn" class="md:hidden w-10 h-10 flex flex-col justify-center items-center gap-1.5 focus:outline-none z-50 relative">
                <span class="hamburger-line line-1 w-6 h-0.5 bg-dark-charcoal block"></span>
                <span class="hamburger-line line-2 w-4 h-0.5 bg-dark-charcoal block ml-auto"></span>
                <span class="hamburger-line line-3 w-6 h-0.5 bg-dark-charcoal block"></span>
            </button>
        </div>
    </nav>

    <div id="mobileMenu" class="fixed inset-0 bg-white z-40 flex flex-col items-center justify-center opacity-0 pointer-events-none transition-opacity duration-500">
        <div class="text-center space-y-8 animate-fade-in-up">
            <a href="#" class="block font-serif text-4xl text-dark-charcoal hover:text-gold-accent transition-colors mobile-link">Home</a>
            <a href="/about" class="block font-serif text-4xl text-dark-charcoal hover:text-gold-accent transition-colors mobile-link">About Me</a>
            <a href="/contact" class="block font-serif text-4xl text-dark-charcoal hover:text-gold-accent transition-colors mobile-link">Contact</a>
            
            <div class="pt-8 px-10">
                <input type="text" 
                       id="mobileSearch" 
                       placeholder="Cari produk..." 
                       class="w-full text-center text-xl border-b-2 border-gray-200 py-2 focus:border-gold-accent outline-none font-serif">
            </div>
        </div>
        
        <p class="absolute bottom-10 text-xs text-gray-400 uppercase tracking-widest">Designed by Stepani</p>
    </div>

    <header class="py-16 text-center px-4 bg-white border-b border-gray-100" id="me">
        <p class="text-sm uppercase tracking-[0.2em] text-gray-500 mb-4 animate-fade-in">Handpicked by Me</p>
        <h5 class="text-3xl text-dark-charcoal mb-4 font-script">
            Stepani Tesya Yudhi A
        </h5>
        <h1 class="font-serif text-5xl md:text-6xl text-dark-charcoal mb-6">
            The <span class="italic text-gold-accent">Curated</span> Collection
        </h1>
        <p class="max-w-xl mx-auto text-gray-600 font-light leading-relaxed mb-8">
            Kumpulan produk terbaik yang telah saya gunakan dan review secara pribadi. 
            Hanya kualitas terbaik yang masuk ke daftar ini.
        </p>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12 min-h-screen">
        
        <div id="productGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach($products as $product)
            <div class="product-item group relative bg-white flex flex-col hover:-translate-y-2 transition-transform duration-500 shadow-sm hover:shadow-2xl border border-gray-100"
                 data-search="{{ strtolower($product->name . ' ' . $product->description . ' ' . $product->tagline) }}">
                
                <div class="relative h-72 overflow-hidden bg-gray-100">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                    
                    @if($product->tagline)
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 text-[10px] uppercase tracking-widest font-bold text-gray-800 shadow-sm z-10">
                        {{ $product->tagline }}
                    </div>
                    @endif

                    <div class="absolute top-14 left-4 bg-dark-charcoal/90 backdrop-blur-sm px-3 py-1 text-[10px] uppercase tracking-widest font-bold text-white shadow-sm z-10 border-l-2 border-gold-accent">
                        ID: {{ $product->id }}
                    </div>
                </div>

                <div class="p-8 flex flex-col flex-grow text-center">
                    <h2 class="font-serif text-2xl mb-2 text-dark-charcoal group-hover:text-gold-accent transition-colors">{{ $product->name }}</h2>
                    
                    <div class="flex justify-center mb-4 text-xs gap-1">
                        @for($i=0; $i < $product->rating; $i++) <span class="text-gold-accent">★</span> @endfor
                        @for($i=$product->rating; $i < 5; $i++) <span class="text-gray-200">★</span> @endfor
                    </div>

                    <p class="text-gray-500 text-sm leading-relaxed mb-6 font-light line-clamp-3">
                        {{ $product->description }}
                    </p>

                    <div class="mt-auto pt-6 border-t border-gray-50 w-full">
                        <p class="font-serif text-xl mb-4 text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ $product->affiliate_link }}" target="_blank" class="inline-block w-full py-3 border border-dark-charcoal text-dark-charcoal hover:bg-dark-charcoal hover:text-white transition-all duration-300 uppercase text-xs tracking-widest font-bold">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <div id="noResults" class="hidden text-center py-20">
            <div class="inline-block p-4 rounded-full bg-gray-50 mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <p class="font-serif text-2xl text-gray-400 italic mb-2">"Produk tidak ditemukan."</p>
            <p class="text-sm text-gray-400">Silakan cari kata kunci lain.</p>
        </div>

    </main>

    <footer class="bg-dark-charcoal text-white py-16 text-center border-t border-gray-200" id="contact">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="font-script text-4xl mb-6">Stay Connected</h2>
            <div class="flex justify-center gap-6 mb-8">
                <div class="flex gap-4">
                        <a href="https://www.instagram.com/stefany_tesya?igsh=N3YxMHA0bzNrbjRv" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:bg-gold-accent hover:border-gold-accent hover:text-dark-charcoal transition-all duration-300 group">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></line>
                            </svg>
                        </a>

                        <a href="#" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:bg-gold-accent hover:border-gold-accent hover:text-dark-charcoal transition-all duration-300 group">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path>
                            </svg>
                        </a>

                        <a href="#" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:bg-gold-accent hover:border-gold-accent hover:text-dark-charcoal transition-all duration-300 group">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"></path>
                            </svg>
                        </a>
                    </div>
            </div>
            <p class="font-serif italic text-gray-500 mb-8 text-lg">"Quality over Quantity"</p>
            <p class="text-[10px] uppercase tracking-widest text-gray-600">&copy; {{ date('Y') }} Stepani Tesya. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. MOBILE MENU LOGIC
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileLinks = document.querySelectorAll('.mobile-link');
            let isMenuOpen = false;

            function toggleMenu() {
                isMenuOpen = !isMenuOpen;
                if (isMenuOpen) {
                    menuBtn.classList.add('nav-open');
                    mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                    document.body.style.overflow = 'hidden'; // Disable scroll
                } else {
                    menuBtn.classList.remove('nav-open');
                    mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                    document.body.style.overflow = 'auto'; // Enable scroll
                }
            }

            menuBtn.addEventListener('click', toggleMenu);

            // Tutup menu jika link diklik
            mobileLinks.forEach(link => {
                link.addEventListener('click', toggleMenu);
            });

            // 2. SEARCH LOGIC (Unified for Desktop & Mobile)
            const navbarSearch = document.getElementById('navbarSearch');
            const mobileSearch = document.getElementById('mobileSearch');
            const productItems = document.querySelectorAll('.product-item');
            const noResults = document.getElementById('noResults');

            function performSearch(term) {
                term = term.toLowerCase();
                let visibleCount = 0;

                productItems.forEach(item => {
                    const searchData = item.getAttribute('data-search');
                    if (searchData.includes(term)) {
                        item.style.display = 'flex';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (visibleCount === 0) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }

            // Sync inputs: kalau ketik di desktop, mobile juga keisi (opsional)
            navbarSearch.addEventListener('keyup', (e) => {
                performSearch(e.target.value);
                mobileSearch.value = e.target.value;
            });

            mobileSearch.addEventListener('keyup', (e) => {
                performSearch(e.target.value);
                navbarSearch.value = e.target.value; // Sync ke desktop
            });
        });
    </script>
</body>
</html>