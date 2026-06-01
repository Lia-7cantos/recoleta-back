<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chamado_id');
            $table->unsignedBigInteger('gerador_id');
            $table->unsignedBigInteger('catador_id');
            $table->integer('nota');
            $table->text('comentario')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('chamado_id')->references('id')->on('chamados')->onDelete('cascade');
            $table->foreign('gerador_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('catador_id')->references('id')->on('users')->onDelete('cascade');
            
            // Unique e índices
            $table->unique(['chamado_id', 'gerador_id']);
            $table->index('catador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};