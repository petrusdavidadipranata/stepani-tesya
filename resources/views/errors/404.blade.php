<!DOCTYPE html>
<html lang="id">
<head>
    <title>Halaman Tidak Ditemukan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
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
</head>
<body class="bg-off-white font-sans text-gray-800 h-screen flex items-center justify-center p-6 overflow-hidden relative">

    <div class="absolute top-0 left-0 w-64 h-64 bg-gold-accent/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-dark-charcoal/5 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

    <div class="text-center relative z-10 max-w-lg mx-auto">
        
        <p class="font-serif text-dark-charcoal text-xl mb-2" style="font-family: 'Dancing Script', cursive;">Stepani T.</p>
        
        <h1 class="text-[150px] leading-none font-serif font-bold text-transparent bg-clip-text bg-gradient-to-b from-dark-charcoal to-gray-400 select-none">
            404
        </h1>
        
        <div class="w-16 h-1 bg-gold-accent mx-auto mb-8 mt-2"></div>

        <h2 class="text-2xl md:text-3xl text-dark-charcoal font-serif mb-4">Halaman Tidak Ditemukan</h2>
        <p class="text-gray-500 font-light mb-10 leading-relaxed px-4">
            Maaf, halaman yang Anda cari mungkin telah dihapus, <br class="hidden md:block">
            namanya diganti, atau sementara tidak tersedia.
        </p>

        <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
            <button onclick="history.back()" class="w-full md:w-auto px-8 py-3 border border-gray-300 text-gray-600 uppercase text-xs font-bold tracking-widest hover:border-dark-charcoal hover:text-dark-charcoal transition-all rounded">
                &larr; Kembali
            </button>

            <a href="/" class="w-full md:w-auto px-8 py-3 bg-dark-charcoal text-white uppercase text-xs font-bold tracking-widest hover:bg-gold-accent hover:text-dark-charcoal transition-all shadow-lg rounded">
                Ke Beranda
            </a>
        </div>

    </div>

    <div class="absolute bottom-6 w-full text-center">
        <p class="text-[10px] text-gray-400 uppercase tracking-widest">&copy; Stepani T. Official</p>
    </div>

</body>
</html>