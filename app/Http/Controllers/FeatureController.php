<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeatureController extends Controller
{
    public function redirect($feature)
    {
        // Agar user login hai
        if (Auth::check()) {
            // Feature ke mutabiq different pages par redirect
            switch($feature) {
                case 'ai-notes':
                    return redirect()->route('notes.index');
                case 'smart-quizzes':
                    return redirect()->route('quizzes.index');
                case 'study-analytics':
                    return redirect()->route('dashboard'); // Analytics route nahi hai to dashboard
                case 'ai-assistant':
                    return redirect()->route('assistant.index'); // Correct route name
                case 'smart-scheduling':
                    return redirect()->route('study-plans.index'); // Correct route name
                case 'flashcards':
                    return redirect()->route('flashcards.index');
                case 'pomodoro':
                    return redirect()->route('pomodoro.index');
                case 'gpa-tracker':
                    return redirect()->route('gpa.index');
                default:
                    return redirect()->route('dashboard');
            }
        }
        
        // Agar user login nahi hai to login page par redirect kare
        return redirect()->route('login');
    }
}