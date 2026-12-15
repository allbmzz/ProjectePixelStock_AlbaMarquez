<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new  class extends Migration
{

    public function up(): void
    {
        Schema::create('productes', function (Blueprint $table) {
            $table->id();                                   // PK autoincremental
            $table->string('sku', 12)->unique();                      // NOT NULL, màxim 80
            $table->string('nom',100);              // únic
            $table->enum('plataforma', ['NES', 'SNES', 'MEGADRIVE', 'GAMEBOY', 'N64', 'PLAYSTATION']);
            $table->decimal('preu_venda', 8, 2);// admet NULL
            $table->timestamps();                           // created_at i updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productes');
    }

};
