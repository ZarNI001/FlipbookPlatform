<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ဘယ် User လဲ
            $table->foreignId('book_id')->constrained()->onDelete('cascade'); // ဘယ်စာအုပ်လဲ
            $table->integer('page_number'); // မှတ်သားထားသည့် စာမျက်နှာနံပါတ်
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
