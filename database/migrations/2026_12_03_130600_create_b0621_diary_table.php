<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0621_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('severity');
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0621_diary');
    }
};
