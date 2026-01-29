<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Produk Baru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'gold-accent': '#D4AF37', 'dark-charcoal': '#1a1a1a' },
                    fontFamily: { sans: ['Inter', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 py-10 px-4">
    
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center gap-2 mb-6 text-sm">
            <a href="/admin/dashboard" class="text-gray-500 hover:text-dark-charcoal">Dashboard</a>
            <span class="text-gray-300">/</span>
            <span class="font-bold text-dark-charcoal">New Product</span>
        </div>

        <div class="bg-white shadow-xl rounded-none overflow-hidden">
            <div class="bg-dark-charcoal p-6 text-white flex justify-between items-center">
                <h1 class="font-serif text-2xl italic">Add to Collection</h1>
                <p class="text-xs text-gray-400 uppercase tracking-widest">Editor Mode</p>
            </div>
            
            <form action="/admin/store" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Product Image</label>
                        
                        <div class="relative w-full aspect-square bg-gray-100 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:border-gold-accent transition-colors group overflow-hidden cursor-pointer">
                            <input type="file" name="image_file" id="imageInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*" required onchange="previewImage(event)">
                            
                            <div id="placeholder" class="text-center p-4">
                                <svg class="w-8 h-8 mx-auto mb-2 group-hover:text-gold-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-xs font-medium">Click to Upload</p>
                            </div>

                            <img id="preview" class="absolute inset-0 w-full h-full object-cover hidden" />
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Rekomen: Format Square (1:1), Max 2MB.</p>
                    </div>

                    <div class="md:col-span-2 space-y-5">
                        
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Produk</label>
                                <input type="text" name="name" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors font-serif text-lg" placeholder="ex: Sony WH-1000XM5" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Tagline Badge</label>
                                <input type="text" name="tagline" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors" placeholder="ex: BEST ANC">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi Review</label>
                            <textarea name="description" rows="4" class="w-full p-3 bg-gray-50 border-2 border-gray-100 focus:border-gold-accent outline-none transition-colors text-sm leading-relaxed" placeholder="Tulis pendapat jujurmu tentang produk ini..." required></textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-5">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Harga (IDR)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-3 text-gray-400">Rp</span>
                                    <input type="number" name="price" class="w-full pl-10 p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Rating</label>
                                <select name="rating" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none">
                                    <option value="5">5 ★★★★★</option>
                                    <option value="4">4 ★★★★</option>
                                    <option value="3">3 ★★★</option>
                                    <option value="2">2 ★★</option>
                                    <option value="1">1 ★</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Affiliate Link</label>
                            <input type="text" name="affiliate_link" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none text-blue-600" value="#" required>
                        </div>

                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end gap-4">
                    <a href="/admin/dashboard" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-dark-charcoal transition-colors">CANCEL</a>
                    <button type="submit" class="bg-dark-charcoal text-white px-8 py-3 text-sm font-bold tracking-widest uppercase hover:bg-gold-accent hover:text-black transition-colors shadow-lg">
                        Publish Product
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>