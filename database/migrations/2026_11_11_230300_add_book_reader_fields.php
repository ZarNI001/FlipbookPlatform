<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('books', 'genre') || ! Schema::hasColumn('books', 'pages')) {
            Schema::table('books', function (Blueprint $table) {
                if (! Schema::hasColumn('books', 'genre')) {
                    $table->string('genre')->nullable();
                }

                if (! Schema::hasColumn('books', 'pages')) {
                    $table->json('pages')->nullable();
                }
            });
        }

        if (Schema::hasColumn('books', 'cover_image')) {
            Schema::table('books', function (Blueprint $table) {
                $table->string('cover_image')->nullable()->change();
            });
        }

        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('books', 'genre') || Schema::hasColumn('books', 'pages')) {
            Schema::table('books', function (Blueprint $table) {
                if (Schema::hasColumn('books', 'genre')) {
                    $table->dropColumn('genre');
                }

                if (Schema::hasColumn('books', 'pages')) {
                    $table->dropColumn('pages');
                }
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
