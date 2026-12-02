<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sat_scores', function (Blueprint $table) {
            $table->id();
            $table->string('customer');
            $table->unsignedInteger('score')->default(0);
            $table->text('words')->nullable();
            $table->date('on_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sat_scores');
    }
};
