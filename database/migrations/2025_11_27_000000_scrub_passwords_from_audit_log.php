<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Hapus hash password yang sudah terlanjur tercatat di audit log.
    public function up(): void
    {
        $hidden = ['password', 'remember_token'];

        DB::table('audit_log_user')->orderBy('audit_log_user_id')->each(function ($row) use ($hidden) {
            $d = json_decode($row->description ?? '', true);
            if (!is_array($d)) return; // kosong atau JSON rusak: lewati

            $clean = Arr::except($d, $hidden);
            foreach (['before', 'after'] as $k) {
                if (isset($clean[$k]) && is_array($clean[$k])) {
                    $clean[$k] = Arr::except($clean[$k], $hidden);
                }
            }
            if ($clean !== $d) {
                DB::table('audit_log_user')->where('audit_log_user_id', $row->audit_log_user_id)
                    ->update(['description' => json_encode($clean)]);
            }
        });
    }

    public function down(): void {}
};
