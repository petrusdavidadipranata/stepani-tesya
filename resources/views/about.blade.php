<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Me - Stepani Tesya</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Dancing+Script:wght@500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'gold-accent': '#D4AF37', 'dark-charcoal': '#1a1a1a' },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        script: ['Dancing Script', 'cursive'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-gray-800 antialiased selection:bg-gold-accent selection:text-white">

    <nav class="fixed top-0 w-full p-6 flex justify-between items-center z-50 mix-blend-difference text-white">
        <a href="/" class="text-xs font-bold tracking-[0.2em] uppercase hover:text-gold-accent transition-colors flex items-center gap-2">
            <span>←</span> Back to Collection
        </a>
    </nav>

    <main class="min-h-screen flex flex-col lg:flex-row">
        
        <div class="lg:w-1/2 h-[50vh] lg:h-screen relative bg-gray-100 overflow-hidden group">
            <img src="https://images.unsplash.com/photo-1485230405346-71acb9518d9c?q=80&w=2094&auto=format&fit=crop" 
                 alt="Stepani Portrait" 
                 class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-1000 ease-in-out scale-105 group-hover:scale-100">
            
            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors duration-700"></div>
        </div>

        <div class="lg:w-1/2 flex items-center justify-center p-8 lg:p-20 bg-white relative">
            
            <span class="absolute top-10 right-10 font-serif text-9xl text-gray-50 opacity-50 pointer-events-none select-none">Me.</span>

            <div class="max-w-md space-y-8 animate-fade-in-up">
                
                <div class="space-y-2">
                    <p class="text-gold-accent font-bold tracking-widest text-xs uppercase">The Creator</p>
                    <h1 class="font-serif text-5xl text-dark-charcoal leading-tight">
                        Hello, I'm <br> <span class="italic">Stepani Tesya.</span>
                    </h1>
                </div>

                <div class="prose prose-gray text-gray-500 font-light leading-relaxed text-sm lg:text-base text-justify">
                    <p>
                        Saya percaya bahwa barang yang kita miliki menceritakan siapa kita. Di tengah ribuan pilihan produk di internet, menemukan yang benar-benar berkualitas seringkali melelahkan.
                    </p>
                    <p>
                        Itulah mengapa website ini lahir. Saya bukan sekadar mengumpulkan link produk; saya adalah filter pribadi Anda. Setiap item di sini telah melalui proses seleksi ketat berdasarkan <strong>estetika, fungsi, dan nilai jangka panjang.</strong>
                    </p>
                    <p>
                        Background saya di bidang desain dan passion saya terhadap detail membuat saya sangat kritis dalam memilih. Jika sebuah produk ada di halaman ini, itu berarti produk tersebut layak mendapatkan tempat di hidup Anda.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-gray-100">
                    <div>
                        <h4 class="font-serif text-lg mb-1">Aesthetics</h4>
                        <p class="text-xs text-gray-400">Beauty in simplicity.</p>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-1">Utility</h4>
                        <p class="text-xs text-gray-400">Form follows function.</p>
                    </div>
                </div>

                <div class="pt-8">
                    <p class="font-script text-3xl text-dark-charcoal transform -rotate-2">Stepani T.</p>
                </div>

                <div class="pt-4">
                    <a href="mailto:stepanitesyayudhia.com" class="inline-block px-8 py-3 bg-dark-charcoal text-white text-xs font-bold tracking-widest uppercase hover:bg-gold-accent hover:text-black transition-all duration-300 shadow-lg">
                        Get in Touch
                    </a>
                </div>

            </div>
        </div>

    </main>

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
        }
    </style>
</body>
</html>