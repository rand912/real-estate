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
        Schema::create('real_estates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_real_estatesa_id')->constrained();
            $table->text('description')->nullable();
            $table->foreignId('addres_id')->constrained();
            $table->tinyInteger('purpose');
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('area', 10, 2)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('contact_phone')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('real_estates');
    }
};
