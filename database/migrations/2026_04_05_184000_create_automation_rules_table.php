<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->integer('days_inactive')->default(7);
            $table->json('stages')->nullable();
            $table->json('owners')->nullable();
            $table->boolean('create_calendar_event')->default(true);
            $table->boolean('notify_internal')->default(true);
            $table->string('event_title_template')->default('Follow up: {deal}');
            $table->string('event_priority')->default('normal');
            $table->integer('event_offset_days')->default(0);
            $table->integer('event_duration_minutes')->default(30);
            $table->timestamps();

            $table->index('tenant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_rules');
    }
};
