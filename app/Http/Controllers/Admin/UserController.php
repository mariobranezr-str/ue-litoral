<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\CourseSubject;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use App\Services\AccountService;
use App\Services\CourseService;
use App\Services\EnrollmentService;
use App\Support\Format;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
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
            ->when($filters['search'] ?? null, User::search(...))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => match ($status) {
                'active' => $query->where('is_active', true)->where('must_change_password', false),
                'pending' => $query->where('is_active', true)->where('must_change_password', true),
                'inactive' => $query->where('is_active', false),
                'unenrolled' => $query->whereIn('id', Student::unenrolled()->select('user_id')),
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

    public function create(Request $request, CourseService $courses): Response
    {
        $roles = $request->user()->role()?->manageableRoles() ?? [];
        $role = Role::tryFrom((string) $request->string('role'));

        return Inertia::render('admin/users/create', [
            'roles' => $roles,
            'initialRole' => in_array($role, $roles, true) ? $role : Role::Student,
            'courses' => $courses->options(SchoolYear::active()),
        ]);
    }

    public function store(UserRequest $request, AccountService $accounts, EnrollmentService $enrollments): RedirectResponse
    {
        /** @var Role $role */
        $role = $request->role();

        // Si el curso está lleno, tampoco se crea la cuenta.
        [$user, $password] = DB::transaction(function () use ($role, $request, $accounts, $enrollments) {
            [$user, $password] = $accounts->create($role, $request->validated());

            if ($request->filled('course_id') && $user->student) {
                $enrollments->enroll($user->student, $request->integer('course_id'), $request->user());
            }

            return [$user, $password];
        });

        Inertia::flash('credentials', ['name' => $user->name, 'username' => $user->username, 'password' => $password]);

        return to_route('admin.users.edit', $user);
    }

    public function edit(User $user, CourseService $courses): Response
    {
        $enrollment = $user->student?->currentEnrollment();

        return Inertia::render('admin/users/edit', [
            'account' => [
                ...$this->summary($user),
                'email' => $user->email,
                'last_login' => Format::dateTime($user->last_login_at),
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
            'studentId' => $user->student?->id,
            'enrollment' => $enrollment === null ? null : [
                'id' => $enrollment->id,
                'course_id' => $enrollment->course_id,
                'status' => $enrollment->status,
                'enrolled_on' => Format::date($enrollment->enrolled_on),
                'credentials_delivered' => $enrollment->credentials_delivered_at !== null,
            ],
            'courses' => $user->student ? $courses->options(SchoolYear::active()) : [],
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
