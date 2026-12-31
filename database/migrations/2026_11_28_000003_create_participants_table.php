<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('college')->nullable();
            $table->timestamps();
        });

        // Which participants joined which contests (many-to-many)
        Schema::create('contest_participant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contest_id')->constrained()->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained()->cascadeOnDelete();
            $table->unique(['contest_id', 'participant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contest_participant');
        Schema::dropIfExists('participants');
    }
};
