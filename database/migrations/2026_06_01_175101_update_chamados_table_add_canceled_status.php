<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('chamados', function (Blueprint $table) {
            $table->enum('status', ['disponivel', 'aceito', 'recusado', 'finalizado', 'cancelado'])
                ->default('disponivel')
                ->change();
        });
    }

    public function down()
    {
        Schema::table('chamados', function (Blueprint $table) {
            $table->enum('status', ['disponivel', 'aceito', 'recusado', 'finalizado'])
                ->default('disponivel')
                ->change();
        });
    }
};
