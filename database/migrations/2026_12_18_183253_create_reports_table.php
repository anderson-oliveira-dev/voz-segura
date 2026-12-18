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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('protocol', 12)->unique();
            $table->string('category', 50);
            $table->text('content');
            $table->string('city', 100)->nullable();
            $table->string('neighborhood', 100)->nullable();
            $table->enum('status', ['recebido', 'encaminhado', 'concluido'])
                ->default('recebido');
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
