<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.index');
        }

        return view('auth.login');
    }

    public function store(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $fallback = $request->user()->isAdmin()
            ? route('admin.dashboard')
            : route('account.index');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => redirect()->intended($fallback)->getTargetUrl(),
                'message' => 'Bienvenue, '.$request->user()->name.' !',
            ]);
        }

        return redirect()->intended($fallback);
    }

    public function destroy(Request $request): JsonResponse|RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('home'),
                'message' => 'Vous êtes déconnecté.',
            ]);
        }

        return redirect()->route('home')->with('success', 'Vous êtes déconnecté.');
    }
}
