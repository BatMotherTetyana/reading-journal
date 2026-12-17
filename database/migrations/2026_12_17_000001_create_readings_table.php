<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // під час міграції створюємо таблицю для записів про читання
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->unsignedSmallInteger('pages');
            $table->unsignedSmallInteger('minutes');
            $table->decimal('speed', 8, 2);
            // база автоматично підставляє час створення запису
            $table->timestamp('created_at')->useCurrent();
        });
    }

    // під час відкату видаляємо таблицю разом із даними
    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
