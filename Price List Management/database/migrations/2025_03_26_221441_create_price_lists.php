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
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('country_code', 3)->nullable(); // Links to countries table (optional)
            $table->string('currency_code', 3)->nullable(); // Links to currencies table (optional)
            $table->decimal('price', 10, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('priority')->default(0); // Lower value = higher priority
            $table->timestamps();
            $table->softDeletes(); // For soft deletes
             // Foreign keys (nullable relationships)
            $table->foreign('country_code')->references('code')->on('countries')->nullOnDelete();
            $table->foreign('currency_code')->references('code')->on('currencies')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_lists');
    }
};
