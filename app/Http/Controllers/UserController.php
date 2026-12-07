<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function nonAdminRoles()
    {
        return Role::where('nama', '!=', 'admin')->pluck('label', 'id');
    }

    private function isAdmin(User $user): bool
    {
        return $user->role?->nama === 'admin';
    }

    public function index()
    {
        return view('user.index', ['data' => User::with('role')->orderBy('name')->paginate(10)]);
    }

    public function create()
    {
        return view('user.create', ['roles' => $this->nonAdminRoles()]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->email))]);
        $adminRoleId = Role::where('nama', 'admin')->value('id');

        $v = $request->validate([
            'name'     => 'required|string|min:3|max:100',
            'email'    => ['required', 'email', 'max:100', 'unique:users,email'],
            'role_id'  => ['required', 'exists:roles,id', Rule::notIn([$adminRoleId])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'role_id.not_in' => 'Role Admin hanya boleh ada 1 dan tidak dapat ditambahkan.',
            'email.unique'   => 'Email ini sudah dipakai akun lain.',
        ]);

        User::create($v);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if ($this->isAdmin($user)) {
            return redirect()->route('user.index')->with('error', 'Akun Admin utama tidak dapat diubah.');
        }

        return view('user.edit', ['user' => $user, 'roles' => $this->nonAdminRoles()]);
    }

    public function update(Request $request, User $user)
    {
        if ($this->isAdmin($user)) {
            return redirect()->route('user.index')->with('error', 'Akun Admin utama tidak dapat diubah.');
        }

        $request->merge(['email' => strtolower(trim((string) $request->email))]);
        $adminRoleId = Role::where('nama', 'admin')->value('id');

        $v = $request->validate([
            'name'     => 'required|string|min:3|max:100',
            'email'    => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id'  => ['required', 'exists:roles,id', Rule::notIn([$adminRoleId])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'role_id.not_in' => 'Role Admin tidak dapat diberikan ke pengguna lain.',
            'email.unique'   => 'Email ini sudah dipakai akun lain.',
        ]);

        if (empty($v['password'])) {
            unset($v['password']);
        }

        $user->update($v);

        return redirect()->route('user.index')->with('success', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($this->isAdmin($user)) {
            return back()->with('error', 'Akun Admin utama tidak dapat dihapus.');
        }

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
