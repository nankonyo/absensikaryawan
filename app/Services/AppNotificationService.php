<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AppNotificationService
{
    /**
     * Kirim notifikasi ke daftar user dan broadcast via Pusher.
     *
     * @param  array<int, int>  $userIds
     */
    public static function send(array $userIds, string $title, string $message, ?string $url = null, string $type = 'info'): void
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));

        if ($userIds === []) {
            return;
        }

        $created = [];

        foreach ($userIds as $userId) {
            $created[] = AppNotification::create([
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]);
        }

        self::broadcast($userIds, $title, $message, $url, $type, $created[0]->id ?? null);
    }

    /**
     * Kirim notifikasi ke seluruh user dengan role tertentu.
     *
     * @param  array<int, string>  $roles
     */
    public static function sendToRoles(array $roles, string $title, string $message, ?string $url = null, string $type = 'info', ?int $exceptUserId = null): void
    {
        $userIds = User::query()
            ->whereHas('role', fn ($query) => $query->whereIn('name', $roles))
            ->when($exceptUserId, fn ($query) => $query->where('id', '!=', $exceptUserId))
            ->pluck('id')
            ->all();

        self::send($userIds, $title, $message, $url, $type);
    }

    /**
     * @param  array<int, int>  $userIds
     */
    protected static function broadcast(array $userIds, string $title, string $message, ?string $url, string $type, ?int $notificationId): void
    {
        $key = config('broadcasting.connections.pusher.key');

        if (app()->runningUnitTests() || ! $key || ! class_exists(\Pusher\Pusher::class)) {
            return;
        }

        try {
            $pusher = new \Pusher\Pusher(
                $key,
                config('broadcasting.connections.pusher.secret'),
                config('broadcasting.connections.pusher.app_id'),
                [
                    'cluster' => config('broadcasting.connections.pusher.options.cluster', 'ap1'),
                    'useTLS' => true,
                    'encrypted' => true,
                ]
            );

            $pusher->trigger(config('broadcasting.channel', 'rst-notify'), 'notify-event', [
                'receiver_user_ids' => $userIds,
                'notification_id' => $notificationId,
                'title' => $title,
                'content' => $message,
                'url' => $url,
                'type' => $type,
                'created_at' => now()->format('d/m/Y H:i'),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Pusher notification failed: '.$exception->getMessage());
        }
    }
}
