<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Tests\TestCase;

class AccessAndAuditTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        foreach (['Admin', 'Supervisor', 'Staff'] as $r) {
            Role::unguarded(fn () => Role::firstOrCreate(['role_name' => $r]));
        }

        return User::create([
            'user_name' => $role . uniqid(),
            'password' => Hash::make('secret-pass-123'),
            'role_id' => Role::where('role_name', $role)->value('id'),
        ]);
    }

    public function test_guest_cannot_delete_produk(): void
    {
        $this->delete('/produk/1')->assertRedirect('/login');
    }

    public function test_guest_cannot_read_audit_log(): void
    {
        $this->get('/auditLog')->assertRedirect('/login');
    }

    public function test_staff_cannot_open_data_users(): void
    {
        $this->actingAs($this->user('Staff'))->get('/Data_users')->assertRedirect('/dashboard');
    }

    public function test_staff_cannot_open_audit_log(): void
    {
        $this->actingAs($this->user('Staff'))->get('/auditLog')->assertRedirect('/dashboard');
    }

    public function test_denied_staff_sees_message_on_dashboard(): void
    {
        $this->actingAs($this->user('Staff'))->followingRedirects()->get('/auditLog')
            ->assertSee('Anda tidak memiliki akses ke halaman ini');
    }

    public function test_urls_use_https_behind_proxy(): void
    {
        $this->get('/login', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Port' => '443'])
            ->assertSee('action="https://localhost/login"', false);
    }

    public function test_spoofed_forwarded_for_cannot_bypass_login_throttle(): void
    {
        $statuses = [];
        for ($i = 1; $i <= 6; $i++) {
            $statuses[] = $this->withHeader('X-Forwarded-For', "10.0.0.$i")
                ->post('/login', ['user_name' => 'x', 'password' => 'salah'])->status();
        }

        $this->assertSame(429, end($statuses));
    }

    public function test_stock_status_boundaries_match_dashboard(): void
    {
        $expected = [0 => 'Kosong', 1 => 'Hampir habis', 10 => 'Hampir habis', 11 => 'Aman'];
        foreach ($expected as $unit => $label) {
            $this->blade("@include('partials.stock-status', ['unit' => \$unit])", ['unit' => $unit])
                ->assertSeeText($label);
            Produk::create($this->produkPayload(['nama_barang' => "U{$unit}", 'unit' => $unit]));
        }

        $this->actingAs($this->user('Staff'))->get('/dashboard')->assertOk()
            ->assertViewHas('stokKosong', 1)
            ->assertViewHas('stokHampirHabis', 2)
            ->assertViewHas('stokBanyak', 1);
    }

    public function test_produk_list_is_paginated(): void
    {
        foreach (range(1, 16) as $i) {
            Produk::create($this->produkPayload(['nama_barang' => sprintf('Barang-%02d', $i)]));
        }
        $staff = $this->user('Staff');

        $this->actingAs($staff)->get('/produk')
            ->assertSee('16 barang')->assertSee('Barang-15')->assertDontSee('Barang-16');
        $this->actingAs($staff)->get('/produk?page=2')->assertSee('Barang-16');
    }

    public function test_audit_log_rejects_invalid_dates(): void
    {
        $admin = $this->user('Admin');

        $this->actingAs($admin)->from('/produk')->get('/auditLog?start_date=bukan-tanggal')
            ->assertRedirect('/auditLog')->assertSessionHasErrors('start_date');
        $this->actingAs($admin)->followingRedirects()->get('/auditLog?start_date=2026-12-02&end_date=2026-12-01')
            ->assertSee('Tanggal akhir tidak boleh sebelum tanggal awal.');
        $this->actingAs($admin)->get('/auditLog?start_date=2026-12-01&end_date=2026-12-02')
            ->assertOk()->assertSessionHasNoErrors();
    }

    public function test_sidebar_search_filters_produk(): void
    {
        Produk::create(['nama_barang' => 'Kardus', 'category' => 'A', 'unit' => 1]);
        Produk::create(['nama_barang' => 'Palet', 'category' => 'A', 'unit' => 1]);

        $this->actingAs($this->user('Staff'))->get('/produk?keyword=Kard')
            ->assertSee('name="keyword"', false)->assertSee('Kardus')->assertDontSee('Palet');
    }

    public function test_audit_log_never_stores_password_hash(): void
    {
        $user = $this->user('Admin');
        $user->update(['password' => Hash::make('another-pass-456')]);

        foreach (DB::table('audit_log_user')->get() as $row) {
            $this->assertStringNotContainsString('$2y$', (string) $row->description);
        }
    }

    public function test_admin_can_filter_audit_log_by_user(): void
    {
        $this->actingAs($this->user('Admin'))->get('/auditLog?user=x')->assertOk();
    }

    public function test_password_change_is_logged_as_marker_only(): void
    {
        $user = $this->user('Admin');
        DB::table('audit_log_user')->delete();

        $user->update(['password' => Hash::make('another-pass-456')]);

        $rows = DB::table('audit_log_user')->get();
        $this->assertCount(1, $rows);
        $this->assertStringContainsString('[changed]', $rows[0]->description);
        $this->assertStringNotContainsString('$2y$', $rows[0]->description);
    }

    private function produkPayload(array $over = []): array
    {
        return $over + ['nama_barang' => 'Semen', 'category' => 'semen', 'unit' => 5];
    }

    public function test_unit_decimal_is_rejected(): void
    {
        $this->actingAs($this->user('Admin'))
            ->post('/produk', $this->produkPayload(['unit' => '1.5']))
            ->assertSessionHasErrors('unit');
    }

    public function test_unit_zero_is_accepted(): void
    {
        $this->actingAs($this->user('Admin'))
            ->post('/produk', $this->produkPayload(['unit' => 0]))
            ->assertSessionHasNoErrors()
            ->assertRedirect('/produk');
        $this->assertDatabaseHas('produk', ['unit' => 0]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = $this->user('Admin');
        $this->actingAs($admin)->delete('/Data_users/' . $admin->user_id)->assertSessionHas('error');
        $this->assertDatabaseHas('m_users', ['user_id' => $admin->user_id]);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = $this->user('Admin');
        $this->actingAs($admin)
            ->post("/Data_users/{$admin->user_id}/role", ['user_id' => $admin->user_id, 'role_id' => 3])
            ->assertSessionHas('error');
        $this->assertSame(1, $admin->fresh()->role_id);
    }

    public function test_staff_cannot_edit_or_delete_produk(): void
    {
        $id = Produk::create($this->produkPayload())->barang_id;
        $staff = $this->user('Staff');

        $this->actingAs($staff)->get("/produk/{$id}/edit")->assertRedirect('/dashboard');
        $this->actingAs($staff)->delete("/produk/{$id}")->assertRedirect('/dashboard');
        $this->assertDatabaseHas('produk', ['barang_id' => $id]);
    }

    public function test_sixth_failed_login_is_throttled(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', ['user_name' => 'nobody', 'password' => 'wrong'])->assertStatus(302);
        }
        $this->post('/login', ['user_name' => 'nobody', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_admin_can_change_staff_role(): void
    {
        $admin = $this->user('Admin');
        $staff = $this->user('Staff');
        $supervisorId = Role::where('role_name', 'Supervisor')->value('id');

        $this->actingAs($admin)
            ->post("/Data_users/{$staff->user_id}/role", ['user_id' => $staff->user_id, 'role_id' => $supervisorId])
            ->assertRedirect(route('Data_users.index'))
            ->assertSessionHas('pesan');
        $this->assertSame($supervisorId, $staff->fresh()->role_id);
    }

    public function test_produk_update_audit_records_before_after_and_entity(): void
    {
        $this->actingAs($this->user('Admin'));
        $produk = Produk::create($this->produkPayload(['unit' => 5]));

        $this->put("/produk/{$produk->barang_id}", $this->produkPayload(['unit' => 0]))
            ->assertSessionHasNoErrors();

        $row = DB::table('audit_log_user')->where('action', 'updated')->sole();
        $desc = json_decode($row->description, true);
        $this->assertSame(5, $desc['before']['unit']);
        $this->assertSame(0, $desc['after']['unit']);
        $this->assertSame('Produk', $row->entity_type);
        $this->assertEquals($produk->barang_id, $row->entity_id);
        $this->assertSame('Semen', $row->entity_label);
    }

    public function test_audit_log_shows_name_of_deleted_produk(): void
    {
        $admin = $this->user('Admin');
        $this->actingAs($admin);
        $id = Produk::create($this->produkPayload(['nama_barang' => 'Semen Gresik']))->barang_id;
        $this->delete("/produk/{$id}")->assertRedirect('/produk');
        $this->assertDatabaseMissing('produk', ['barang_id' => $id]);

        // log lama tanpa entity_id/entity_label harus tetap tampil, sebagai "—"
        DB::table('audit_log_user')->insert([
            'user_name' => 'lama', 'action' => 'deleted', 'description' => '{}',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get('/auditLog')
            ->assertOk()
            ->assertSeeText("Produk: Semen Gresik (#{$id})")
            ->assertSeeText('Target: —');
    }

    public function test_audit_log_keeps_name_of_deleted_actor(): void
    {
        $admin = $this->user('Admin');
        $supervisor = $this->user('Supervisor');
        $this->actingAs($supervisor)->post('/produk', $this->produkPayload(['unit' => 5]));
        $id = Produk::value('barang_id');
        $this->actingAs($supervisor)->put("/produk/{$id}", $this->produkPayload(['unit' => 0]));
        $this->actingAs($admin)->delete("/Data_users/{$supervisor->user_id}");

        $this->actingAs($admin)->get('/auditLog?user=' . $supervisor->user_name)
            ->assertOk()
            ->assertSee($supervisor->user_name)
            ->assertDontSee('Guest')
            ->assertSee('Jenis:</strong> Produk', false)
            ->assertSee('5 → 0');
    }

    public function test_login_works_and_auth_id_is_numeric_user_id(): void
    {
        $user = $this->user('Staff');

        $this->post('/login', ['user_name' => $user->user_name, 'password' => 'secret-pass-123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertIsInt(Auth::id());
        $this->assertSame($user->user_id, Auth::id());
    }

    public function test_database_seeder_can_run_twice(): void
    {
        $this->seed(DatabaseSeeder::class);
        $produk = Produk::count();
        $roles = Role::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, $produk);
        $this->assertSame(3, $roles);
        $this->assertSame($produk, Produk::count());
        $this->assertSame($roles, Role::count());
    }

    public function test_seeder_twice_keeps_existing_passwords(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $before = User::pluck('password', 'user_name')->all();

        $this->seed(UserSeeder::class);

        $this->assertCount(3, $before);
        $this->assertSame($before, User::pluck('password', 'user_name')->all());
    }
}
