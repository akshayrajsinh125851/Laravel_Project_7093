<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('problems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contest_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('statement');
            $table->text('sample_input')->nullable();
            $table->text('sample_output')->nullable();
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard'])->default('Easy');
            $table->unsignedInteger('points')->default(100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('problems');
    }
};
