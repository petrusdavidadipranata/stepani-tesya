<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus gambar

class AdminProductController extends Controller
{
    // ==========================
    // 1. OTENTIKASI (LOGIN/LOGOUT)
    // ==========================

    public function showLogin() {
        return view('admin.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }

    // ==========================
    // 2. DASHBOARD & LIST
    // ==========================

    // Method ini yang tadi Error (Missing)
    public function index(Request $request) {
        $query = Product::latest();

        // 1. Logika Pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('tagline', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 2. Pagination (Tampilkan 10 produk per halaman)
        // withQueryString() berguna agar saat klik halaman 2, kata kunci pencarian tidak hilang
        $products = $query->paginate(10)->withQueryString();

        return view('admin.dashboard', compact('products'));
    }

    // ==========================
    // 3. CREATE (TAMBAH)
    // ==========================

    public function create() {
        return view('admin.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'tagline' => 'nullable',
            'description' => 'required',
            'price' => 'required|numeric',
            'rating' => 'required|integer|min:1|max:5',
            'image_file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'affiliate_link' => 'required',
        ]);

        // Upload Gambar Baru
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        unset($validated['image_file']); // Hapus key sementara

        Product::create($validated);

        return redirect('/admin/dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    // ==========================
    // 4. EDIT & UPDATE
    // ==========================

    public function edit($id) {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, $id) {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'tagline' => 'nullable',
            'description' => 'required',
            'price' => 'required|numeric',
            'rating' => 'required|integer|min:1|max:5',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'affiliate_link' => 'required',
        ]);

        // Cek jika ada gambar baru yang diupload
        if ($request->hasFile('image_file')) {
            
            // Hapus gambar lama jika ada
            $oldPath = str_replace('/storage/', '', $product->image_url);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan gambar baru
            $path = $request->file('image_file')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        unset($validated['image_file']);

        $product->update($validated);

        return redirect('/admin/dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    // ==========================
    // 5. DELETE (HAPUS)
    // ==========================

    public function destroy($id) {
        $product = Product::findOrFail($id);

        // Opsional: Hapus file gambarnya juga biar bersih
        $imagePath = str_replace('/storage/', '', $product->image_url);
        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        $product->delete();
        
        return redirect('/admin/dashboard')->with('success', 'Produk dihapus.');
    }
    // ==========================
    // 6. INBOX (PESAN MASUK) -- TAMBAHKAN INI DI BAWAH
    // ==========================

    public function inbox() {
        // Ambil pesan urut dari yang terbaru
        $messages = Message::latest()->get();
        return view('admin.inbox', compact('messages'));
    }

    public function deleteMessage($id) {
        Message::destroy($id);
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}