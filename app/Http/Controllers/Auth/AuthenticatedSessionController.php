<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('pages.auth.login', ['pageConfigs' => $pageConfigs]);
    }

    /**
     * Handle an incoming authentication request.
     */

    public function store(Request $request): JsonResponse | RedirectResponse
    {

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            if (!auth()->user()->is_approved) {
                Auth::logout();
                $request->session()->invalidate();

                if ($request->ajax()) {
                    return response()->json([
                        'status' => false,
                        'code' => 403,
                        'message' => Lang::get('messages.login.unapproved'),
                    ], 403);
                }

                return redirect()->route('login')->withErrors([
                    'email' => Lang::get('messages.login.unapproved'),
                ]);
            }

            if ($request->ajax()) {
                return response()->json([
                    'status' => true,
                    'code' => 200,
                    'message' => Lang::get('messages.login.success'),
                    'redirect_url' => route('dashboard', absolute: false),
                ], 200);
            }

            return redirect()->intended(route('dashboard', absolute: false));
        }

        // dd($request);
        $request->authenticate();

        if (!auth()->user()->is_approved) {
            Auth::logout();
            $request->session()->invalidate();

            if ($request->ajax()) {
                return response()->json([
                    'status' => false,
                    'code' => 403,
                    'message' => Lang::get('messages.login.unapproved'),
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => Lang::get('messages.login.unapproved'),
            ]);
        }


        $request->session()->regenerate();

        Log::info('Logged in user', ['user' => auth()->user()]);


        if ($request->ajax()) {
            return response()->json([
                'status' => true,
                'code' => 200,
                'message' => Lang::get('messages.login.success'),
                'redirect_url' => route('dashboard', absolute: false),
            ], 200);
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    // public function store(LoginRequest $request): JsonResponse | RedirectResponse
    // {
    //     // Skip logging unauthenticated session ID before login

    //     $request->authenticate();

    //     // Now user is authenticated
    //     if (!auth()->user()->is_approved) {
    //         Auth::logout();
    //         $request->session()->invalidate();

    //         if ($request->ajax()) {
    //             return response()->json([
    //                 'status' => false,
    //                 'code' => 403,
    //                 'message' => __('messages.login.unapproved'),
    //             ], 403);
    //         }

    //         return redirect()->route('login')->withErrors([
    //             'email' => __('messages.login.unapproved'),
    //         ]);
    //     }


    //     $oldSessionId = session()->getId();


    //     $request->session()->regenerate();


    //     \DB::table('sessions')->where('id', $oldSessionId)->delete();

    //     // Final login response
    //     if ($request->ajax()) {
    //         return response()->json([
    //             'status' => true,
    //             'code' => 200,
    //             'message' => __('messages.login.success'),
    //             'redirect_url' => route('dashboard', absolute: false),
    //         ], 200);
    //     }

    //     return redirect()->intended(route('dashboard', absolute: false));
    // }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
