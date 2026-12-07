<?php

namespace Tests\Feature;

use App\Models\Erp\ErpAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpMobileApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $response = $this->postJson('/api/mobile/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
            'device_name' => 'test',
        ])->assertOk();

        $this->token = $response->json('token');
    }

    public function test_erp_modules_endpoint_returns_native_modules(): void
    {
        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/modules')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['key', 'label', 'description', 'color', 'pages'],
                ],
            ]);
    }

    public function test_erp_module_summary_and_records_endpoints_work(): void
    {
        $asset = ErpAsset::create([
            'code' => 'ASS-ASSE-202612-0001',
            'kind' => 'asset',
            'name' => 'Laptop Native',
            'status' => 'active',
        ]);

        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/asset')
            ->assertOk()
            ->assertJsonStructure(['data' => ['key', 'label', 'pages', 'summary']]);

        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/asset/assets')
            ->assertOk()
            ->assertJsonStructure(['data' => ['data', 'meta']])
            ->assertJsonFragment(['title' => 'Laptop Native']);

        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/asset/assets/'.$asset->id)
            ->assertOk()
            ->assertJsonPath('data.title', 'Laptop Native')
            ->assertJsonStructure(['data' => ['code', 'status', 'fields']]);
    }

    public function test_erp_guide_and_analytics_endpoints_work(): void
    {
        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/guide')
            ->assertOk()
            ->assertJsonStructure(['data' => ['flow', 'roles', 'modules', 'mobile']]);

        $this->withToken($this->token)
            ->getJson('/api/mobile/erp/analytics')
            ->assertOk()
            ->assertJsonStructure(['data' => ['title', 'total', 'status_counts']]);
    }

    public function test_existing_mobile_endpoints_remain_untouched(): void
    {
        $this->withToken($this->token)
            ->getJson('/api/mobile/attendance/today')
            ->assertOk();
    }
}
