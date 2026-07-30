<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $search = request('search');
        $users = User::query()
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15);

        $roles = Role::all();

        return view('admin.users.index', compact('users', 'search', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create($request->validated());
            $user->assignRole($request->role);

            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => 'user_created',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'new_values' => ['email' => $user->email, 'name' => $user->name, 'role' => $request->role],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuário criado com sucesso.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->preventLastAdminRemoval($user, $request->role);

        DB::transaction(function () use ($user, $request) {
            $oldRole = $user->getRoleNames()->first();
            $oldData = $user->only(['name', 'email']);
            $user->update($request->validated());
            $user->syncRoles([$request->role]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => 'user_updated',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => array_merge($oldData, ['role' => $oldRole]),
                'new_values' => array_merge($request->validated(), ['role' => $request->role]),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Você não pode deletar sua própria conta.');
        }

        $this->preventLastAdmin($user);

        DB::transaction(function () use ($user) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => 'user_deleted',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => ['email' => $user->email, 'name' => $user->name],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuário deletado com sucesso.');
    }

    public function toggleActive(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Você não pode desativar sua própria conta.');
        }

        $this->preventLastAdmin($user);

        DB::transaction(function () use ($user) {
            $oldActive = $user->active;
            $user->update(['active' => ! $user->active]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => 'user_'.($user->active ? 'activated' : 'deactivated'),
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => ['active' => $oldActive],
                'new_values' => ['active' => $user->active],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        $action = $user->active ? 'ativado' : 'desativado';

        return redirect()->route('admin.users.index')
            ->with('success', "Usuário {$action} com sucesso.");
    }

    public function resetPassword(User $user)
    {
        $password = str()->random(16);

        DB::transaction(function () use ($user, $password) {
            $user->update(['password' => bcrypt($password)]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => 'user_password_reset',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'new_values' => ['password_reset_by' => auth()->user()->email],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        return redirect()->route('admin.users.edit', $user)
            ->with('password_reset', $password)
            ->with('success', 'Senha redefinida com sucesso. Compartilhe a senha com o usuário.');
    }

    private function preventLastAdmin(User $user): void
    {
        if ($user->hasRole('admin') && User::role('admin')->count() === 1) {
            abort(403, 'Não é possível remover o último administrador.');
        }
    }

    private function preventLastAdminRemoval(User $user, string $newRole): void
    {
        if ($user->hasRole('admin') && $newRole !== 'admin' && User::role('admin')->count() === 1) {
            abort(403, 'Não é possível remover o cargo de administrador do último admin.');
        }
    }
}
