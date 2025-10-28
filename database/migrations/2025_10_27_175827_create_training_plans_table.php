<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('training_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('category');
            $table->string('coach');
            $table->string('age_group');
            $table->string('season');
            $table->integer('training_days_per_week');
            $table->integer('sessions_per_week');
            $table->integer('total_training_days');
            $table->integer('total_sessions');
            $table->integer('competition_days');
            $table->integer('total_distance');
            $table->json('training_data')->nullable();
            $table->json('training_types')->nullable();
            $table->json('stroke_distribution')->nullable();
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('training_plans');
    }
};