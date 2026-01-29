<?php

namespace Database\Seeders;
use App\Models\Product; // Jangan lupa import ini

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Audio
        Product::create([
            'name' => 'Sony WH-1000XM5',
            'tagline' => 'Best Noise Cancelling',
            'description' => 'Headphone terbaik yang pernah saya pakai untuk fokus kerja. Kualitas suara jernih dan fitur noise cancelling-nya ajaib, dunia luar langsung hening.',
            'price' => 5999000,
            'image_url' => 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);

        // 2. Keyboard
        Product::create([
            'name' => 'Keychron K2 Pro',
            'tagline' => 'Productivity Booster',
            'description' => 'Keyboard mekanikal wireless yang compact. Tactile feel-nya sangat memuaskan untuk mengetik coding atau naskah seharian.',
            'price' => 1850000,
            'image_url' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 4
        ]);

        // 3. Mouse
        Product::create([
            'name' => 'Logitech MX Master 3S',
            'tagline' => 'King of Mouse',
            'description' => 'Mouse ergonomis paling nyaman. Scroll wheel-nya sangat presisi dan fitur silent click-nya sangat membantu saat kerja malam hari.',
            'price' => 1650000,
            'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);

        // 4. Laptop
        Product::create([
            'name' => 'MacBook Air M2',
            'tagline' => 'Power Efficient',
            'description' => 'Laptop tipis dengan baterai badak. Bisa dipakai kerja di kafe seharian tanpa bawa charger. Desain Midnight-nya sangat elegan.',
            'price' => 18999000,
            'image_url' => 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);

        // 5. Camera
        Product::create([
            'name' => 'Fujifilm X100V',
            'tagline' => 'Street Photography',
            'description' => 'Kamera saku dengan hasil foto bergaya film klasik tanpa perlu edit. Sangat cocok untuk dibawa traveling karena ukurannya kecil.',
            'price' => 24000000,
            'image_url' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 4
        ]);

        // 6. Coffee
        Product::create([
            'name' => 'Nespresso Vertuo',
            'tagline' => 'Morning Essential',
            'description' => 'Mesin kopi praktis untuk memulai hari. Crema yang dihasilkan tebal dan rasanya konsisten setiap pagi.',
            'price' => 3500000,
            'image_url' => 'https://images.unsplash.com/photo-1517685645259-c6caddb7165d?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);

        // 7. Chair
        Product::create([
            'name' => 'Herman Miller Aeron',
            'tagline' => 'Investasi Punggung',
            'description' => 'Kursi kerja legendaris. Memang mahal, tapi punggung tidak pernah sakit lagi meski duduk 8 jam sehari. Worth every penny.',
            'price' => 25000000,
            'image_url' => 'https://images.unsplash.com/photo-1505843490538-5133c6c7d0e1?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);

        // 8. E-Reader
        Product::create([
            'name' => 'Kindle Paperwhite',
            'tagline' => 'Focus Reading',
            'description' => 'Cara terbaik membaca buku tanpa distraksi notifikasi HP. Layarnya nyaman di mata seperti kertas asli, bahkan di bawah sinar matahari.',
            'price' => 2100000,
            'image_url' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 4
        ]);
        
        // 9. Watch
        Product::create([
            'name' => 'Apple Watch Ultra',
            'tagline' => 'Adventure Ready',
            'description' => 'Smartwatch tangguh untuk olahraga ekstrem. Baterainya jauh lebih awet dibanding seri biasa dan layarnya sangat terang.',
            'price' => 12999000,
            'image_url' => 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?auto=format&fit=crop&w=800&q=80',
            'affiliate_link' => '#',
            'rating' => 5
        ]);
    }
}
