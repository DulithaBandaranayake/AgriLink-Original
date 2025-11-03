<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\KycDocument;

class UserManagementController extends Controller
{
    public function __construct()
    {
        // basic admin guard (controller-level)
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (! auth()->user() || ! auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $role = $request->query('role');

        $users = User::query()
            ->when($q, fn($query) => $query->where(fn($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($role, fn($query) => $query->where('role', $role))
            ->with('kycDocument')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function show(User $user)
    {
        $user->load('kycDocument');
        return view('admin.users.show', compact('user'));
    }

    public function updateKyc(Request $request, User $user)
    {
        $request->validate(['action' => 'required|in:approve,reject', 'notes' => 'nullable|string']);

        $doc = $user->kycDocument;
        if (! $doc) {
            return back()->with('error', 'No KYC document found for this user.');
        }

        if ($request->action === 'approve') {
            $doc->status = 'approved';
            $user->kyc_status = 'verified';
        } else {
            $doc->status = 'rejected';
            $user->kyc_status = 'rejected';
        }

        $doc->admin_notes = $request->notes;
        $doc->reviewed_at = now();
        $doc->save();
        $user->save();

        return redirect()->route('admin.users.show', $user)->with('success', 'KYC updated.');
    }

    public function changeRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:farmer,buyer,admin']);
        $user->role = $request->role;
        $user->save();
        return back()->with('success', 'User role updated.');
    }
}
