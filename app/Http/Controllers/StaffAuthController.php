<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Privilege;
use App\Support\StoreNavigation;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.staff-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string',
        ]);

        $staff = Staff::where('email', $request->email)
                      ->where('otp', $request->otp)
                      ->first();

        if (!$staff) {
            return back()->withErrors(['email' => 'Invalid email or OTP'])->withInput();
        }

        if ($staff->status !== 'active') {
            return back()->withErrors(['email' => 'Your account is inactive. Please contact the administrator.'])->withInput();
        }

        // Work out the first section this staff can actually open (in sidebar
        // order). If none is assigned, don't log them in to a dead end.
        $landingRoute = $this->firstAccessibleRoute($staff);

        if (!$landingRoute) {
            return back()->withErrors([
                'email' => 'Aapke account ko abhi koi section assign nahi hai. Store owner se raabta karein.',
            ])->withInput();
        }

        // Keep the OTP reusable (offline access code). The admin can rotate it
        // any time from the Staff Management screen. Only mark the staff online.
        $staff->is_online = true;
        $staff->save();

        // Log in as the Shop Owner
        Auth::loginUsingId($staff->user_id);

        // Store staff_id in session
        session()->put('staff_id', $staff->id);

        return redirect()->route($landingRoute)
            ->with('success', 'Logged in successfully as ' . $staff->name);
    }

    /**
     * The first navigation route this staff is allowed to open, following the
     * same order as the sidebar. Staff who have no Dashboard access land on
     * their first granted page (POS, Sales History, etc.) instead of a 403.
     */
    private function firstAccessibleRoute(Staff $staff): ?string
    {
        $ids = array_filter(explode(',', (string) $staff->privileges), fn ($v) => $v !== '');

        if (empty($ids)) {
            return null;
        }

        $allowedRoutes = Privilege::whereIn('id', $ids)->pluck('route_name')->all();

        $owner = \App\Models\User::find($staff->user_id);
        $businessType = optional(optional($owner)->storeSetting)->business_type;

        foreach (StoreNavigation::forBusinessType($businessType) as $item) {
            if (in_array($item['route'], $allowedRoutes, true)) {
                return $item['route'];
            }
        }

        return null;
    }

    public function logout(Request $request)
    {
        if (session()->has('staff_id')) {
            $staff = Staff::find(session('staff_id'));
            if ($staff) {
                $staff->is_online = false;
                $staff->save();
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}
