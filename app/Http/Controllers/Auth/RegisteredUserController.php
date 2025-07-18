<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('pages.auth.register', ['pageConfigs' => $pageConfigs]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = User::create([
                'name' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_approved' => false,
            ]);

            event(new Registered($user));

            return redirect()
                ->route('login')
                ->with('unapproved', trans('messages.register.unapproved'));
        } catch (Exception $e) {


            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => trans('messages.register.error')]);
        }
    }
}
