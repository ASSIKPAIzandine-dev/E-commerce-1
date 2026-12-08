<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.index');
        }

        return view('auth.register');
    }

    public function store(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->lower()->toString(),
            'phone' => $request->input('phone'),
            'password' => $request->string('password')->toString(),
            'is_admin' => false,
        ]);

        Auth::login($user, true);

        $request->session()->regenerate();

        $message = 'Bienvenue chez E-Commerce, '.$user->name.' !';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('account.index'),
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('account.index')
            ->with('success', $message);
    }
}
