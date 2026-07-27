<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\Notifications\NotificationService;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($data, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Those credentials do not match our records.']);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'This account has been disabled.']);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended($user->isSuperAdmin() ? route('admin.dashboard') : route('dashboard'));
    }

    public function showRegister()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();

        return view('auth.register', compact('plans'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:120'],
            'email'        => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'company'      => ['required', 'string', 'max:150'],
            'password'     => ['required', 'confirmed', Password::min(8)],
            'plan_id'      => ['nullable', 'exists:plans,id'],
        ]);

        $plan = $data['plan_id']
            ? Plan::find($data['plan_id'])
            : Plan::where('slug', 'starter')->first();

        $org = Organization::create([
            'name'               => $data['company'],
            'slug'               => Str::slug($data['company']).'-'.Str::lower(Str::random(5)),
            'plan_id'            => $plan?->id,
            'plan_status'        => 'trialing',
            'trial_ends_at'      => now()->addDays(config('geo.trial_days', 14)),
            'is_agency'          => (bool) ($plan?->is_agency),
            'usage_period_start' => now()->startOfMonth(),
        ]);

        $user = User::create([
            'organization_id' => $org->id,
            'name'            => $data['name'],
            'email'           => $data['email'],
            'phone'           => $data['phone'] ?? null,
            'password'        => $data['password'],
            'role'            => 'owner',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        app(NotificationService::class)->send('welcome', [
            'email' => $user->email,
            'phone' => $user->phone,
            'name'  => $user->name,
        ], [
            'name'       => $user->name,
            'email'      => $user->email,
            'company'    => $org->name,
            'trial_days' => config('geo.trial_days', 14),
        ], $org);

        return redirect()->route('projects.create')
            ->with('success', 'Welcome. Add your first brand to start tracking.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
