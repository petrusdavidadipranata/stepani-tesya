<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Simpan ke Database
        Message::create($validated);

        // 3. Kembalikan ke halaman contact dengan pesan sukses
        return redirect()->back()->with('success', 'Terima kasih! Pesan Anda telah kami terima.');
    }
}