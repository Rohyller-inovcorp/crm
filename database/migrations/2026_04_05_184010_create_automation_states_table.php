<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('automation_rule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deal_id')->constrained()->cascadeOnDelete();
            $table->dateTime('last_triggered_at')->nullable();
            $table->dateTime('last_activity_at')->nullable();
            $table->timestamps();

            $table->unique(['automation_rule_id', 'deal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_states');
    }
};
