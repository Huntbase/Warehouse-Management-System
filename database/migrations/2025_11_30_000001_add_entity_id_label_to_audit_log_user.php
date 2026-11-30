<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_log_user', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type');
            $table->string('entity_label')->nullable()->after('entity_id');
        });
    }

    public function down(): void
    {
        Schema::table('audit_log_user', function (Blueprint $table) {
            $table->dropColumn(['entity_id', 'entity_label']);
        });
    }
};
