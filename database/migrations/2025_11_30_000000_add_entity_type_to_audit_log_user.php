<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_log_user', function (Blueprint $table) {
            $table->string('entity_type')->nullable()->after('action');
        });
    }

    public function down(): void
    {
        Schema::table('audit_log_user', function (Blueprint $table) {
            $table->dropColumn('entity_type');
        });
    }
};
