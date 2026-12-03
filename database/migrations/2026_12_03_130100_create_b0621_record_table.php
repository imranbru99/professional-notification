<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0621_record', function (Blueprint $table) {
            $table->id();
            $table->string('matter_code');
            $table->string('client_name');
            $table->dateTime('window_end')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->text('condition_note')->nullable();
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0621_record');
    }
};
