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
            $table->id();
            $table->string('title');
            $table->string('athor');
            $table->string('year');
            $table->string('publisher');
            $table->string('city');
            $table->string('cover')->nullable();
            $table->unsignedBigInteger('bookshelf_id');
            $table->foreign('bookshelf_id')
                ->references('id')
                ->on('bookshelves')
                ->onUpdate('cascade')
                ->onDelete('cascade');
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
