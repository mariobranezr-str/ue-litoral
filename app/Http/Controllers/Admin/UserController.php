<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\CourseSubject;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        $roles = $request->user()->role()?->manageableRoles() ?? [];
        $role = Role::tryFrom($filters['role'] ?? '');

        $users = User::query()
            ->with(['roles', 'student', 'teacher'])
            // Cada quien ve solo las cuentas que puede gestionar.
            ->whereHas('roles', fn (Builder $query) => $query->whereIn(
                'name',
                in_array($role, $roles, true) ? [$role->value] : array_column($roles, 'value'),
            ))
            ->when($filters['search'] ?? null, $this->search(...))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => match ($status) {
                'active' => $query->where('is_active', true)->where('must_change_password', false),
                'pending' => $query->where('is_active', true)->where('must_change_password', true),
                'inactive' => $query->where('is_active', false),
                default => $query,
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (User $user) => $this->summary($user));

        return Inertia::render('admin/users/index', [
            'users' => $users,
            'roles' => $roles,
            'filters' => [
                'search' => $filters['search'] ?? '',
                'role' => $filters['role'] ?? '',
                'status' => $filters['status'] ?? '',
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $roles = $request->user()->role()?->manageableRoles() ?? [];
        $role = Role::tryFrom((string) $request->string('role'));

        return Inertia::render('admin/users/create', [
            'roles' => $roles,
            'initialRole' => in_array($role, $roles, true) ? $role : Role::Student,
        ]);
    }

    public function store(UserRequest $request, AccountService $accounts): RedirectResponse
    {
        /** @var Role $role */
        $role = $request->role();
        [$user, $password] = $accounts->create($role, $request->validated());

        Inertia::flash('credentials', ['name' => $user->name, 'username' => $user->username, 'password' => $password]);

        return to_route('admin.users.edit', $user);
    }

    public function edit(User $user): Response
    {
        return Inertia::render('admin/users/edit', [
            'account' => [
                ...$this->summary($user),
                'email' => $user->email,
                'last_login' => $user->last_login_at?->diffForHumans(),
                'birth_date' => $user->student?->birth_date?->toDateString(),
                'guardian_name' => $user->student?->guardian_name,
                'guardian_phone' => $user->student?->guardian_phone,
                'hired_on' => $user->teacher?->hired_on?->toDateString(),
            ],
            'assignments' => $user->teacher?->currentAssignments()->map(fn (CourseSubject $item) => [
                'id' => $item->id,
                'course_id' => $item->course_id,
                'course' => $item->course->shortName(),
                'subject' => $item->subject->name,
            ]),
            'canResetTwoFactor' => Gate::allows('resetTwoFactor', $user)
                && ($user->two_factor_secret !== null || $user->passkeys()->exists()),
        ]);
    }

    public function update(UserRequest $request, User $user, AccountService $accounts): RedirectResponse
    {
        $accounts->update($user, $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.users.updated')]);

        return to_route('admin.users.edit', $user);
    }

    /**
     * Busca por nombre, usuario o código, sin distinguir mayúsculas ni tildes.
     *
     * @param  Builder<User>  $query
     */
    private function search(Builder $query, string $search): void
    {
        $pattern = '%'.addcslashes(Str::ascii(trim($search)), '%_\\').'%';

        $query->where(fn (Builder $query) => $query
            ->whereRaw("translate(users.name, 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ilike ?", [$pattern])
            ->orWhereLike('username', $pattern)
            ->orWhereHas('student', fn (Builder $query) => $query->whereLike('student_code', $pattern))
            ->orWhereHas('teacher', fn (Builder $query) => $query->whereLike('employee_code', $pattern)));
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'role' => $user->role(),
            'code' => $user->student->student_code ?? $user->teacher?->employee_code,
            'status' => match (true) {
                ! $user->is_active => 'inactive',
                $user->must_change_password => 'pending',
                default => 'active',
            },
        ];
    }
}
