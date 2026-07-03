<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $this->createDefaultCategories($user);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', '¡Bienvenido/a, ' . $user->name . '!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function createDefaultCategories(User $user): void
    {
        $defaults = [
            ['name' => 'Salario', 'type' => 'income', 'color' => '#22c55e', 'icon' => 'wallet'],
            ['name' => 'Freelance', 'type' => 'income', 'color' => '#10b981', 'icon' => 'briefcase'],
            ['name' => 'Inversiones', 'type' => 'income', 'color' => '#14b8a6', 'icon' => 'trending-up'],
            ['name' => 'Comida', 'type' => 'expense', 'color' => '#ef4444', 'icon' => 'utensils'],
            ['name' => 'Transporte', 'type' => 'expense', 'color' => '#f97316', 'icon' => 'car'],
            ['name' => 'Vivienda', 'type' => 'expense', 'color' => '#8b5cf6', 'icon' => 'home'],
            ['name' => 'Ocio', 'type' => 'expense', 'color' => '#ec4899', 'icon' => 'gamepad'],
            ['name' => 'Salud', 'type' => 'expense', 'color' => '#06b6d4', 'icon' => 'heart'],
            ['name' => 'Servicios', 'type' => 'expense', 'color' => '#eab308', 'icon' => 'bolt'],
            ['name' => 'Otros', 'type' => 'expense', 'color' => '#64748b', 'icon' => 'tag'],
        ];

        foreach ($defaults as $category) {
            $user->categories()->create($category);
        }
    }
}
