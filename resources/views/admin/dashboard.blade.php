<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <script src="https://cdn.tailwindcss.com"></script>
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
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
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
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 bg-gray-800/50 border-r-2 border-gold-accent text-white rounded-l font-medium transition-all">
                    <svg class="w-5 h-5 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="/admin/inbox" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded transition-all group">
                    <svg class="w-5 h-5 group-hover:text-gold-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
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
                    <span class="font-serif font-bold text-lg text-dark-charcoal">Dashboard</span>
                </div>
                <div class="w-8 h-8 bg-gold-accent rounded-full flex items-center justify-center text-white font-serif font-bold text-xs">A</div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 md:p-8 lg:p-12">
                
                <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-8 gap-4">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-8 gap-4">
                        <div>
                            <h1 class="font-serif text-3xl md:text-4xl text-gray-900 mb-2">Product List</h1>
                            <p class="text-sm text-gray-500 font-light">Kelola kurasi produk dan inventaris Anda di sini.</p>
                        </div>
                        
                        <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                            <form action="/admin/dashboard" method="GET" class="relative group w-full md:w-64">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                    placeholder="Cari nama, tagline..." 
                                    class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 focus:border-gold-accent outline-none text-sm transition-all shadow-sm rounded-none">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3.5 group-focus-within:text-gold-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </form>

                            <a href="/admin/create" class="bg-dark-charcoal text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-gold-accent hover:text-dark-charcoal transition-all shadow-lg flex items-center justify-center gap-2 whitespace-nowrap">
                                <span>+ Add New Product</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-white p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border-l-4 border-gold-accent rounded-r-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Produk</p>
                                <p class="font-serif text-3xl md:text-4xl text-dark-charcoal">{{ $products->count() }}</p>
                            </div>
                            <div class="p-2 bg-yellow-50 rounded text-gold-accent">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border-l-4 border-gray-200 hover:border-gold-accent rounded-r-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Rating Terbaik</p>
                                <p class="font-serif text-3xl md:text-4xl text-dark-charcoal">{{ $products->max('rating') ?? 0 }} <span class="text-lg text-gold-accent">★</span></p>
                            </div>
                            <div class="p-2 bg-gray-50 rounded text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border-l-4 border-gray-200 hover:border-gold-accent rounded-r-lg">
                        <div class="flex justify-between items-start">
                            <div class="overflow-hidden">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Terbaru Ditambahkan</p>
                                <p class="font-serif text-xl md:text-2xl text-dark-charcoal truncate">{{ $products->first()->name ?? '-' }}</p>
                            </div>
                            <div class="p-2 bg-gray-50 rounded text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                <div class="animate-fade-in-down bg-green-50 text-green-800 px-6 py-4 mb-6 rounded-r border-l-4 border-green-500 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 font-bold">&times;</button>
                </div>
                @endif

                <div class="bg-white shadow-lg rounded-lg border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto"> <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Produk Info</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Rating</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider hidden md:table-cell">Tagline</th>
                                    <th class="px-6 py-4 text-right text-[10px] font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-12 w-12 flex-shrink-0 relative overflow-hidden rounded border border-gray-200">
                                                <img class="h-full w-full object-cover transform group-hover:scale-110 transition-transform duration-500" src="{{ $product->image_url }}" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900 group-hover:text-gold-accent transition-colors">{{ $product->name }}</div>
                                                <div class="text-[10px] text-gray-500 bg-gray-100 px-2 py-0.5 rounded inline-block mt-1">ID: #{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-serif">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <span class="text-gold-accent">★</span>
                                            <span class="text-sm font-medium text-gray-700">{{ $product->rating }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 italic hidden md:table-cell">
                                        {{ Str::limit($product->tagline, 25) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/admin/edit/{{ $product->id }}" class="text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors p-2 rounded-full" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </a>

                                            <form action="/admin/delete/{{ $product->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors p-2 rounded-full" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414a1 1 0 00-.707-.293H4"></path></svg>
                                            <p class="font-serif text-lg">Inventaris Kosong</p>
                                            <p class="text-sm">Silakan tambahkan produk baru.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-6">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-center text-[10px] text-gray-400 uppercase tracking-widest">
                    &copy; 2024 Stepani T. Admin Panel.
                </div>

            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            
            // Toggle Translate Class
            if (sidebar.classList.contains('-translate-x-full')) {
                // Buka Menu
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => { overlay.classList.remove('opacity-0'); }, 10); // Fade in effect
            } else {
                // Tutup Menu
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => { overlay.classList.add('hidden'); }, 300); // Wait for fade out
            }
        }
    </script>
</body>
</html>