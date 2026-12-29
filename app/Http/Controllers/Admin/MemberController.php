<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $members = User::where('role', 'member')
            ->when($search, function ($query, $search) {
                return $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('member_id', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalMember = User::where('role', 'member')->count();
        $aktifMember = User::where('role', 'member')->where('membership_status', 'Aktif')->count();
        $pendingMember = User::where('role', 'member')->where('membership_status', 'Pending')->count();

        return view('admin.members.index', [
            'members' => $members,
            'totalMember' => $totalMember,
            'aktifMember' => $aktifMember,
            'pendingMember' => $pendingMember,
            'search' => $search,
        ]);
    }

    public function activate(User $user): RedirectResponse
    {
        abort_unless($user->role === 'member', 403);

        $months = match ($user->package_type) {
            '1_month' => 1,
            '3_months' => 3,
            '6_months' => 6,
            '12_months', '1_year' => 12,
            default => 6,
        };

        $user->update([
            'membership_status' => 'Aktif',
            'package_type' => $user->package_type ?? '6_months',
            'membership_expires_at' => now()->addMonths($months),
        ]);

        return back()->with('status', "Membership {$user->name} berhasil diaktifkan.");
    }

    public function deactivate(User $user): RedirectResponse
    {
        abort_unless($user->role === 'member', 403);

        $user->update([
            'membership_status' => 'Nonaktif',
            'membership_expires_at' => null,
        ]);

        return back()->with('status', "Membership {$user->name} berhasil dinonaktifkan.");
    }
}