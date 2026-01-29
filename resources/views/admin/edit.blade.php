<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Produk</title>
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
            <span class="font-bold text-dark-charcoal">Edit Product</span>
        </div>

        <div class="bg-white shadow-xl rounded-none overflow-hidden">
            <div class="bg-dark-charcoal p-6 text-white flex justify-between items-center">
                <h1 class="font-serif text-2xl italic">Edit Details</h1>
                <p class="text-xs text-gray-400 uppercase tracking-widest">Editor Mode</p>
            </div>
            
            <form action="/admin/update/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT') <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Product Image</label>
                        
                        <div class="relative w-full aspect-square bg-gray-100 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:border-gold-accent transition-colors group overflow-hidden cursor-pointer">
                            <input type="file" name="image_file" id="imageInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*" onchange="previewImage(event)">
                            
                            <img id="preview" src="{{ $product->image_url }}" class="absolute inset-0 w-full h-full object-cover" />
                            
                            <div class="absolute inset-0 bg-black/50 hidden group-hover:flex items-center justify-center text-white text-xs font-bold z-20 pointer-events-none">
                                GANTI GAMBAR
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                    </div>

                    <div class="md:col-span-2 space-y-5">
                        
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Produk</label>
                                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors font-serif text-lg" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Tagline Badge</label>
                                <input type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi Review</label>
                            <textarea name="description" rows="4" class="w-full p-3 bg-gray-50 border-2 border-gray-100 focus:border-gold-accent outline-none transition-colors text-sm leading-relaxed" required>{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-5">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Harga (IDR)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-3 text-gray-400">Rp</span>
                                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full pl-10 p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none transition-colors" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Rating</label>
                                <select name="rating" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none">
                                    <option value="5" {{ $product->rating == 5 ? 'selected' : '' }}>5 ★★★★★</option>
                                    <option value="4" {{ $product->rating == 4 ? 'selected' : '' }}>4 ★★★★</option>
                                    <option value="3" {{ $product->rating == 3 ? 'selected' : '' }}>3 ★★★</option>
                                    <option value="2" {{ $product->rating == 2 ? 'selected' : '' }}>2 ★★</option>
                                    <option value="1" {{ $product->rating == 1 ? 'selected' : '' }}>1 ★</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Affiliate Link</label>
                            <input type="text" name="affiliate_link" value="{{ old('affiliate_link', $product->affiliate_link) }}" class="w-full p-3 bg-gray-50 border-b-2 border-gray-200 focus:border-gold-accent outline-none text-blue-600" required>
                        </div>

                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end gap-4">
                    <a href="/admin/dashboard" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-dark-charcoal transition-colors">CANCEL</a>
                    <button type="submit" class="bg-dark-charcoal text-white px-8 py-3 text-sm font-bold tracking-widest uppercase hover:bg-gold-accent hover:text-black transition-colors shadow-lg">
                        Update Product
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>