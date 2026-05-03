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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Xərcin adı
        $table->decimal('amount', 10, 2); // Məbləğ
        $table->string('category'); // Kateqoriya
        $table->enum('type', ['income', 'expense']); // Mədaxil və ya Məxaric
        $table->date('transaction_date'); // Aylıq arxiv üçün əsas tarix
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
