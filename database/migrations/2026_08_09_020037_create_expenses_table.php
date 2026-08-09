<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); //
            $table->foreignId('category_id')->constrained()->restrictOnDelete(); // Mencegah hapus kategori jika ada expense
            $table->date('expense_date'); //
            $table->decimal('amount', 15, 2); // Tipe DECIMAL presisi untuk mata uang
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
