<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deal_follow_up_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deal_follow_up_id')->constrained()->cascadeOnDelete();
            $table->string('to');
            $table->string('subject');
            $table->text('body');
            $table->string('template_key');
            $table->dateTime('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_follow_up_emails');
    }
};
