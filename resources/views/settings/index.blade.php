@extends('layouts.dashboard')

@section('title', 'Settings - StudyForge AI')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">Settings</h1>
        <p class="text-gray-600 mt-1">Manage your account preferences and settings</p>
    </div>
    
    <!-- Settings Tabs -->
    <div x-data="{ activeTab: 'profile' }" class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
        <!-- Tab Headers -->
        <div class="flex flex-wrap border-b border-gray-200 bg-gray-50/50">
            <button @click="activeTab = 'profile'" 
                :class="{'border-green-500 text-green-600': activeTab === 'profile'}"
                class="px-6 py-3 text-sm font-medium transition-all border-b-2 border-transparent hover:text-green-600">
                👤 Profile
            </button>
            <button @click="activeTab = 'security'" 
                :class="{'border-green-500 text-green-600': activeTab === 'security'}"
                class="px-6 py-3 text-sm font-medium transition-all border-b-2 border-transparent hover:text-green-600">
                🔒 Security
            </button>
            <button @click="activeTab = 'preferences'" 
                :class="{'border-green-500 text-green-600': activeTab === 'preferences'}"
                class="px-6 py-3 text-sm font-medium transition-all border-b-2 border-transparent hover:text-green-600">
                ⚙️ Preferences
            </button>
            <button @click="activeTab = 'notifications'" 
                :class="{'border-green-500 text-green-600': activeTab === 'notifications'}"
                class="px-6 py-3 text-sm font-medium transition-all border-b-2 border-transparent hover:text-green-600">
                🔔 Notifications
            </button>
            <button @click="activeTab = 'danger'" 
                :class="{'border-red-500 text-red-600': activeTab === 'danger'}"
                class="px-6 py-3 text-sm font-medium transition-all border-b-2 border-transparent hover:text-red-600">
                ⚠️ Danger Zone
            </button>
        </div>
        
        <!-- Tab Content -->
        <div class="p-6">
            <!-- Profile Tab -->
            <div x-show="activeTab === 'profile'" x-cloak>
                <form action="{{ route('settings.profile') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Profile Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                            @error('name')
                                <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                            @error('email')
                                <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Bio (Optional)</label>
                            <textarea name="bio" rows="3" 
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">{{ old('bio', $settings->bio) }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition">
                            Save Profile
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Security Tab -->
            <div x-show="activeTab === 'security'" x-cloak>
                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Change Password</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Current Password</label>
                            <input type="password" name="current_password" required
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                            @error('current_password')
                                <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">New Password</label>
                            <input type="password" name="password" required
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                            @error('password')
                                <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Preferences Tab -->
            <div x-show="activeTab === 'preferences'" x-cloak>
                <form action="{{ route('settings.preferences') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Appearance</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Theme</label>
                            <select name="theme" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="dark" {{ $settings->theme == 'dark' ? 'selected' : '' }}>🌙 Dark</option>
                                <option value="light" {{ $settings->theme == 'light' ? 'selected' : '' }}>☀️ Light</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Accent Color</label>
                            <select name="accent_color" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="purple" {{ $settings->accent_color == 'purple' ? 'selected' : '' }}>💜 Purple</option>
                                <option value="blue" {{ $settings->accent_color == 'blue' ? 'selected' : '' }}>💙 Blue</option>
                                <option value="green" {{ $settings->accent_color == 'green' ? 'selected' : '' }}>💚 Green</option>
                                <option value="pink" {{ $settings->accent_color == 'pink' ? 'selected' : '' }}>💗 Pink</option>
                                <option value="orange" {{ $settings->accent_color == 'orange' ? 'selected' : '' }}>🧡 Orange</option>
                            </select>
                        </div>
                    </div>
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">AI Preferences</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Default Notes Tone</label>
                            <select name="default_notes_tone" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="concise" {{ $settings->default_notes_tone == 'concise' ? 'selected' : '' }}>Concise</option>
                                <option value="academic" {{ $settings->default_notes_tone == 'academic' ? 'selected' : '' }}>Academic</option>
                                <option value="detailed" {{ $settings->default_notes_tone == 'detailed' ? 'selected' : '' }}>Detailed</option>
                                <option value="exam_focused" {{ $settings->default_notes_tone == 'exam_focused' ? 'selected' : '' }}>Exam Focused</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Default Word Count</label>
                            <select name="default_word_count" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="250" {{ $settings->default_word_count == '250' ? 'selected' : '' }}>250 words</option>
                                <option value="500" {{ $settings->default_word_count == '500' ? 'selected' : '' }}>500 words</option>
                                <option value="1000" {{ $settings->default_word_count == '1000' ? 'selected' : '' }}>1000 words</option>
                            </select>
                        </div>
                    </div>
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Productivity Settings</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Pomodoro Focus Minutes</label>
                            <select name="pomodoro_focus_minutes" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="25" {{ $settings->pomodoro_focus_minutes == 25 ? 'selected' : '' }}>25 minutes</option>
                                <option value="45" {{ $settings->pomodoro_focus_minutes == 45 ? 'selected' : '' }}>45 minutes</option>
                                <option value="60" {{ $settings->pomodoro_focus_minutes == 60 ? 'selected' : '' }}>60 minutes</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Daily Study Goal (minutes)</label>
                            <input type="number" name="daily_study_goal" value="{{ $settings->daily_study_goal }}" min="15" max="480"
                                class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Short Break Duration</label>
                            <select name="pomodoro_short_break" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="5" {{ $settings->pomodoro_short_break == 5 ? 'selected' : '' }}>5 minutes</option>
                                <option value="10" {{ $settings->pomodoro_short_break == 10 ? 'selected' : '' }}>10 minutes</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Long Break Duration</label>
                            <select name="pomodoro_long_break" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                                <option value="15" {{ $settings->pomodoro_long_break == 15 ? 'selected' : '' }}>15 minutes</option>
                                <option value="20" {{ $settings->pomodoro_long_break == 20 ? 'selected' : '' }}>20 minutes</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition">
                            Save Preferences
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Notifications Tab -->
            <div x-show="activeTab === 'notifications'" x-cloak>
                <form action="{{ route('settings.notifications') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Notification Settings</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer border border-gray-200">
                            <div>
                                <p class="text-gray-900 font-medium">Email Notifications</p>
                                <p class="text-sm text-gray-500">Receive updates via email</p>
                            </div>
                            <input type="checkbox" name="email_notifications" value="1" class="toggle-switch" {{ $settings->email_notifications ? 'checked' : '' }}>
                        </label>
                        
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer border border-gray-200">
                            <div>
                                <p class="text-gray-900 font-medium">Study Reminders</p>
                                <p class="text-sm text-gray-500">Get daily study reminders</p>
                            </div>
                            <input type="checkbox" name="study_reminders" value="1" class="toggle-switch" {{ $settings->study_reminders ? 'checked' : '' }}>
                        </label>
                        
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer border border-gray-200">
                            <div>
                                <p class="text-gray-900 font-medium">AI Completion Alerts</p>
                                <p class="text-sm text-gray-500">Get notified when AI tasks complete</p>
                            </div>
                            <input type="checkbox" name="ai_completion_alerts" value="1" class="toggle-switch" {{ $settings->ai_completion_alerts ? 'checked' : '' }}>
                        </label>
                        
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer border border-gray-200">
                            <div>
                                <p class="text-gray-900 font-medium">Quiz Reminders</p>
                                <p class="text-sm text-gray-500">Reminders for pending quizzes</p>
                            </div>
                            <input type="checkbox" name="quiz_reminders" value="1" class="toggle-switch" {{ $settings->quiz_reminders ? 'checked' : '' }}>
                        </label>
                        
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg cursor-pointer border border-gray-200">
                            <div>
                                <p class="text-gray-900 font-medium">Flashcard Reminders</p>
                                <p class="text-sm text-gray-500">Get reminded for flashcard reviews</p>
                            </div>
                            <input type="checkbox" name="flashcard_reminders" value="1" class="toggle-switch" {{ $settings->flashcard_reminders ? 'checked' : '' }}>
                        </label>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition">
                            Save Notification Settings
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Danger Zone Tab -->
            <div x-show="activeTab === 'danger'" x-cloak>
                <div class="border border-red-200 rounded-xl p-6 bg-red-50">
                    <h2 class="text-xl font-bold text-red-600 mb-4">⚠️ Danger Zone</h2>
                    <p class="text-gray-600 mb-6">Once you delete your account, there is no going back. Please be certain.</p>
                    
                    <form action="{{ route('settings.account') }}" method="POST" onsubmit="return confirm('Are you absolutely sure? This action cannot be undone!')">
                        @csrf
                        @method('DELETE')
                        
                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-2">Confirm Password</label>
                                <input type="password" name="confirm_password" required
                                    class="w-full px-4 py-2 bg-gray-50 border border-red-200 rounded-lg text-gray-900 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all">
                                @error('confirm_password')
                                    <p class="mt-1 text-red-600 text-sm">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="checkbox" name="confirm_delete" value="1" required class="w-4 h-4 text-red-600 focus:ring-red-500">
                                <span class="text-gray-600 text-sm">I understand that this action is permanent and cannot be undone.</span>
                            </label>
                        </div>
                        
                        <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                            Delete My Account Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    
    /* Toggle Switch Styling for Light Theme */
    .toggle-switch {
        appearance: none;
        width: 50px;
        height: 26px;
        background: #e2e8f0;
        border-radius: 13px;
        position: relative;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .toggle-switch:checked {
        background: #22c55e;
    }
    
    .toggle-switch::before {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        background: white;
        border-radius: 50%;
        top: 2px;
        left: 3px;
        transition: all 0.3s;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }
    
    .toggle-switch:checked::before {
        transform: translateX(22px);
    }
</style>
@endsection