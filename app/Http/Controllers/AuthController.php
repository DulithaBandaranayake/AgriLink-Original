<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\KycDocument;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:farmer,buyer',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'language_preference' => 'required|in:en,si,ta',
            // For buyers require a general KYC document; for farmers require ID + proof of address
            // Align server-side file limits with client-side checks:
            // profile_photo: 5 MB (5120 KB)
            // kyc/id/proof/farm_ownership: 20 MB (20480 KB)
            'kyc' => $request->role === 'buyer' ? 'required|file|mimes:jpg,jpeg,png,pdf|max:20480' : 'nullable',
            'id_document' => $request->role === 'farmer' ? 'required|file|mimes:jpg,jpeg,png,pdf|max:20480' : 'nullable',
            'proof_of_address' => $request->role === 'farmer' ? 'required|file|mimes:jpg,jpeg,png,pdf|max:20480' : 'nullable',
            'farm_ownership' => $request->role === 'farmer' ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480' : 'nullable',
            'profile_photo' => 'nullable|image|max:5120',
        ], [
            'id_document.required' => 'ID document is required for farmer registration.',
            'proof_of_address.required' => 'Proof of address is required for farmer registration.',
            'kyc.required' => 'KYC document is required for buyer registration.',
        ]);

        // Create user -- set kyc_status to pending when KYC is required for manual verification
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'language_preference' => $validated['language_preference'],
            'kyc_status' => 'pending',
        ]);

        // Handle optional profile photo
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profiles', 'public');
            $user->profile_photo = $photoPath;
            $user->save();
        }

        // Handle KYC documents for buyers and farmers
        if ($validated['role'] === 'buyer') {
            // buyer uploads a single KYC document
            $kycPath = $request->file('kyc')->store('kyc_documents', 'public');

            KycDocument::create([
                'user_id' => $user->id,
                'kyc_document_path' => $kycPath,
                'status' => 'pending',
            ]);
        }

        if ($validated['role'] === 'farmer') {
            $idDocumentPath = $request->file('id_document')->store('kyc_documents', 'public');
            $proofOfAddressPath = $request->file('proof_of_address')->store('kyc_documents', 'public');
            $farmOwnershipPath = $request->file('farm_ownership') ?
                $request->file('farm_ownership')->store('kyc_documents', 'public') : null;

            KycDocument::create([
                'user_id' => $user->id,
                'id_document_path' => $idDocumentPath,
                'proof_of_address_path' => $proofOfAddressPath,
                'farm_ownership_path' => $farmOwnershipPath,
                'status' => 'pending',
            ]);
        }

        // Redirect to login with success message
        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on user role
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isFarmer()) {
                return redirect()->route('farmer.dashboard');
            } else {
                return redirect()->route('buyer.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
    Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Password reset link request form
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    // Send reset link
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status == Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }

    // Show reset form
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Handle reset
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();

                Auth::login($user);
            }
        );

        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }
}