<?php

use Illuminate\Support\Facades\{Route, Auth};
use Illuminate\Http\Request;
use App\Models\{User, Obat};
use App\Http\Controllers\{RiwayatController, ExportController, PasswordController};

Route::redirect('/', '/dashboard');
Route::view('/login', 'login')->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (! Auth::attempt($data)) {
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }
    $request->session()->regenerate();
    return redirect()->route('dashboard');
})->middleware('throttle:5,1');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/profile', [PasswordController::class, 'edit'])->name('profile');
    Route::put('/profile/password', [PasswordController::class, 'update'])->name('password.ganti');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{daftar}', [RiwayatController::class, 'show'])->name('riwayat.show');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/export/{jenis}/{format}', ExportController::class)
        ->whereIn('jenis', ['dokter', 'pasien', 'obat'])
        ->whereIn('format', ['excel', 'pdf'])
        ->name('export');

    Route::get('/admin/{jenis}', function (string $jenis) {
        $data = $jenis === 'obat' ? Obat::all() : User::where('role', $jenis)->get();
        return view('admin', compact('jenis', 'data'));
    })->whereIn('jenis', ['dokter', 'pasien', 'obat'])->name('admin');
});