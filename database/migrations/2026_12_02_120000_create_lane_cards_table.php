<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lane_cards', function (Blueprint $table) {
            $table->id();
            $table->string('card');
            $table->string('lane');
            $table->boolean('wip_ok')->default(false);
            $table->text('pull_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lane_cards');
    }
};
