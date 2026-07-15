<?php

namespace App\Console\Commands;

use App\Mail\PipelineDeadlineReminder;
use App\Models\Pipeline;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendPipelineDeadlineReminders extends Command
{
    protected $signature   = 'pipeline:send-deadline-reminders';
    protected $description = 'Kirim email notifikasi deadline pipeline ke admin & superadmin (H-6 sampai H-0)';

    public function handle(): int
    {
        // Ambil semua admin & superadmin yang punya email
        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->whereNotNull('email')
            ->get();

        if ($admins->isEmpty()) {
            $this->warn('Tidak ada admin/superadmin yang ditemukan.');
            return self::SUCCESS;
        }

        // Pipeline yang belum selesai, punya tanggal deadline,
        // dan deadline-nya antara hari ini s.d. 6 hari ke depan
        $pipelines = Pipeline::whereNotIn('status', ['Done'])
            ->whereNotNull('tanggal_selesai')
            ->whereBetween('tanggal_selesai', [
                now()->startOfDay(),
                now()->addDays(6)->endOfDay(),
            ])
            ->orderBy('tanggal_selesai')
            ->get();

        if ($pipelines->isEmpty()) {
            $this->info('Tidak ada pipeline dengan deadline mendekati. Tidak ada email yang dikirim.');
            return self::SUCCESS;
        }

        $this->info("Ditemukan {$pipelines->count()} pipeline, mengirim ke {$admins->count()} penerima...");

        $sent = 0;
        foreach ($admins as $admin) {
            try {
                Mail::to($admin->email)
                    ->send(new PipelineDeadlineReminder($pipelines, $admin));
                $this->line("  ✓ Terkirim ke {$admin->name} <{$admin->email}>");
                $sent++;
            } catch (\Throwable $e) {
                $this->error("  ✗ Gagal kirim ke {$admin->email}: {$e->getMessage()}");
            }
        }

        $this->info("Selesai. {$sent} dari {$admins->count()} email berhasil dikirim.");
        return self::SUCCESS;
    }
}
