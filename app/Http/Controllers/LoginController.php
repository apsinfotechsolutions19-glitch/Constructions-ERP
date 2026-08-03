<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return back()->with($status === Password::RESET_LINK_SENT ? 'success' : 'error', __($status));
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password.');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->landingUrl($request->user()));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function landingUrl(User $user): string
    {
        $role = $user->role;

        if (! $role) {
            return route('dashboard');
        }

        $activeMenuIds = $role->menus()
            ->where('menus.is_active', true)
            ->pluck('menus.id');

        $menuItem = $role->menuItems()
            ->where('menu_items.is_active', true)
            ->whereIn('menu_items.menu_id', $activeMenuIds)
            ->join('menus', 'menu_items.menu_id', '=', 'menus.id')
            ->where('menus.is_active', true)
            ->orderBy('menus.sort_order')
            ->orderBy('menu_items.sort_order')
            ->select('menu_items.*')
            ->first();

        return $menuItem?->url ?? route('dashboard');
    }
}
