<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tagline')->nullable(); // Contoh: "Best for Gaming"
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->string('image_url'); // Kita pakai URL gambar luar dulu agar praktis
            $table->string('affiliate_link');
            $table->integer('rating')->default(5); // 1 sampai 5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
