<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
// Tambahkan 3 baris di bawah ini
use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;

class AuthController extends Controller
{
    public function landing()
    {
        return view('pages.landing');
    }

    public function login(Request $request)
    {
        if (!$request->email || !$request->password) {
            return back()->with('error', 'Email dan password harus diisi');
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return back()->with('error', 'Gagal login, silahkan cek dan coba login lagi!');
        }

        session([
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => $user->role
        ]);

        return redirect('/dashboard')->with('success', 'Login berhasil');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    // Method dashboard yang sudah diupdate
    public function dashboard(Request $request)
    {
        if (!session('role')) {
            return redirect('/');
        }

        // --- TAMBAHAN DATA UNTUK STATISTIK ---
        $stats = [
            'categories' => Category::count(),
            'items'      => Item::count(),
            'users'      => User::count(),
            'lendings'   => Lending::count(),
        ];

        // --- TAMBAHAN DATA LENDING DENGAN FILTER ---
        $query = Lending::with('item')->latest();

        // Filter berdasarkan dropdown (today, week, month)
        if ($request->filter) {
            if ($request->filter == 'today') $query->whereDate('date', now());
            if ($request->filter == 'week')  $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
            if ($request->filter == 'month') $query->whereMonth('date', now()->month);
        }

        // Filter input tanggal custom (dari & sampai)
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $lendings = $query->get();

        // Kirim data ke view menggunakan compact
        return view('admin.dashboard', compact('stats', 'lendings'));
    }
}