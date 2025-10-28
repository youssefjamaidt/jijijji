<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('swimmers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->date('birth_date');
            $table->string('category');
            $table->string('specialty');
            $table->string('level')->default('junior');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('swimmers');
    }
};