<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\Notifications\NotificationService;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $org = auth()->user()->organization;
        $members = $org->users()->get();

        return view('app.settings.index', compact('org', 'members'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Password changed.');
    }

    /** White-label branding — gated on the plan flag. */
    public function updateBranding(Request $request)
    {
        $org = auth()->user()->organization;

        if (! $org->whiteLabelEnabled()) {
            return back()->with('error', 'White-label branding is available on the Agency plan.');
        }

        $data = $request->validate([
            'brand_name'  => ['nullable', 'string', 'max:120'],
            'brand_color' => ['nullable', 'string', 'max:9'],
            'logo'        => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $data['brand_logo'] = $path;
        }

        unset($data['logo']);
        $org->update($data);

        return back()->with('success', 'Branding updated.');
    }

    public function inviteMember(Request $request)
    {
        $org = auth()->user()->organization;

        abort_unless(auth()->user()->role === 'owner', 403);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
        ]);

        $member = User::create([
            'organization_id' => $org->id,
            'name'            => $data['name'],
            'email'           => $data['email'],
            'password'        => $data['password'],
            'role'            => 'member',
        ]);

        app(NotificationService::class)->send('team_invite', [
            'email' => $member->email,
            'phone' => $member->phone,
            'name'  => $member->name,
        ], [
            'name'      => $member->name,
            'inviter'   => auth()->user()->name,
            'workspace' => $org->name,
        ], $org);

        return back()->with('success', 'Team member added. Seats are unlimited on every plan.');
    }

    public function removeMember(User $user)
    {
        abort_unless(auth()->user()->role === 'owner', 403);
        abort_unless($user->organization_id === auth()->user()->organization_id, 403);
        abort_if($user->id === auth()->id(), 403, 'You cannot remove yourself.');

        $user->delete();

        return back()->with('success', 'Member removed.');
    }
}
