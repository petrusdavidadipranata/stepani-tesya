<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Stepani Tesya</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'gold-accent': '#D4AF37', 'dark-charcoal': '#1a1a1a' },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-gray-800 antialiased">

    <a href="/" class="fixed top-6 left-6 z-50 text-xs font-bold tracking-[0.2em] uppercase mix-blend-difference text-white hover:text-gold-accent transition-colors flex items-center gap-2">
        <span>←</span> Home
    </a>

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <div class="lg:w-5/12 bg-dark-charcoal text-white p-10 lg:p-20 flex flex-col justify-between relative overflow-hidden">
            
            <div class="absolute -right-10 -bottom-10 text-9xl text-white opacity-5 font-serif pointer-events-none">@</div>

            <div class="mt-10 lg:mt-0">
                <p class="text-gold-accent font-bold tracking-widest text-xs uppercase mb-4">Get in Touch</p>
                <h1 class="font-serif text-4xl lg:text-5xl leading-tight mb-6">
                    Let's start a <br> <span class="italic text-gray-400">conversation.</span>
                </h1>
                <p class="text-gray-400 font-light text-sm leading-relaxed max-w-sm">
                    Tertarik untuk kolaborasi produk, review jujur, atau sekadar ingin menyapa? Saya selalu terbuka untuk ide-ide baru yang selaras dengan nilai estetika dan kualitas.
                </p>
            </div>

            <div class="space-y-8 mt-12 lg:mt-0">
                <div>
                    <h3 class="font-serif text-lg mb-1">Email</h3>
                    <a href="mailto:stepanitesyayudhia.com" class="text-gray-400 hover:text-white transition-colors text-sm">stepanitesyayudhia.com</a>
                </div>

                <div>
                    <h3 class="font-serif text-lg mb-3">Socials</h3>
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
            </div>
        </div>

        <div class="lg:w-7/12 bg-white p-10 lg:p-20 flex items-center relative">
    
            @if(session('success'))
            <div class="absolute top-0 left-0 w-full bg-gold-accent text-white p-4 text-center text-sm font-bold tracking-widest uppercase animate-fade-in-up">
                ✓ {{ session('success') }}
            </div>
            @endif

            <div class="w-full max-w-lg mx-auto mt-8">
                
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-8">
                    @csrf <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative group">
                            <input type="text" name="name" id="name" required 
                                class="peer w-full py-3 bg-transparent border-b border-gray-300 focus:border-gold-accent outline-none transition-colors placeholder-transparent"
                                value="{{ old('name') }}">
                            <label for="name" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-gold-accent peer-focus:text-xs">
                                Nama Lengkap
                            </label>
                            @error('name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="relative group">
                            <input type="email" name="email" id="email" required 
                                class="peer w-full py-3 bg-transparent border-b border-gray-300 focus:border-gold-accent outline-none transition-colors placeholder-transparent"
                                value="{{ old('email') }}">
                            <label for="email" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-gold-accent peer-focus:text-xs">
                                Email Address
                            </label>
                            @error('email') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="relative group">
                        <input type="text" name="subject" id="subject" required 
                            class="peer w-full py-3 bg-transparent border-b border-gray-300 focus:border-gold-accent outline-none transition-colors placeholder-transparent"
                            value="{{ old('subject') }}">
                        <label for="subject" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-gold-accent peer-focus:text-xs">
                            Subject / Topik
                        </label>
                        @error('subject') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="relative group">
                        <textarea name="message" id="message" rows="4" required 
                                class="peer w-full py-3 bg-transparent border-b border-gray-300 focus:border-gold-accent outline-none transition-colors placeholder-transparent resize-none">{{ old('message') }}</textarea>
                        <label for="message" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-gold-accent peer-focus:text-xs">
                            Pesan Anda...
                        </label>
                        @error('message') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-6 flex items-center justify-between">
                        <p class="text-[10px] text-gray-400 italic max-w-xs">*Pesan akan disimpan di database kami.</p>
                        <button type="submit" class="bg-dark-charcoal text-white px-10 py-4 text-xs font-bold tracking-[0.2em] uppercase hover:bg-gold-accent hover:text-black transition-all duration-300 shadow-xl group">
                            Kirim Pesan <span class="ml-2 inline-block transition-transform group-hover:translate-x-1">→</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
    </script>
</body>
</html>