<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anios', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('anio')->unique();
            $table->boolean('activo')->default(true);
            $table->timestamp('created_at')->useCurrent();

            $table->index('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anios');
    }
};
