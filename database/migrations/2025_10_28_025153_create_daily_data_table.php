<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('swimmer_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('session_type');
            $table->integer('session_volume');
            $table->integer('session_rpe');
            $table->integer('training_load');
            $table->integer('sleep_quality');
            $table->integer('fatigue_level');
            $table->integer('pain_level');
            $table->integer('stress_level');
            $table->integer('mood_level');
            $table->text('coach_notes')->nullable();
            $table->text('swimmer_notes')->nullable();
            $table->timestamps();
            
            $table->unique(['swimmer_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_data');
    }
};