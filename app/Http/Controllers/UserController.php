<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function admin()
    {
        $users = User::where('role', 'admin')->get();
        return view('admin.users.admin', compact('users'));
    }

    public function staff()
    {
        $users = User::where('role', 'staff')->get();
        return view('admin.users.staff', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => '',
            'role' => $request->role
        ]);

        $password = substr($request->email, 0, 4) . $user->id;

        $user->password = bcrypt($password);
        $user->saveQuietly();

        return redirect('/admin/users/' . $request->role)
            ->with('success', 'Akun berhasil dibuat. Password: ' . $password);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => strtolower($request->role)
        ];

        if ($request->new_password) {
            $data['password'] = bcrypt($request->new_password);
        }

        $user->update($data);

        return redirect('/admin/users/' . $user->role)
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $role = $user->role;


        if (
            strtolower($user->name) === 'admin wikrama' ||
            strtolower($user->name) === 'staff wikrama'
        ) {
            return redirect('/admin/users/' . $role)
                ->with('error', 'Akun utama tidak boleh dihapus!');
        }

    $user->delete();

    return redirect('/admin/users/' . $role)
        ->with('success', 'User berhasil dihapus');
}

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        $password = substr($user->email, 0, 4) . $user->id;

        $user->update([
            'password' => bcrypt($password)
        ]);

        return redirect('/admin/users/staff')
            ->with('success', 'Password baru: ' . $password);
    }

    public function export($role)
    {
        $users = User::where('role', $role)->get();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename={$role}-accounts.xls");

        echo "Name\tEmail\tPassword\n";

        foreach ($users as $user) {
            echo $user->name . "\t";
            echo $user->email . "\t";

            if ($user->created_at == $user->updated_at) {
                echo substr($user->email, 0, 4) . $user->id;
            } else {
                echo "This account already edited the password";
            }

            echo "\n";
        }

        exit;
    }
}