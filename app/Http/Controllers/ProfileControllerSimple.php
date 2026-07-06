<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileControllerSimple extends Controller
{
    /**
     * Show the edit profile form
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Update the user's profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validation rules
        $rules = [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        // Add password rules if trying to change password
        if ($request->filled('currentPassword') || $request->filled('newPassword') || $request->filled('confirmPassword')) {
            $rules['currentPassword'] = 'required';
            $rules['newPassword'] = 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/';
            $rules['confirmPassword'] = 'required|same:newPassword';
        }

        // Custom messages
        $messages = [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 2 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email',
            'email.unique' => 'This email is already taken',
            'currentPassword.required' => 'Current password is required to change password',
            'newPassword.required' => 'New password is required',
            'newPassword.min' => 'Password must be at least 8 characters',
            'newPassword.regex' => 'Password must contain uppercase, lowercase, and number',
            'confirmPassword.required' => 'Please confirm your new password',
            'confirmPassword.same' => 'Passwords do not match'
        ];

        // Validate request
        try {
            $validated = $request->validate($rules, $messages);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }

        // Check current password if changing password
        if ($request->filled('currentPassword')) {
            if (!Hash::check($request->currentPassword, $user->password)) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => [
                        'currentPassword' => ['The current password is incorrect']
                    ]
                ], 422);
            }

            // Update password
            $user->password = Hash::make($request->newPassword);
        }

        // Update user
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!'
        ], 200);
    }
}
