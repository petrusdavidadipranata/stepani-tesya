<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Sign In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold-accent': '#D4AF37',
                        'dark-charcoal': '#333333',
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
<body class="bg-gray-50 h-screen flex items-center justify-center font-sans">
    
    <div class="w-full max-w-md bg-white shadow-2xl overflow-hidden border-t-4 border-gold-accent">
        <div class="p-10">
            <div class="text-center mb-10">
                <p class="text-xs font-bold tracking-[0.2em] text-gray-400 uppercase mb-2">Private Access</p>
                <h2 class="font-serif text-3xl text-dark-charcoal font-bold">Welcome Back</h2>
            </div>

            <form action="/admin/login" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:bg-white focus:border-gold-accent focus:ring-1 focus:ring-gold-accent outline-none transition-colors" placeholder="admin@admin.com" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:bg-white focus:border-gold-accent focus:ring-1 focus:ring-gold-accent outline-none transition-colors" placeholder="••••••••" required>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-50 text-red-600 text-sm p-3 rounded-none border-l-4 border-red-500">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <button type="submit" class="w-full bg-dark-charcoal text-white py-4 font-bold tracking-widest text-xs uppercase hover:bg-black transition-all duration-300 shadow-lg hover:shadow-xl">
                        Sign In
                    </button>
                </div>
            </form>
        </div>
        <div class="bg-gray-50 py-4 text-center border-t border-gray-100">
            <a href="/" class="text-xs text-gray-400 hover:text-gold-accent transition-colors">← Kembali ke Website</a>
        </div>
    </div>

</body>
</html>