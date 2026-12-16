<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('date', 10)->index();
            $t->string('jam')->default('');
            $t->string('nama')->default('');
            $t->text('treatment')->nullable();
            $t->integer('harga')->default(0);
            $t->integer('transport')->default(0);
            $t->string('payment', 4)->default('CASH');
            $t->string('cash_status', 10)->nullable()->default('belum');
            $t->text('text');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
