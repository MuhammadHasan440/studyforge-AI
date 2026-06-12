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
        'title' => 'AI-Powered Notes',
        'slug' => 'ai-notes',  // Add this
        'description' => 'Generate comprehensive notes from any topic with smart summarization and key point extraction.'
    ],
    [
        'icon' => '🎯',
        'title' => 'Smart Quizzes',
        'slug' => 'smart-quizzes',  // Add this
        'description' => 'Personalized quizzes that adapt to your learning pace and focus on your weak areas.'
    ],
    [
        'icon' => '📊',
        'title' => 'Study Analytics',
        'slug' => 'study-analytics',  // Add this
        'description' => 'Track your progress with detailed insights and performance metrics.'
    ],
    [
        'icon' => '🤖',
        'title' => 'AI Assistant',
        'slug' => 'ai-assistant',  // Add this
        'description' => '24/7 virtual tutor to answer questions and explain difficult concepts.'
    ],
    [
        'icon' => '📅',
        'title' => 'Smart Scheduling',
        'slug' => 'smart-scheduling',  // Add this
        'description' => 'AI-powered study plans that optimize your learning schedule.'
    ],
    [
        'icon' => '🗂️',
        'title' => 'Flashcards',
        'slug' => 'flashcards',  // Add this
        'description' => 'Spaced repetition flashcards for better memory retention.'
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
                'price' => '0',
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
                'price' => '10,000',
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
                'price' => '4000',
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
        
      $statistics = [
    ['value' => '10K+', 'label' => 'Active Students', 'icon' => 'bi bi-people-fill'],
    ['value' => '500K+', 'label' => 'Notes Generated', 'icon' => 'bi bi-file-text-fill'],
    ['value' => '95%', 'label' => 'Study Accuracy', 'icon' => 'bi bi-crosshair'],
    ['value' => '24/7', 'label' => 'AI Assistant', 'icon' => 'bi bi-robot'],
];
        
        return view('landing.index', compact('features', 'testimonials', 'pricingPlans', 'statistics'));
    }
}