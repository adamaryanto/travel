<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->orderBy('id')->get();

        $inquiryCounts = Inquiry::query()
            ->selectRaw('email, count(*) as total')
            ->groupBy('email')
            ->pluck('total', 'email');

        return view('admin.users.index', compact('users', 'inquiryCounts'));
    }

    public function edit(User $user)
    {
        if (! $this->isEditable($user)) {
            return redirect()->route('admin.users.index');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (! $this->isEditable($user)) {
            return redirect()->route('admin.users.index');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diubah.');
    }

    public function toggleBlock(User $user)
    {
        if (! $this->isEditable($user)) {
            return redirect()->route('admin.users.index');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return redirect()->route('admin.users.index')
            ->with('success', $user->is_active ? 'User dibuka blokirnya.' : 'User berhasil diblokir.');
    }

    public function destroy(User $user)
    {
        if (! $this->isEditable($user)) {
            return redirect()->route('admin.users.index');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    protected function isEditable(User $user): bool
    {
        if ($user->isAdmin()) {
            return false;
        }

        return true;
    }
}
