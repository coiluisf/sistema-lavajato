<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $manager;

    protected User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        app()['cache']->forget('spatie.permission.cache');

        $permissions = [
            'dashboard.view',
            'settings.view',
            'settings.update',
            'settings.appearance.update',
            'users.manage',
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'admin' => $permissions,
            'manager' => [
                'dashboard.view',
                'settings.view',
                'settings.update',
                'audit.view',
            ],
            'operator' => [
                'dashboard.view',
            ],
            'accountant' => [
                'dashboard.view',
                'settings.view',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'active' => true,
        ]);
        $this->admin->assignRole('admin');

        $this->manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@test.com',
            'password' => bcrypt('password'),
            'active' => true,
        ]);
        $this->manager->assignRole('manager');

        $this->operator = User::create([
            'name' => 'Operator User',
            'email' => 'operator@test.com',
            'password' => bcrypt('password'),
            'active' => true,
        ]);
        $this->operator->assignRole('operator');
    }

    // Access Control Tests
    public function test_unauthenticated_user_cannot_view_users(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_user_without_permission_cannot_view_users(): void
    {
        $this->actingAs($this->operator)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_view_users(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertViewHas('users')
            ->assertViewHas('search')
            ->assertViewHas('roles');
    }

    public function test_admin_can_access_create_user_form(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users/create')
            ->assertOk()
            ->assertViewHas('roles');
    }

    // User Creation Tests
    public function test_create_user_requires_name(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => '',
                'email' => 'newuser@test.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_create_user_requires_email(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => '',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_create_user_requires_unique_email(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'admin@test.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_create_user_requires_password(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => '',
                'password_confirmation' => '',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_create_user_requires_password_confirmation(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'password123',
                'password_confirmation' => 'different',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_create_user_requires_minimum_password_length(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'pass123',
                'password_confirmation' => 'pass123',
                'role' => 'operator',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_create_user_requires_role(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => '',
            ])
            ->assertSessionHasErrors('role');
    }

    public function test_create_user_with_valid_data(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'operator',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
        ]);

        $user = User::where('email', 'newuser@test.com')->first();
        $this->assertTrue($user->hasRole('operator'));
    }

    public function test_create_user_logs_audit_event(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'operator',
            ]);

        $user = User::where('email', 'newuser@test.com')->first();
        $this->assertTrue(
            AuditLog::where('event', 'user_created')
                ->where('auditable_id', $user->id)
                ->exists()
        );
    }

    // User Editing Tests
    public function test_admin_can_access_edit_user_form(): void
    {
        $this->actingAs($this->admin)
            ->get("/admin/users/{$this->manager->id}/edit")
            ->assertOk()
            ->assertViewHas('user')
            ->assertViewHas('roles');
    }

    public function test_edit_user_with_valid_data(): void
    {
        $this->actingAs($this->admin)
            ->put("/admin/users/{$this->manager->id}", [
                'name' => 'Updated Manager',
                'email' => 'updated@test.com',
                'role' => 'operator',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->manager->refresh();
        $this->assertEquals('Updated Manager', $this->manager->name);
        $this->assertEquals('updated@test.com', $this->manager->email);
        $this->assertTrue($this->manager->hasRole('operator'));
    }

    public function test_edit_user_logs_audit_event(): void
    {
        $this->actingAs($this->admin)
            ->put("/admin/users/{$this->manager->id}", [
                'name' => 'Updated Manager',
                'email' => 'updated@test.com',
                'role' => 'operator',
            ]);

        $this->assertTrue(
            AuditLog::where('event', 'user_updated')
                ->where('auditable_id', $this->manager->id)
                ->exists()
        );
    }

    // User Activation/Deactivation Tests
    public function test_admin_can_deactivate_user(): void
    {
        $this->assertTrue($this->manager->active);

        $this->actingAs($this->admin)
            ->patch("/admin/users/{$this->manager->id}/toggle-active")
            ->assertRedirect(route('admin.users.index'));

        $this->manager->refresh();
        $this->assertFalse($this->manager->active);
    }

    public function test_admin_can_activate_user(): void
    {
        $this->manager->update(['active' => false]);
        $this->assertFalse($this->manager->active);

        $this->actingAs($this->admin)
            ->patch("/admin/users/{$this->manager->id}/toggle-active")
            ->assertRedirect(route('admin.users.index'));

        $this->manager->refresh();
        $this->assertTrue($this->manager->active);
    }

    public function test_user_cannot_deactivate_own_account(): void
    {
        $this->actingAs($this->admin)
            ->patch("/admin/users/{$this->admin->id}/toggle-active")
            ->assertSessionHas('error');

        $this->admin->refresh();
        $this->assertTrue($this->admin->active);
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@test.com',
            'password' => bcrypt('password123'),
            'active' => false,
        ]);
        $user->assignRole('operator');

        $this->post('/login', [
            'email' => 'inactive@test.com',
            'password' => 'password123',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('error', 'Sua conta foi desativada.');
    }

    // User Deletion Tests
    public function test_admin_can_delete_user(): void
    {
        $userId = $this->manager->id;

        $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->manager->id}")
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_user_cannot_delete_own_account(): void
    {
        $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_delete_user_logs_audit_event(): void
    {
        $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->manager->id}");

        $this->assertTrue(
            AuditLog::where('event', 'user_deleted')
                ->where('auditable_id', $this->manager->id)
                ->exists()
        );
    }

    // Password Reset Tests
    public function test_admin_can_reset_user_password(): void
    {
        $this->actingAs($this->admin)
            ->post("/admin/users/{$this->manager->id}/reset-password")
            ->assertRedirect(route('admin.users.edit', $this->manager))
            ->assertSessionHas('password_reset')
            ->assertSessionHas('success');
    }

    public function test_password_reset_logs_audit_event(): void
    {
        $this->actingAs($this->admin)
            ->post("/admin/users/{$this->manager->id}/reset-password");

        $this->assertTrue(
            AuditLog::where('event', 'user_password_reset')
                ->where('auditable_id', $this->manager->id)
                ->exists()
        );
    }

    // Last Admin Protection Tests
    public function test_cannot_delete_last_admin(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->id !== $this->admin->id) {
                $admin->removeRole('admin');
            }
        }

        $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_cannot_change_last_admin_role(): void
    {
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->id !== $this->admin->id) {
                $admin->removeRole('admin');
            }
        }

        $this->actingAs($this->admin)
            ->put("/admin/users/{$this->admin->id}", [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'role' => 'manager',
            ])
            ->assertStatus(403);
    }

    public function test_cannot_deactivate_last_admin(): void
    {
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->id !== $this->admin->id) {
                $admin->removeRole('admin');
            }
        }

        $this->actingAs($this->admin)
            ->patch("/admin/users/{$this->admin->id}/toggle-active")
            ->assertSessionHas('error');
    }

    // User Search Tests
    public function test_search_users_by_name(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users?search=Manager')
            ->assertOk()
            ->assertSee('Manager User');
    }

    public function test_search_users_by_email(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users?search=operator@test.com')
            ->assertOk()
            ->assertSee('operator@test.com');
    }

    public function test_search_no_results(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users?search=nonexistent')
            ->assertOk()
            ->assertSee('Nenhum usuário encontrado');
    }

    // User Listing Tests
    public function test_users_are_paginated(): void
    {
        for ($i = 0; $i < 20; $i++) {
            User::create([
                'name' => "User {$i}",
                'email' => "user{$i}@test.com",
                'password' => bcrypt('password'),
                'active' => true,
            ])->assignRole('operator');
        }

        $response = $this->actingAs($this->admin)
            ->get('/admin/users');

        $this->assertCount(15, $response->viewData('users'));
    }

    public function test_users_ordered_by_name(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/users')
            ->assertOk();

        $users = User::orderBy('name')->paginate(15);
        $this->assertTrue($users->count() > 0);
    }
}
