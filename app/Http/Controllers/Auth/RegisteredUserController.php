<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'package' => ['nullable', 'string', 'in:3_months,6_months,1_year'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Menyesuaikan teks paket langganan ke database
        $membershipType = 'GOLD 6 BULAN';
        if ($request->package === '3_months') {
            $membershipType = 'GOLD 3 BULAN';
        } elseif ($request->package === '1_year') {
            $membershipType = 'VIP 1 TAHUN';
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'package_type' => $request->input('package', '6_months'),
            'membership_type' => $membershipType,
            'total_sessions' => 0,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
