<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');          // စာအုပ်အမည်
            $table->string('author');         // စာရေးဆရာ
            $table->text('description')->nullable(); // စာအုပ်အကျဉ်း
            $table->string('cover_image');    // မျက်နှာဖုံးပုံ Path
            $table->string('pdf_file');       // PDF ဖိုင် Path
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
