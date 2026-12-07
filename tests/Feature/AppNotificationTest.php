<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\User;
use App\Services\AppNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_recent_notifications_and_read_actions_work(): void
    {
        $notification = AppNotification::create([
            'user_id' => $this->admin->id,
            'type' => 'info',
            'title' => 'Notifikasi Uji',
            'message' => 'Pesan uji realtime.',
            'url' => url('/dashboard'),
        ]);

        $this->actingAs($this->admin)
            ->getJson(route('notifications.recent'))
            ->assertOk()
            ->assertJsonPath('unread', 1)
            ->assertJsonPath('items.0.title', 'Notifikasi Uji');

        $this->actingAs($this->admin)
            ->postJson(route('notifications.read', $notification))
            ->assertOk();

        $this->assertNotNull($notification->fresh()->read_at);

        AppNotification::create([
            'user_id' => $this->admin->id,
            'type' => 'info',
            'title' => 'Notifikasi 2',
            'message' => 'Pesan kedua.',
        ]);

        $this->actingAs($this->admin)
            ->postJson(route('notifications.read-all'))
            ->assertOk();

        $this->assertSame(0, AppNotification::where('user_id', $this->admin->id)->whereNull('read_at')->count());
    }

    public function test_service_creates_notification_records_for_users(): void
    {
        $manager = User::whereHas('role', fn ($query) => $query->where('name', 'manager'))->firstOrFail();

        AppNotificationService::send([$manager->id], 'Judul', 'Isi notifikasi', url('/asset'), 'approved');

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $manager->id,
            'title' => 'Judul',
            'type' => 'approved',
        ]);
    }

    public function test_status_change_from_non_admin_notifies_admins(): void
    {
        $manager = User::whereHas('role', fn ($query) => $query->where('name', 'manager'))->firstOrFail();

        $this->actingAs($manager)->post(url('/logistics/requests'), [
            'title' => 'Permintaan Notifikasi',
            'status' => 'approved',
        ])->assertRedirect();

        $this->assertGreaterThan(0, AppNotification::where('user_id', $this->admin->id)->count());
    }
}
