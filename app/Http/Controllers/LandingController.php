<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Feature cards data
        $features = [
            [
                'icon' => '📝',
                'title' => 'AI Notes Generator',
                'description' => 'Transform your lectures into structured, searchable notes with AI-powered summarization.',
                'gradient' => 'from-purple-500 to-pink-500'
            ],
            [
                'icon' => '❓',
                'title' => 'Quiz Generator',
                'description' => 'Create personalized quizzes from your notes to test your knowledge and retention.',
                'gradient' => 'from-blue-500 to-cyan-500'
            ],
            [
                'icon' => '📅',
                'title' => 'Study Planner',
                'description' => 'AI-optimized study schedules that adapt to your learning pace and deadlines.',
                'gradient' => 'from-green-500 to-emerald-500'
            ],
            [
                'icon' => '⏱️',
                'title' => 'Pomodoro Timer',
                'description' => 'Focus sessions with intelligent break reminders and productivity analytics.',
                'gradient' => 'from-orange-500 to-red-500'
            ],
            [
                'icon' => '🃏',
                'title' => 'Flashcards',
                'description' => 'Smart flashcards that use spaced repetition for maximum retention.',
                'gradient' => 'from-indigo-500 to-purple-500'
            ],
            [
                'icon' => '📊',
                'title' => 'GPA Tracker',
                'description' => 'Monitor your academic progress with predictive GPA analytics.',
                'gradient' => 'from-yellow-500 to-orange-500'
            ],
        ];
        
        // Testimonials data
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'role' => 'Computer Science Student',
                'avatar' => 'SJ',
                'content' => 'StudyForge AI transformed how I study. The AI notes feature alone saved me 10+ hours per week!',
                'rating' => 5
            ],
            [
                'name' => 'Michael Chen',
                'role' => 'Medical Student',
                'avatar' => 'MC',
                'content' => 'The quiz generator is incredibly accurate. It feels like having a personal tutor 24/7.',
                'rating' => 5
            ],
            [
                'name' => 'Emily Rodriguez',
                'role' => 'PhD Candidate',
                'avatar' => 'ER',
                'content' => 'Best investment for my academic career. The AI study planner is revolutionary.',
                'rating' => 5
            ],
        ];
        
        // Pricing plans data
        $pricingPlans = [
            [
                'name' => 'Free',
                'price' => '$0',
                'period' => 'forever',
                'description' => 'Perfect for trying out StudyForge AI',
                'features' => [
                    'AI Notes (10/month)',
                    'Quiz Generation (5/month)',
                    'Basic Study Planner',
                    'Pomodoro Timer',
                    'Community Support'
                ],
                'button_text' => 'Get Started Free',
                'button_class' => 'bg-dark-navy border border-purple-glow/50 text-white hover:bg-purple-glow/20'
            ],
            [
                'name' => 'Pro',
                'price' => '$12',
                'period' => 'per month',
                'description' => 'For serious students who want to excel',
                'features' => [
                    'Unlimited AI Notes',
                    'Unlimited Quiz Generation',
                    'Advanced Study Planner',
                    'All Timer Features',
                    'Smart Flashcards',
                    'GPA Tracker',
                    'Priority Support',
                    'AI Study Assistant'
                ],
                'button_text' => 'Start Pro Trial',
                'button_class' => 'bg-gradient-to-r from-purple-glow to-neon-blue text-white hover:shadow-glow-md',
                'popular' => true
            ],
            [
                'name' => 'Team',
                'price' => '$8',
                'period' => 'per seat/month',
                'description' => 'For study groups and departments',
                'features' => [
                    'Everything in Pro',
                    'Team Collaboration',
                    'Shared Notes Library',
                    'Group Study Sessions',
                    'Admin Dashboard',
                    'API Access',
                    'SLA Support',
                    'Custom Integration'
                ],
                'button_text' => 'Contact Sales',
                'button_class' => 'bg-dark-navy border border-purple-glow/50 text-white hover:bg-purple-glow/20'
            ],
        ];
        
        // Statistics data
        $statistics = [
            ['value' => '10K+', 'label' => 'Active Students', 'icon' => '👨‍🎓'],
            ['value' => '500K+', 'label' => 'Notes Generated', 'icon' => '📝'],
            ['value' => '95%', 'label' => 'Study Accuracy', 'icon' => '🎯'],
            ['value' => '24/7', 'label' => 'AI Assistant', 'icon' => '🤖'],
        ];
        
        return view('landing.index', compact('features', 'testimonials', 'pricingPlans', 'statistics'));
    }
}