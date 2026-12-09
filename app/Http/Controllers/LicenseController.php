<?php

namespace App\Http\Controllers;

use App\Support\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function show()
    {
        $state = License::state(true);

        if ($state['valid'] && ! request()->boolean('details')) {
            return redirect('/');
        }

        return view('license.activate', [
            'machineId' => License::machineId(),
            'state' => $state,
        ]);
    }

    public function activate(Request $request)
    {
        $request->validate(['license_key' => 'required|string|max:4000']);

        $state = License::activate($request->input('license_key'));

        if (! $state['valid']) {
            return back()->withInput()->withErrors(['license_key' => $state['reason']]);
        }

        return redirect('/')->with('success', 'MobiPOS activated successfully.');
    }
}
