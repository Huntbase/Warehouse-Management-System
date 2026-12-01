<?php

namespace App\Http\Controllers;

use App\Models\AuditLogUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'user' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'start_date.date_format' => 'Tanggal awal tidak valid.',
            'end_date.date_format' => 'Tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Selalu kembali ke Audit Log (bukan back()) agar pesan error terlihat, juga dari link langsung
        if ($validator->fails()) {
            return redirect()->route('auditLog.index')->withErrors($validator);
        }

        $logs = AuditLogUser::query()
            ->when($request->user, function ($query, $user) {
                $query->where('user_name', 'like', "%{$user}%");
            })
            ->when($request->start_date, function ($query, $start) {
                $query->whereDate('created_at', '>=', $start);
            })
            ->when($request->end_date, function ($query, $end) {
                $query->whereDate('created_at', '<=', $end);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.audit.auditLog', compact('logs'));
    }
}
