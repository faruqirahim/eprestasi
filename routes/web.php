<?php

use App\Http\Controllers\SuratRasmiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/portal-simulasi', function () {
    return view('portal_simulasi');
});

Route::middleware('auth')->prefix('admin/cetak')->name('cetak.')->group(function () {
    Route::get('/surat-lnpt/{markah}', [SuratRasmiController::class, 'suratLnpt'])->name('surat-lnpt');
    Route::get('/surat-apc/{markah}', [SuratRasmiController::class, 'suratApc'])->name('surat-apc');
    Route::get('/sijil-apc/{markah}', [SuratRasmiController::class, 'sijilApc'])->name('sijil-apc');
    Route::get('/surat-pgt/{markah}', [SuratRasmiController::class, 'suratPgt'])->name('surat-pgt');
});

Route::post('/admin/login', function (Request $request) {
    $login = trim($request->input('login') ?? $request->input('data.login') ?? '');
    $password = $request->input('password') ?? $request->input('data.password') ?? '';
    $remember = (bool) ($request->input('remember') ?? $request->input('data.remember') ?? false);

    if ($login && $password) {
        $type = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$type => $login, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }
    }

    return redirect('/admin/login')->withErrors([
        'login' => 'Katanama/Emel atau kata laluan tidak sah.',
    ]);
});
