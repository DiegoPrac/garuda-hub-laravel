<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login','demo')->name('login');
    Route::redirect('/register','/login')->name('register');
    Route::post('/login', function (Request $request) {
        $role = $request->validate(['role'=>'required|in:klien,developer'])['role'];
        $demo = User::where('role', $role)->where('email', $role.'@example.invalid')->firstOrFail();
        Auth::login($demo);
        $request->session()->regenerate();
        return redirect()->route('projects.index');
    })->middleware('throttle:12,1')->name('login.attempt');
});
