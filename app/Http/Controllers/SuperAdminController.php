<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Fitur khusus super admin: kelola pengguna & riwayat login. */
class SuperAdminController extends Controller
{
    public function users(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->orderBy('role')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('super_admin.users.index', ['users' => $users, 'search' => $search]);
    }

    public function createUser()
    {
        return view('super_admin.users.form', ['user' => new User(['role' => User::ROLE_PENGGUNA])]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        User::create($data);

        return redirect()->route('superadmin.users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('super_admin.users.form', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        if ($user->isSuperAdmin() && $data['role'] !== User::ROLE_SUPER_ADMIN && $this->isLastSuperAdmin($user)) {
            return back()->withInput()->withErrors(['role' => 'Tidak bisa mengubah role: ini satu-satunya Super Admin.']);
        }

        if (blank($data['password'])) {
            unset($data['password']);   // kosong = password tidak diubah
        }

        $user->update($data);

        return redirect()->route('superadmin.users.index')->with('success', 'Data pengguna diperbarui.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'Tidak bisa menghapus satu-satunya Super Admin.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    public function loginHistory(Request $request)
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $histories = LoginHistory::with('user')
            ->when(array_key_exists($status, LoginHistory::STATUS_LABELS), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where('email', 'like', '%' . addcslashes($search, '%_\\') . '%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('super_admin.login-history', [
            'histories' => $histories,
            'status' => $status,
            'search' => $search,
        ]);
    }

    private function isLastSuperAdmin(User $user): bool
    {
        return User::where('role', User::ROLE_SUPER_ADMIN)->where('id', '!=', $user->id)->doesntExist();
    }
}
