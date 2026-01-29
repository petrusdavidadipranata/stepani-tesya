<!DOCTYPE html>
<html lang="id">
<head>
    <title>Inbox Pesan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold-accent': '#D4AF37',
                        'dark-charcoal': '#1a1a1a',
                        'off-white': '#f9fafb',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-off-white font-sans antialiased text-gray-800">

    <div class="flex h-screen overflow-hidden bg-gray-100">

        <div id="mobile-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden transition-opacity opacity-0"></div>

        <aside id="sidebar" class="fixed md:relative z-30 w-64 h-full bg-dark-charcoal text-white transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl md:shadow-none">
            
            <div class="p-8 text-center border-b border-gray-800 relative">
                <button onclick="toggleSidebar()" class="absolute top-4 right-4 text-gray-500 hover:text-white md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <h2 class="text-2xl mb-1 text-gold-accent" style="font-family: 'Dancing Script', cursive;">Stepani T.</h2>
                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400">Admin Panel</p>
            </div>

            <nav class="flex-1 py-6 px-4 space-y-2 overflow-y-auto no-scrollbar">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded transition-all group">
                    <svg class="w-5 h-5 group-hover:text-gold-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="/admin/inbox" class="flex items-center gap-3 px-4 py-3 bg-gray-800/50 border-r-2 border-gold-accent text-white rounded-l font-medium transition-all">
                    <svg class="w-5 h-5 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Inbox Pesan
                </a>
                <a href="/" target="_blank" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded transition-all group">
                    <svg class="w-5 h-5 group-hover:text-gold-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Lihat Website
                </a>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <form action="/admin/logout" method="POST">
                    @csrf
                    <button class="flex items-center gap-3 text-sm text-red-400 hover:text-red-300 hover:bg-red-900/20 w-full px-4 py-3 rounded transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
            
            <div class="md:hidden bg-white border-b border-gray-200 p-4 flex justify-between items-center z-10 sticky top-0 shadow-sm">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="text-gray-600 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    </button>
                    <span class="font-serif font-bold text-lg text-dark-charcoal">Inbox</span>
                </div>
                <div class="w-8 h-8 bg-gold-accent rounded-full flex items-center justify-center text-white font-serif font-bold text-xs">A</div>
            </div>

            <div class="flex-1 overflow-y-auto bg-gray-50/50">
                
                <div class="sticky top-0 bg-white/90 backdrop-blur-sm border-b border-gray-200 px-6 py-4 md:px-10 md:py-6 flex justify-between items-center z-10">
                    <div>
                        <h1 class="font-serif text-2xl md:text-3xl text-gray-800">Kotak Masuk</h1>
                        <p class="text-xs text-gray-500">Pesan terbaru dari pengunjung.</p>
                    </div>
                    <div class="bg-gray-100 text-dark-charcoal px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border border-gray-200">
                        Total: {{ $messages->count() }}
                    </div>
                </div>

                <div class="p-4 md:p-8 lg:p-10 max-w-5xl mx-auto">
                    
                    @if(session('success'))
                    <div class="animate-fade-in-down bg-green-50 text-green-800 px-6 py-4 mb-6 rounded border border-green-200 flex items-center justify-between shadow-sm">
                        <span class="text-sm font-medium">✓ {{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-600 font-bold">&times;</button>
                    </div>
                    @endif

                    <div class="space-y-4">
                        @forelse($messages as $message)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-all duration-300 group overflow-hidden">
                            <div class="p-6 md:p-8 flex flex-col md:flex-row gap-6">
                                
                                <div class="flex-shrink-0 flex items-start justify-between md:block">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-dark-charcoal text-gold-accent flex items-center justify-center font-serif font-bold text-xl shadow-inner">
                                            {{ strtoupper(substr($message->name, 0, 1)) }}
                                        </div>
                                        <div class="md:hidden">
                                            <h3 class="font-bold text-gray-900">{{ $message->name }}</h3>
                                            <p class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="md:hidden">
                                        <form action="/admin/inbox/{{ $message->id }}" method="POST" onsubmit="return confirm('Hapus pesan ini?');">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-300 hover:text-red-500 p-1">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="flex-1">
                                    <div class="hidden md:flex justify-between items-start mb-2">
                                        <div>
                                            <h3 class="font-bold text-gray-900 text-sm hover:text-gold-accent transition-colors cursor-pointer">{{ $message->name }}</h3>
                                            <p class="text-xs text-gray-400">{{ $message->email }}</p>
                                        </div>
                                        <span class="text-xs text-gray-400 font-mono bg-gray-50 px-2 py-1 rounded">{{ $message->created_at->format('d M Y, H:i') }}</span>
                                    </div>

                                    <h4 class="font-serif text-lg text-dark-charcoal mb-3">{{ $message->subject }}</h4>
                                    
                                    <div class="bg-gray-50/80 p-5 rounded-lg border border-gray-100 text-sm text-gray-600 leading-relaxed font-light">
                                        {{ $message->message }}
                                    </div>

                                    <div class="hidden md:flex mt-4 items-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-blue-600 hover:text-blue-800 px-4 py-2 bg-blue-50 hover:bg-blue-100 rounded transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                            Reply
                                        </a>
                                        
                                        <form action="/admin/inbox/{{ $message->id }}" method="POST" onsubmit="return confirm('Hapus pesan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-red-500 hover:text-red-700 px-4 py-2 bg-red-50 hover:bg-red-100 rounded transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>

                                    <div class="md:hidden mt-4 pt-4 border-t border-gray-100 flex justify-end">
                                        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-blue-600">
                                            Reply Email →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-20 bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414a1 1 0 00-.707-.293H4"></path></svg>
                            </div>
                            <h3 class="font-serif text-2xl text-gray-800 mb-2">Inbox Kosong</h3>
                            <p class="text-gray-500 text-sm max-w-xs mx-auto">Belum ada pesan masuk dari pengunjung website Anda.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="mt-8 text-center text-[10px] text-gray-400 uppercase tracking-widest">
                        &copy; 2024 Stepani T. Admin Panel.
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => { overlay.classList.remove('opacity-0'); }, 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => { overlay.classList.add('hidden'); }, 300);
            }
        }
    </script>
</body>
</html>