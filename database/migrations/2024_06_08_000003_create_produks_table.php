<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama');
            $table->unsignedBigInteger('kategori_id');
            $table->string('kemasan')->nullable();
            $table->string('isi_per_kemasan', 20)->nullable();
            $table->string('satuan')->nullable();
            
            
            $table->timestamps();

            
            $table->index('kategori_id');
            $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('produks');
    }
};
