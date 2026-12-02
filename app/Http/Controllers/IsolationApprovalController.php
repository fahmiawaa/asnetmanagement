<?php

namespace App\Http\Controllers;

use App\Models\IsolationLog;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;

class IsolationApprovalController extends Controller
{
    public function approve(IsolationLog $isolationLog, AuditLogService $auditLog)
    {
        $processed = DB::transaction(function () use ($isolationLog) {
            $locked = IsolationLog::query()->lockForUpdate()->findOrFail($isolationLog->id);

            if ($locked->approval_status !== 'pending') {
                return false;
            }

            $locked->update([
                'approval_status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            return true;
        });

        if (! $processed) {
            return redirect()
                ->route('isolation-logs.index')
                ->with(
                    'error',
                    'Log isolir ini sudah diproses sebelumnya.'
                );
        }

        $auditLog->record(
            'isolation.approved',
            $isolationLog,
            'Kandidat isolasi disetujui.'
        );

        return redirect()
            ->route('isolation-logs.index')
            ->with(
                'success',
                'Kandidat isolir berhasil disetujui.'
            );
    }

    public function reject(IsolationLog $isolationLog, AuditLogService $auditLog)
    {
        $processed = DB::transaction(function () use ($isolationLog) {
            $locked = IsolationLog::query()->lockForUpdate()->findOrFail($isolationLog->id);

            if ($locked->approval_status !== 'pending') {
                return false;
            }

            $locked->update([
                'approval_status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            return true;
        });

        if (! $processed) {
            return redirect()
                ->route('isolation-logs.index')
                ->with(
                    'error',
                    'Log isolir ini sudah diproses sebelumnya.'
                );
        }

        $auditLog->record(
            'isolation.rejected',
            $isolationLog,
            'Kandidat isolasi ditolak.'
        );

        return redirect()
            ->route('isolation-logs.index')
            ->with(
                'success',
                'Kandidat isolir berhasil ditolak.'
            );
    }
}
