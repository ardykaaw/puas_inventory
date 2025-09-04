<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produk_keluars', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('produk_id');
            $table->unsignedBigInteger('gudang_id');
            $table->integer('jumlah');
            $table->date('tanggal_keluar')->index();
            $table->timestamps();

            $table->index('produk_id');
            $table->index('gudang_id');
            $table->index(['gudang_id', 'tanggal_keluar']);
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('cascade');
            $table->foreign('gudang_id')->references('id')->on('gudangs')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('produk_keluars');
    }
};
