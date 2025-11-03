<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KycDocument;

class KycController extends Controller
{
    public function __construct()
    {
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

        $kycs = KycDocument::with('user')
            ->when($q, fn($query) => $query->whereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")))
            ->orderBy('submitted_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.kyc.index', compact('kycs', 'q'));
    }

    public function show(KycDocument $kyc)
    {
        $kyc->load('user');
        return view('admin.kyc.show', compact('kyc'));
    }

    public function update(Request $request, KycDocument $kyc)
    {
        $request->validate([ 'action' => 'required|in:approve,reject', 'notes' => 'nullable|string' ]);

        if ($request->action === 'approve') {
            $kyc->status = 'approved';
            if ($kyc->user) {
                $kyc->user->kyc_status = 'verified';
                $kyc->user->save();
            }
        } else {
            $kyc->status = 'rejected';
            if ($kyc->user) {
                $kyc->user->kyc_status = 'rejected';
                $kyc->user->save();
            }
        }

        $kyc->admin_notes = $request->notes;
        $kyc->reviewed_at = now();
        $kyc->save();

        return redirect()->route('admin.kyc.show', $kyc)->with('success', 'KYC updated.');
    }
}
