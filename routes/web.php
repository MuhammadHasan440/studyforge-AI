<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudyPlanController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\PomodoroController;
use App\Http\Controllers\GPATrackerController;
use App\Http\Controllers\AIAssistantController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

// Guest Routes (Landing Page)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Feature Redirect Route (Public - handles auth check internally)
Route::get('/feature/{feature}', [FeatureController::class, 'redirect'])->name('feature.redirect');

// Authenticated Routes (Single group with all features)
Route::middleware('auth')->group(function () {
    // Core Authentication
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // AI Notes Generator
    Route::prefix('notes')->name('notes.')->group(function () {
        Route::get('/', [NotesController::class, 'index'])->name('index');
        Route::get('/create', [NotesController::class, 'create'])->name('create');
        Route::post('/', [NotesController::class, 'store'])->name('store');
        Route::get('/{note}', [NotesController::class, 'show'])->name('show');
        Route::delete('/{note}', [NotesController::class, 'destroy'])->name('destroy');
        Route::post('/{note}/regenerate', [NotesController::class, 'regenerate'])->name('regenerate');
    });
    
    // AI Quiz Generator
    Route::prefix('quizzes')->name('quizzes.')->group(function () {
        Route::get('/', [QuizController::class, 'index'])->name('index');
        Route::get('/create', [QuizController::class, 'create'])->name('create');
        Route::post('/', [QuizController::class, 'store'])->name('store');
        Route::get('/{quiz}', [QuizController::class, 'show'])->name('show');
        Route::post('/{quiz}/submit', [QuizController::class, 'submit'])->name('submit');
        Route::delete('/{quiz}', [QuizController::class, 'destroy'])->name('destroy');
        Route::post('/{quiz}/regenerate', [QuizController::class, 'regenerate'])->name('regenerate');
    });
    
    // AI Study Planner
    Route::prefix('study-plans')->name('study-plans.')->group(function () {
        Route::get('/', [StudyPlanController::class, 'index'])->name('index');
        Route::get('/create', [StudyPlanController::class, 'create'])->name('create');
        Route::post('/', [StudyPlanController::class, 'store'])->name('store');
        Route::get('/{studyPlan}', [StudyPlanController::class, 'show'])->name('show');
        Route::delete('/{studyPlan}', [StudyPlanController::class, 'destroy'])->name('destroy');
        Route::post('/{studyPlan}/regenerate', [StudyPlanController::class, 'regenerate'])->name('regenerate');
    });
    
    // AI Flashcards with Spaced Repetition
    Route::prefix('flashcards')->name('flashcards.')->group(function () {
        Route::get('/', [FlashcardController::class, 'index'])->name('index');
        Route::get('/create', [FlashcardController::class, 'create'])->name('create');
        Route::post('/', [FlashcardController::class, 'store'])->name('store');
        Route::get('/{flashcard}', [FlashcardController::class, 'show'])->name('show');
        Route::post('/{flashcard}/review', [FlashcardController::class, 'review'])->name('review');
        Route::delete('/{flashcard}', [FlashcardController::class, 'destroy'])->name('destroy');
        Route::post('/{flashcard}/regenerate', [FlashcardController::class, 'regenerate'])->name('regenerate');
    });
    
    // Pomodoro Timer
    Route::prefix('pomodoro')->name('pomodoro.')->group(function () {
        Route::get('/', [PomodoroController::class, 'index'])->name('index');
        Route::post('/start', [PomodoroController::class, 'start'])->name('start');
        Route::post('/complete', [PomodoroController::class, 'complete'])->name('complete');
        Route::get('/analytics', [PomodoroController::class, 'analytics'])->name('analytics');
    });
    
    // GPA Tracker
    Route::prefix('gpa')->name('gpa.')->group(function () {
        Route::get('/', [GPATrackerController::class, 'index'])->name('index');
        Route::get('/semester/create', [GPATrackerController::class, 'createSemester'])->name('semester.create');
        Route::post('/semester', [GPATrackerController::class, 'storeSemester'])->name('semester.store');
        Route::get('/course/create', [GPATrackerController::class, 'createCourse'])->name('course.create');
        Route::post('/course', [GPATrackerController::class, 'storeCourse'])->name('course.store');
        Route::get('/semester/{semester}', [GPATrackerController::class, 'showSemester'])->name('show');
        Route::put('/course/{course}', [GPATrackerController::class, 'updateCourse'])->name('course.update');
        Route::delete('/course/{course}', [GPATrackerController::class, 'destroyCourse'])->name('course.destroy');
        Route::delete('/semester/{semester}', [GPATrackerController::class, 'destroySemester'])->name('semester.destroy');
    });
    
    // AI Assistant
    Route::prefix('assistant')->name('assistant.')->group(function () {
        Route::get('/', [AIAssistantController::class, 'index'])->name('index');
        Route::get('/{conversation}', [AIAssistantController::class, 'show'])->name('show');
        Route::post('/chat', [AIAssistantController::class, 'chat'])->name('chat');
        Route::delete('/{conversation}', [AIAssistantController::class, 'destroy'])->name('destroy');
        Route::post('/{conversation}/regenerate', [AIAssistantController::class, 'regenerate'])->name('regenerate');
    });
    
    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/profile', [SettingsController::class, 'updateProfile'])->name('profile');
        Route::put('/password', [SettingsController::class, 'updatePassword'])->name('password');
        Route::put('/preferences', [SettingsController::class, 'updatePreferences'])->name('preferences');
        Route::put('/notifications', [SettingsController::class, 'updateNotifications'])->name('notifications');
        Route::delete('/account', [SettingsController::class, 'deleteAccount'])->name('account');
    });
});