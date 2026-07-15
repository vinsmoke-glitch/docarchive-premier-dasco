<?php

namespace App\Console\Commands;

use App\Models\Pipeline;
use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Console\Command;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class SendPipelineDeadlinePush extends Command
{
    protected $signature   = 'pipeline:send-deadline-push';
    protected $description = 'Kirim push notification deadline pipeline ke admin & superadmin (H-6 s.d. H-0)';

    public function handle(): int
    {
        $vapidPublic  = config('webpush.vapid.public_key');
        $vapidPrivate = config('webpush.vapid.private_key');
        $vapidSubject = config('webpush.vapid.subject', 'mailto:' . config('mail.from.address'));

        if (! $vapidPublic || ! $vapidPrivate) {
            $this->error('VAPID keys belum di-set. Jalankan: php artisan webpush:vapid');
            return self::FAILURE;
        }

        // Pipeline yang deadline-nya H-6 s.d. hari ini, belum Done
        $pipelines = Pipeline::whereNotIn('status', ['Done'])
            ->whereNotNull('tanggal_selesai')
            ->whereBetween('tanggal_selesai', [
                now()->startOfDay(),
                now()->addDays(6)->endOfDay(),
            ])
            ->orderBy('tanggal_selesai')
            ->get();

        if ($pipelines->isEmpty()) {
            $this->info('Tidak ada pipeline mendekati deadline.');
            return self::SUCCESS;
        }

        // Ambil semua subscription milik admin & superadmin
        $adminIds = User::whereIn('role', ['admin', 'superadmin'])->pluck('id');
        $subscriptions = PushSubscription::whereIn('user_id', $adminIds)->get();

        if ($subscriptions->isEmpty()) {
            $this->warn('Tidak ada subscription push notif yang terdaftar.');
            return self::SUCCESS;
        }

        // Bangun payload
        $count        = $pipelines->count();
        $firstPipeline = $pipelines->first();
        $days          = $firstPipeline->daysUntilDeadline();
        $sisaLabel     = $days <= 0 ? 'Deadline hari ini!' : "H-{$days}";

        $body = $count === 1
            ? "⚠️ {$firstPipeline->pekerjaan} — {$sisaLabel}"
            : "⚠️ {$count} pipeline mendekati deadline, terdekat: {$firstPipeline->pekerjaan} ({$sisaLabel})";

        $payload = json_encode([
            'title' => '🔔 Reminder Deadline Pipeline',
            'body'  => $body,
            'url'   => '/pipeline',
            'icon'  => '/icons/icon-192.png',
            'badge' => '/icons/icon-192.png',
        ]);

        // Inisialisasi WebPush
        $webPush = new WebPush([
            'VAPID' => [
                'subject'    => $vapidSubject,
                'publicKey'  => $vapidPublic,
                'privateKey' => $vapidPrivate,
            ],
        ]);

        $this->info("Mengirim push ke {$subscriptions->count()} device...");

        foreach ($subscriptions as $sub) {
            $webPush->queueNotification(
                Subscription::create([
                    'endpoint'        => $sub->endpoint,
                    'keys'            => [
                        'p256dh' => $sub->public_key,
                        'auth'   => $sub->auth_token,
                    ],
                ]),
                $payload
            );
        }

        $sent   = 0;
        $failed = 0;

        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                $sent++;
            } else {
                $failed++;
                // Hapus subscription yang sudah tidak valid (expired / unsubscribed)
                if ($report->isSubscriptionExpired()) {
                    PushSubscription::where('endpoint', $report->getRequest()->getUri()->__toString())->delete();
                    $this->line("  ✗ Subscription expired, dihapus.");
                } else {
                    $this->line("  ✗ Gagal: " . $report->getReason());
                }
            }
        }

        $this->info("Selesai. {$sent} berhasil, {$failed} gagal.");
        return self::SUCCESS;
    }
}
