<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display all users with search and filters.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('national_id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (
            $request->filled('role') &&
            in_array($request->role, ['admin', 'employee', 'citizen'], true)
        ) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $statistics = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'employees' => User::where('role', 'employee')->count(),
            'citizens' => User::where('role', 'citizen')->count(),
        ];

        $users = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'statistics'));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a new admin or employee.
     * Citizen accounts are created through FamilyController.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'national_id' => [
                'required',
                'string',
                'max:20',
                'unique:users,national_id',
            ],
            'full_name' => [
                'required',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'employee']),
            ],
        ], [
            'role.in' => 'حسابات المواطنين يتم إنشاؤها من خلال إدارة العائلات.',
        ]);

        User::create([
            'national_id' => $validated['national_id'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => true,
            'must_change_password' => false,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم إنشاء حساب المستخدم بنجاح.');
    }

    /**
     * Show edit user form.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update user information.
     */
    public function update(Request $request, User $user)
    {
        // Citizen identity and name are managed through FamilyController.
        if ($user->role === 'citizen') {
            $validated = $request->validate([
                'phone' => [
                    'nullable',
                    'string',
                    'max:20',
                ],
            ]);

            $user->update([
                'phone' => $validated['phone'] ?? null,
            ]);

            return redirect()
                ->route('users.index')
                ->with(
                    'success',
                    'تم تحديث رقم هاتف المواطن. لتعديل اسمه أو رقم هويته استخدم إدارة العائلات.'
                );
        }

        // Admin and employee accounts.
        $validated = $request->validate([
            'national_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'national_id')->ignore($user->id),
            ],
            'full_name' => [
                'required',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'employee']),
            ],
        ]);

        $user->update([
            'national_id' => $validated['national_id'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * Activate or deactivate a user.
     */
    public function toggleStatus(User $user)
    {
        if ((int) $user->getKey() === (int) Auth::id()) {
            return back()->with(
                'error',
                'لا يمكنك تعطيل حسابك الحالي.'
            );
        }

        // Check family status before activating a citizen account.
        if ($user->role === 'citizen' && !$user->is_active) {

            $hasActiveFamily = Family::where(
                'head_national_id',
                $user->national_id
            )
                ->where('status', 'active')
                ->exists();

            if (!$hasActiveFamily) {
                return back()->with(
                    'error',
                    'لا يمكن تفعيل حساب المواطن؛ لا توجد عائلة نشطة مرتبطة بهذا الحساب.'
                );
            }
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $message = $user->is_active
            ? 'تم تفعيل الحساب بنجاح.'
            : 'تم تعطيل الحساب بنجاح.';

        return back()->with('success', $message);
    }

    /**
     * Reset user password.
     */
    public function updatePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $data = [
            'password' => $validated['password'],
            'remember_token' => Str::random(60),
        ];

        // Force citizens to change their password after an admin reset.
        if ($user->role === 'citizen') {
            $data['must_change_password'] = true;
        }

        $user->update($data);

        return back()->with(
            'success',
            $user->role === 'citizen'
                ? 'تم إعادة تعيين كلمة المرور. يجب على المواطن تغييرها عند تسجيل الدخول التالي.'
                : 'تم تغيير كلمة المرور بنجاح.'
        );
    }
}
