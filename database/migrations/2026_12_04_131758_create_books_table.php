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
        Schema::create('books', function (Blueprint $table) {
            $table->id('book_id');
            $table->string('isbn', 20)->unique();
            $table->string('title', 150);
            $table->string('author', 100);
            $table->string('publisher', 100)->nullable();
            $table->string('category', 50);
            $table->unsignedSmallInteger('publication_year');
            $table->unsignedInteger('quantity')->default(0);
            $table->string('shelf', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
