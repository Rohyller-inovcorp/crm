<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->foreignId('lead_form_id')->nullable()->after('person_id')->constrained('lead_forms')->nullOnDelete();
            $table->string('source')->nullable()->after('lead_form_id');
        });
    }

    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->dropForeign(['lead_form_id']);
            $table->dropColumn(['lead_form_id', 'source']);
        });
    }
};
