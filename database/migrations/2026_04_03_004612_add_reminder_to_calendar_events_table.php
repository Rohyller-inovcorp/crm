<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('calendar_events', function (Blueprint $table) {
        $table->dateTime('reminder_at')->nullable()->after('start_at');
        $table->boolean('reminder_sent')->default(false)->after('reminder_at');
    });
}

public function down()
{
    Schema::table('calendar_events', function (Blueprint $table) {
        $table->dropColumn(['reminder_at', 'reminder_sent']);
    });
}

};
