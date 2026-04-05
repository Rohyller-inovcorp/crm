<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deal_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deal_id')->constrained()->cascadeOnDelete();
            $table->boolean('active')->default(true);
            $table->dateTime('next_send_at')->nullable();
            $table->dateTime('last_sent_at')->nullable();
            $table->string('last_template_key')->nullable();
            $table->dateTime('stopped_at')->nullable();
            $table->string('stopped_reason')->nullable();
            $table->dateTime('responded_at')->nullable();
            $table->foreignId('canceled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_follow_ups');
    }
};
