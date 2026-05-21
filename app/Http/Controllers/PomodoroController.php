<?php

namespace App\Http\Controllers;

use App\Models\PomodoroSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PomodoroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display Pomodoro Timer page
     */
    public function index()
    {
        // Get today's analytics
        $todayFocusMinutes = Auth::user()->today_focus_minutes;
        $weeklyFocusHours = Auth::user()->weekly_focus_hours;
        $totalSessions = Auth::user()->total_completed_sessions;
        
        // Get recent sessions
        $recentSessions = Auth::user()
            ->pomodoroSessions()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('pomodoro.index', compact('todayFocusMinutes', 'weeklyFocusHours', 'totalSessions', 'recentSessions'));
    }

    /**
     * Start a new Pomodoro session
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'work_duration' => 'required|integer|in:25,45,60',
            'short_break_duration' => 'required|integer|in:5,10',
            'long_break_duration' => 'required|integer|in:15,20',
        ]);

        $session = PomodoroSession::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'] ?? 'Focus Session',
            'work_duration' => $validated['work_duration'],
            'short_break_duration' => $validated['short_break_duration'],
            'long_break_duration' => $validated['long_break_duration'],
            'status' => 'running',
            'started_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'session' => $session,
            'message' => 'Pomodoro session started!'
        ]);
    }

    /**
     * Complete a session and save analytics
     */
    public function complete(Request $request)
    {
        $validated = $request->validate([
            'session_id' => 'required|exists:pomodoro_sessions,id',
            'total_focus_minutes' => 'required|integer',
            'completed_cycles' => 'required|integer',
        ]);

        $session = PomodoroSession::findOrFail($validated['session_id']);
        
        // Ensure user owns this session
        if ($session->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $session->update([
            'total_focus_minutes' => $validated['total_focus_minutes'],
            'completed_cycles' => $validated['completed_cycles'],
            'status' => 'completed',
            'ended_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Session completed! Great job!'
        ]);
    }

    /**
     * Get user's analytics
     */
    public function analytics()
    {
        $todayFocusMinutes = Auth::user()->today_focus_minutes;
        $weeklyFocusHours = Auth::user()->weekly_focus_hours;
        $totalSessions = Auth::user()->total_completed_sessions;
        
        // Get last 7 days data for chart
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $minutes = Auth::user()
                ->pomodoroSessions()
                ->whereDate('created_at', $date)
                ->sum('total_focus_minutes');
            
            $weeklyData[] = [
                'date' => $date->format('D'),
                'minutes' => $minutes,
                'hours' => round($minutes / 60, 1),
            ];
        }
        
        return response()->json([
            'success' => true,
            'today_focus_minutes' => $todayFocusMinutes,
            'weekly_focus_hours' => $weeklyFocusHours,
            'total_sessions' => $totalSessions,
            'weekly_data' => $weeklyData,
        ]);
    }
}