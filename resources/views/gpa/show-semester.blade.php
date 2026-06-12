@extends('layouts.dashboard')

@section('title', $semester->name . ' - GPA Tracker')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $semester->name }}</h1>
            <p class="text-gray-600">Year: {{ $semester->year }} | GPA: <span class="text-green-600 font-semibold">{{ number_format($gpa, 2) }}</span></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('gpa.course.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition font-medium">
                + Add Course
            </a>
            <a href="{{ route('gpa.index') }}" class="px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                Back
            </a>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
            <div class="text-3xl mb-2">🎯</div>
            <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($gpa, 2) }}</div>
            <div class="text-gray-600 text-sm">Semester GPA</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
            <div class="text-3xl mb-2">📚</div>
            <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $totalCredits }}</div>
            <div class="text-gray-600 text-sm">Total Credits</div>
        </div>
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
            <div class="text-3xl mb-2">📖</div>
            <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $courses->count() }}</div>
            <div class="text-gray-600 text-sm">Courses</div>
        </div>
    </div>
    
    <!-- Courses Table -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Course List</h2>
        
        @if($courses->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 text-gray-600 font-semibold">Course</th>
                        <th class="text-left py-3 text-gray-600 font-semibold">Code</th>
                        <th class="text-center py-3 text-gray-600 font-semibold">Credits</th>
                        <th class="text-center py-3 text-gray-600 font-semibold">Grade</th>
                        <th class="text-center py-3 text-gray-600 font-semibold">Points</th>
                        <th class="text-center py-3 text-gray-600 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 text-gray-900">{{ $course->course_name }}</td>
                        <td class="py-3 text-gray-600">{{ $course->course_code }}</td>
                        <td class="py-3 text-center text-gray-600">{{ $course->credit_hours }}</td>
                        <td class="py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-sm font-medium
                                @if($course->grade && $course->grade_points >= 3.5) bg-green-100 text-green-700
                                @elseif($course->grade && $course->grade_points >= 2.5) bg-yellow-100 text-yellow-700
                                @elseif($course->grade && $course->grade_points >= 1.5) bg-orange-100 text-orange-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $course->grade ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-3 text-center text-gray-600">{{ number_format($course->grade_points, 2) }}</td>
                        <td class="py-3 text-center">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openEditModal({{ $course->id }}, '{{ $course->course_name }}', '{{ $course->course_code }}', {{ $course->credit_hours }}, {{ $course->marks ?? 'null' }}, '{{ $course->grade }}')" 
                                    class="text-green-600 hover:text-green-700 transition font-medium">
                                    Edit
                                </button>
                                <form action="{{ route('gpa.course.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gradient-to-r from-green-50 to-purple-50">
                    <tr>
                        <td colspan="2" class="py-3 text-gray-900 font-semibold">Total</td>
                        <td class="py-3 text-center text-gray-900 font-semibold">{{ $totalCredits }}</td>
                        <td colspan="2" class="py-3 text-center text-green-600 font-semibold">GPA: {{ number_format($gpa, 2) }}</td>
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
<div id="editModal" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full mx-4 border border-gray-200">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-4">Edit Course</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-medium mb-2">Course Name</label>
                <input type="text" name="course_name" id="edit_course_name" required
                    class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-medium mb-2">Course Code</label>
                <input type="text" name="course_code" id="edit_course_code" required
                    class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Credit Hours</label>
                    <input type="number" name="credit_hours" id="edit_credit_hours" required min="1" max="6"
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Marks</label>
                    <input type="number" name="marks" id="edit_marks" min="0" max="100"
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Grade</label>
                <select name="grade" id="edit_grade"
                    class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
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
                <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
                    Update
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition">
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