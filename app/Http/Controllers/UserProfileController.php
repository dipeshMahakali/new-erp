<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\AjaxResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function index()
    {
        // $user_details = UserProfile::latest()->first();
        $user_details = UserProfile::where('user_id', Auth::user()->id)->latest()->first();
        return response()->json(['user_details' => $user_details]);
    }
    // Load Modal to Add User Details
    public function create(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
        return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
        'title'     => __('titles.user_profile.add'),
        'data'      => null,
        'form_mode' => 'create',
        ];
        return AjaxResponse::success(__('messages.modal.load_success'), [
        'html' => view('_partials._modals.master.modal-user-profile', compact('modalData'))->render(),
        ]);
    }

    /** Store */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
        'full_name' => 'required|string|max:50',
        'address' => 'required|string|max:125',
        'phone_number' => 'required|numeric|min:10',
        'joining_date' => 'nullable|date',
        'date_of_birth' => 'nullable|date',
        'gender' => 'required|string',
        'profile_picture' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);
        // dd('Validation Round Cleared..');
        $imagePath = $request->file('profile_picture')->store('images', 'public');
        UserProfile::create([
        'user_id' => $request->user_id,
        'full_name' => $request->full_name,
        'address' => $request->address,
        'phone_number' => $request->phone_number,
        'joining_date' => $request->joining_date,
        'date_of_birth' => $request->date_of_birth,
        'gender' => $request->gender,
        'profile_picture' => $imagePath
        ]);
        // return redirect('pages/profile-user')->with('success', 'Profile Details Added Successfully.');
        return AjaxResponse::success(__('messages.user_profile.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id): JsonResponse
    {
        // dd($id);
        $data_to_edit = UserProfile::findOrFail($id);
        // dd($data_to_edit->toArray());
        if (!$request->ajax()) {
        return AjaxResponse::error(__('messages.request.type'));
        }

        $modalData = [
        'title'     => __('titles.user_profile.edit'),
        'data'      => $data_to_edit,
        'form_mode' => 'edit',
        ];
        return AjaxResponse::success(__('messages.modal.load_success'), [
        'html' => view('_partials._modals.master.modal-user-profile', compact('modalData'))->render(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($id);
        // dd($request->all());
        $request->validate([
        'full_name' => 'required|string|max:50',
        'address' => 'required|string|max:125',
        'phone_number' => 'required|numeric',
        // 'joining_date' => 'nullable|date',
        'date_of_birth' => 'nullable|date',
        'gender' => 'required|string',
        'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'new_password' => 'nullable|string|max:125'
        ]);
        // dd('Validation Round Cleared..');
        $imagePath = UserProfile::find($id)->profile_picture; // default to existing image
        if ($request->hasFile('profile_picture')) {
        $imagePath = $request->file('profile_picture')->store('images', 'public');
        }
        $update_data = UserProfile::find($id);
        $update_data->full_name = $request->full_name;
        $update_data->address = $request->address;
        $update_data->phone_number = $request->phone_number;
        // $update_data->joining_date = $request->joining_date;
        $update_data->date_of_birth = $request->date_of_birth;
        $update_data->gender = $request->gender;
        $update_data->profile_picture = $imagePath;
        $update_data->save();
        if ($request->new_password) {
        // dd($request->new_password);
        $userUpd = User::find(Auth::user()->id);
        // dd($userUpd);
        $userUpd->password = Hash::make($request->new_password);
        $userUpd->save();
        }
        return AjaxResponse::success(__('messages.user_profile.updated'));
    }
    // public function checkPassword(Request $request)
    // {
    // if (!Hash::check($request->current_password, Auth::user()->password)) {
    //     return AjaxResponse::error('Current password does not match.');
    // }
    // return AjaxResponse::success('Password matched successfully.');
    public function checkPassword(Request $request)
    {
        $maxAttempts = 3;
        $lockoutTime = 60; // seconds
        $userId = Auth::id();

        $attemptsKey = "password_check_attempts_{$userId}";
        $lockoutKey  = "password_lockout_until_{$userId}";

        $attempts = session($attemptsKey, 0);
        $lockoutUntil = session($lockoutKey);

        // If user is locked out
        if ($lockoutUntil && now()->lt($lockoutUntil)) {
        $remaining = now()->diffInSeconds($lockoutUntil);
        return AjaxResponse::error(
            "Too many invalid attempts. Please try again after {$remaining} seconds.",
            ['lockoutRemaining' => $remaining]
        );
        }

        // Wrong password
        if (!Hash::check($request->current_password, Auth::user()->password)) {
        $attempts++;
        session([$attemptsKey => $attempts]);

        // If exceeded max attempts
        if ($attempts >= $maxAttempts) {
            $lockoutUntil = now()->addSeconds($lockoutTime);
            session([
            $lockoutKey => $lockoutUntil,
            $attemptsKey => 0 // reset attempts for next cycle
            ]);

            return AjaxResponse::error(
            "Too many invalid attempts. Please try again after {$lockoutTime} seconds.",
            ['lockoutRemaining' => $lockoutTime]
            );
        }

        $remaining = $maxAttempts - $attempts;
        return AjaxResponse::error(
            "Current password does not match. You have {$remaining} attempts remaining.",
            ['attemptsRemaining' => $remaining]
        );
        }

        // Success → reset session values
        session()->forget([$attemptsKey, $lockoutKey]);

        return AjaxResponse::success("Password matched successfully.");
    }
    public function destroy(string $id)
    {
        //
    }
}
