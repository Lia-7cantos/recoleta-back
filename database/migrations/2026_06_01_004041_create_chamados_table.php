<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chamados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gerador_id');
            $table->unsignedBigInteger('catador_id')->nullable();
            $table->string('titulo', 150);
            $table->text('descricao')->nullable();
            $table->string('material', 120);
            $table->decimal('peso', 10, 2)->nullable();
            $table->string('endereco', 255);
            $table->string('foto', 255)->nullable();
            $table->string('status')->default('disponivel');
            $table->timestamp('data_coleta')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('gerador_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('catador_id')->references('id')->on('users')->onDelete('set null');
            
            // Índices
            $table->index('status');
            $table->index('gerador_id');
            $table->index('catador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chamados');
    }
};