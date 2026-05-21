<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display settings page
     */
    public function index()
    {
        $user = Auth::user();
        $settings = $user->settings;
        
        return view('settings.index', compact('user', 'settings'));
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:500',
        ]);
        
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        
        $user->settings()->update([
            'bio' => $validated['bio'],
        ]);
        
        return redirect()->route('settings.index')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        return redirect()->route('settings.index')
            ->with('success', 'Password updated successfully!');
    }

    /**
     * Update preferences
     */
    public function updatePreferences(Request $request)
    {
        $settings = Auth::user()->settings;
        
        $validated = $request->validate([
            'theme' => 'required|in:dark,light',
            'accent_color' => 'required|in:purple,blue,green,pink,orange',
            'default_notes_tone' => 'required|in:concise,academic,detailed,exam_focused',
            'default_word_count' => 'required|in:250,500,1000',
            'pomodoro_focus_minutes' => 'required|integer|min:1|max:120',
            'pomodoro_short_break' => 'required|integer|min:1|max:30',
            'pomodoro_long_break' => 'required|integer|min:1|max:60',
            'daily_study_goal' => 'required|integer|min:15|max:480',
            'timezone' => 'required|string|max:100',
        ]);
        
        $settings->update($validated);
        
        return redirect()->route('settings.index')
            ->with('success', 'Preferences updated successfully!');
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $settings = Auth::user()->settings;
        
        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'study_reminders' => 'boolean',
            'ai_completion_alerts' => 'boolean',
            'quiz_reminders' => 'boolean',
            'flashcard_reminders' => 'boolean',
        ]);
        
        $settings->update($validated);
        
        return redirect()->route('settings.index')
            ->with('success', 'Notification settings updated!');
    }

    /**
     * Delete user account
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'confirm_password' => 'required|string',
            'confirm_delete' => 'required|accepted',
        ]);
        
        // Verify password
        if (!Hash::check($validated['confirm_password'], $user->password)) {
            return back()->withErrors(['confirm_password' => 'Password is incorrect.']);
        }
        
        // Delete user (all related data will cascade due to foreign keys)
        $user->delete();
        
        // Logout
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }
}