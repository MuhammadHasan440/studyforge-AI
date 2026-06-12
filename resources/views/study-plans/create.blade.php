@extends('layouts.dashboard')

@section('title', 'Create Study Plan - StudyForge AI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">Create AI Study Plan</h1>
        <p class="text-gray-600 mt-1">Get a personalized study roadmap tailored to your goals</p>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <form action="{{ route('study-plans.store') }}" method="POST" id="studyPlanForm">
            @csrf
            
            <!-- Title -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Plan Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    placeholder="e.g., Final Exam Prep, Midterms Study Plan"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('title')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Exam Date -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Exam Date (Optional)</label>
                <input type="date" name="exam_date" value="{{ old('exam_date') }}"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                <p class="text-gray-500 text-xs mt-1">Leave empty for ongoing study plan</p>
                @error('exam_date')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Study Hours Per Day -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Study Hours Per Day *</label>
                <select name="study_hours_per_day" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <option value="2">2 hours - Light study</option>
                    <option value="4" selected>4 hours - Moderate study</option>
                    <option value="6">6 hours - Intensive study</option>
                    <option value="8">8 hours - Full-time study</option>
                    <option value="10">10+ hours - Exam crunch mode</option>
                </select>
                @error('study_hours_per_day')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Subjects -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Subjects to Study *</label>
                <div class="flex gap-2 mb-3">
                    <input type="text" id="subjectInput" 
                        placeholder="e.g., Mathematics, Physics, History"
                        class="flex-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <button type="button" onclick="addSubject()"
                        class="px-4 py-2 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-lg hover:from-green-200 hover:to-purple-200 transition font-medium">
                        Add
                    </button>
                </div>
                <div id="subjectsList" class="flex flex-wrap gap-2"></div>
                <input type="hidden" name="subjects" id="subjectsInput">
                @error('subjects')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Weak Subjects -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Subjects Needing Extra Attention (Optional)</label>
                <div class="flex gap-2 mb-3">
                    <input type="text" id="weakSubjectInput"
                        placeholder="Subjects you find challenging"
                        class="flex-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <button type="button" onclick="addWeakSubject()"
                        class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition font-medium">
                        Add
                    </button>
                </div>
                <div id="weakSubjectsList" class="flex flex-wrap gap-2"></div>
                <input type="hidden" name="weak_subjects" id="weakSubjectsInput">
                @error('weak_subjects')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Goal -->
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-medium mb-2">Study Goal *</label>
                <textarea name="goal" rows="4" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all"
                    placeholder="e.g., Score 90%+ on final exam, Master all chapters before midterms, Build strong foundation in core subjects..."></textarea>
                @error('goal')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Submit Button -->
            <button type="submit" id="submitBtn"
                class="w-full py-4 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg transition-all transform hover:scale-[1.02] hover:shadow-lg">
                <span id="btnText">Generate AI Study Plan</span>
                <span id="btnSpinner" style="display: none;" class="inline-flex items-center">
                    <svg class="w-5 h-5 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Building your personalized roadmap...
                </span>
            </button>
            
            <!-- Info Box -->
            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-purple-50 rounded-lg border border-green-200">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-gray-700">
                        <p class="font-semibold text-green-700 mb-1">What you'll get:</p>
                        <ul class="space-y-1">
                            <li>✓ Daily study schedule tailored to your exam date</li>
                            <li>✓ Subject-wise breakdown and priority topics</li>
                            <li>✓ Revision strategy and practice test schedule</li>
                            <li>✓ Study tips and productivity recommendations</li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let subjectsArray = [];
    let weakSubjectsArray = [];
    
    function addSubject() {
        const input = document.getElementById('subjectInput');
        const subject = input.value.trim();
        
        if (subject === '') {
            alert('Please enter a subject name');
            return;
        }
        
        if (subjectsArray.includes(subject)) {
            alert('This subject is already added');
            return;
        }
        
        subjectsArray.push(subject);
        input.value = '';
        renderSubjects();
    }
    
    function removeSubject(index) {
        subjectsArray.splice(index, 1);
        renderSubjects();
    }
    
    function renderSubjects() {
        const container = document.getElementById('subjectsList');
        
        if (subjectsArray.length === 0) {
            container.innerHTML = '<div class="text-gray-500 text-sm">No subjects added yet. Add your first subject above.</div>';
        } else {
            container.innerHTML = subjectsArray.map((subject, index) => `
                <div class="flex items-center gap-2 px-3 py-1 bg-gradient-to-r from-green-100 to-purple-100 rounded-full">
                    <span class="text-green-700 text-sm font-medium">${escapeHtml(subject)}</span>
                    <button type="button" onclick="removeSubject(${index})" class="text-green-600 hover:text-green-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `).join('');
        }
    }
    
    function addWeakSubject() {
        const input = document.getElementById('weakSubjectInput');
        const subject = input.value.trim();
        
        if (subject === '') {
            return;
        }
        
        if (weakSubjectsArray.includes(subject)) {
            alert('This subject is already added');
            return;
        }
        
        weakSubjectsArray.push(subject);
        input.value = '';
        renderWeakSubjects();
    }
    
    function removeWeakSubject(index) {
        weakSubjectsArray.splice(index, 1);
        renderWeakSubjects();
    }
    
    function renderWeakSubjects() {
        const container = document.getElementById('weakSubjectsList');
        
        if (weakSubjectsArray.length === 0) {
            container.innerHTML = '<div class="text-gray-500 text-sm">No weak subjects added. This is optional.</div>';
        } else {
            container.innerHTML = weakSubjectsArray.map((subject, index) => `
                <div class="flex items-center gap-2 px-3 py-1 bg-yellow-100 rounded-full">
                    <span class="text-yellow-700 text-sm font-medium">${escapeHtml(subject)}</span>
                    <button type="button" onclick="removeWeakSubject(${index})" class="text-yellow-600 hover:text-yellow-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `).join('');
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // IMPORTANT: Set hidden input values before form submission
    document.getElementById('studyPlanForm').addEventListener('submit', function(e) {
        // Convert arrays to JSON strings and set to hidden inputs
        document.getElementById('subjectsInput').value = JSON.stringify(subjectsArray);
        document.getElementById('weakSubjectsInput').value = JSON.stringify(weakSubjectsArray);
        
        // Debug: Log values to console
        console.log('Subjects JSON:', document.getElementById('subjectsInput').value);
        console.log('Weak Subjects JSON:', document.getElementById('weakSubjectsInput').value);
        
        // Validate at least one subject
        if (subjectsArray.length === 0) {
            e.preventDefault();
            alert('Please add at least one subject to study');
            return false;
        }
        
        // Show loading spinner
        document.getElementById('btnText').style.display = 'none';
        document.getElementById('btnSpinner').style.display = 'inline-flex';
        document.getElementById('submitBtn').disabled = true;
        
        return true;
    });
    
    // Add enter key support
    document.getElementById('subjectInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addSubject();
        }
    });
    
    document.getElementById('weakSubjectInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addWeakSubject();
        }
    });
    
    // Initialize renders
    renderSubjects();
    renderWeakSubjects();
</script>
@endsection