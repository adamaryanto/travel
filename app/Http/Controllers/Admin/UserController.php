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

    public function toggleBlock(Request $request, User $user)
    {
        if (! $this->isEditable($user)) {
            return redirect()->route('admin.users.index');
        }

        if ($user->is_active) {
            $validated = $request->validate([
                'block_reason' => ['required', 'string', 'max:500'],
            ]);

            $user->update([
                'is_active' => false,
                'block_reason' => $validated['block_reason'],
                'remember_token' => null,
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil diblokir.');
        }

        $user->update([
            'is_active' => true,
            'block_reason' => null,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User dibuka blokirnya.');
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
