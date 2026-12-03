<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staffMembers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OWNER])
            ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('owner.staff.index', compact('staffMembers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OWNER])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Akun staf baru berhasil dibuat.');
    }

    public function update(Request $request, User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone' => ['required', 'string', 'max:25'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OWNER])],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        // Prevent owner from accidentally demoting themselves if they're the only active owner
        if ((int) $staff->id === (int) $request->user()->id && $data['role'] !== User::ROLE_OWNER) {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Pengelola Anda sendiri.');
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $staff->update($payload);

        return back()->with('success', 'Data akun staf "' . $staff->name . '" berhasil diperbarui.');
    }

    public function toggleActive(Request $request, User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        if ((int) $staff->id === (int) $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Pengelola yang sedang Anda gunakan.');
        }

        $staff->update(['is_active' => !$staff->is_active]);

        return back()->with(
            'success',
            'Akses staf "' . $staff->name . '" berhasil ' . ($staff->is_active ? 'diaktifkan kembali.' : 'dinonaktifkan.')
        );
    }
}
