@extends('layouts.dashboard')

@section('title', $semester->name . ' - GPA Tracker')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold gradient-text">{{ $semester->name }}</h1>
            <p class="text-gray-400">Year: {{ $semester->year }} | GPA: <span class="text-purple-400 font-semibold">{{ number_format($gpa, 2) }}</span></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('gpa.course.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition">
                + Add Course
            </a>
            <a href="{{ route('gpa.index') }}" class="px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition">
                Back
            </a>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass rounded-2xl p-6 text-center">
            <div class="text-3xl mb-2">🎯</div>
            <div class="text-2xl font-bold gradient-text">{{ number_format($gpa, 2) }}</div>
            <div class="text-gray-400 text-sm">Semester GPA</div>
        </div>
        <div class="glass rounded-2xl p-6 text-center">
            <div class="text-3xl mb-2">📚</div>
            <div class="text-2xl font-bold gradient-text">{{ $totalCredits }}</div>
            <div class="text-gray-400 text-sm">Total Credits</div>
        </div>
        <div class="glass rounded-2xl p-6 text-center">
            <div class="text-3xl mb-2">📖</div>
            <div class="text-2xl font-bold gradient-text">{{ $courses->count() }}</div>
            <div class="text-gray-400 text-sm">Courses</div>
        </div>
    </div>
    
    <!-- Courses Table -->
    <div class="glass rounded-2xl p-6">
        <h2 class="text-xl font-bold text-white mb-4">Course List</h2>
        
        @if($courses->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-purple-glow/20">
                        <th class="text-left py-3 text-gray-400 font-medium">Course</th>
                        <th class="text-left py-3 text-gray-400 font-medium">Code</th>
                        <th class="text-center py-3 text-gray-400 font-medium">Credits</th>
                        <th class="text-center py-3 text-gray-400 font-medium">Grade</th>
                        <th class="text-center py-3 text-gray-400 font-medium">Points</th>
                        <th class="text-center py-3 text-gray-400 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                    <tr class="border-b border-purple-glow/20 hover:bg-white/5 transition">
                        <td class="py-3 text-white">{{ $course->course_name }}</td>
                        <td class="py-3 text-gray-300">{{ $course->course_code }}</td>
                        <td class="py-3 text-center text-gray-300">{{ $course->credit_hours }}</td>
                        <td class="py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-sm
                                @if($course->grade && $course->grade_points >= 3.5) bg-green-600/20 text-green-400
                                @elseif($course->grade && $course->grade_points >= 2.5) bg-yellow-600/20 text-yellow-400
                                @elseif($course->grade && $course->grade_points >= 1.5) bg-orange-600/20 text-orange-400
                                @else bg-red-600/20 text-red-400 @endif">
                                {{ $course->grade ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-3 text-center text-gray-300">{{ number_format($course->grade_points, 2) }} </td>
                        <td class="py-3 text-center">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openEditModal({{ $course->id }}, '{{ $course->course_name }}', '{{ $course->course_code }}', {{ $course->credit_hours }}, {{ $course->marks ?? 'null' }}, '{{ $course->grade }}')" 
                                    class="text-blue-400 hover:text-blue-300 transition">
                                    Edit
                                </button>
                                <form action="{{ route('gpa.course.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-purple-600/10">
                    <tr>
                        <td colspan="2" class="py-3 text-white font-semibold">Total</td>
                        <td class="py-3 text-center text-white font-semibold">{{ $totalCredits }}</td>
                        <td colspan="2" class="py-3 text-center text-purple-400 font-semibold">GPA: {{ number_format($gpa, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <p>No courses added yet. Click "Add Course" to get started!</p>
        </div>
        @endif
    </div>
</div>

<!-- Edit Course Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="glass rounded-2xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold gradient-text mb-4">Edit Course</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-medium mb-2">Course Name</label>
                <input type="text" name="course_name" id="edit_course_name" required
                    class="w-full px-4 py-2 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-white focus:outline-none focus:border-purple-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-medium mb-2">Course Code</label>
                <input type="text" name="course_code" id="edit_course_code" required
                    class="w-full px-4 py-2 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-white focus:outline-none focus:border-purple-500">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Credit Hours</label>
                    <input type="number" name="credit_hours" id="edit_credit_hours" required min="1" max="6"
                        class="w-full px-4 py-2 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-white focus:outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Marks</label>
                    <input type="number" name="marks" id="edit_marks" min="0" max="100"
                        class="w-full px-4 py-2 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-white focus:outline-none focus:border-purple-500">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">Grade</label>
                <select name="grade" id="edit_grade"
                    class="w-full px-4 py-2 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-white focus:outline-none focus:border-purple-500">
                    <option value="">Select Grade</option>
                    <option value="A+">A+ (4.00)</option>
                    <option value="A">A (4.00)</option>
                    <option value="A-">A- (3.67)</option>
                    <option value="B+">B+ (3.33)</option>
                    <option value="B">B (3.00)</option>
                    <option value="B-">B- (2.67)</option>
                    <option value="C+">C+ (2.33)</option>
                    <option value="C">C (2.00)</option>
                    <option value="D">D (1.00)</option>
                    <option value="F">F (0.00)</option>
                </select>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition">
                    Update
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, code, credits, marks, grade) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        form.action = `/gpa/course/${id}`;
        document.getElementById('edit_course_name').value = name;
        document.getElementById('edit_course_code').value = code;
        document.getElementById('edit_credit_hours').value = credits;
        document.getElementById('edit_marks').value = marks || '';
        document.getElementById('edit_grade').value = grade || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>
@endsection