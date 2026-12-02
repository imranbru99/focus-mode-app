<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('focus_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('intention');
            $table->unsignedInteger('minutes')->default(0);
            $table->string('distraction');
            $table->boolean('finished')->default(false);
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_blocks');
    }
};
