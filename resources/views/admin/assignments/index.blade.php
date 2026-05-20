@extends('layouts.app')

@section('title', 'Bài tập ' . $assignment->title)

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('lessons.show', $lesson->id) }}" class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center gap-2">
                ← Quay lại bài học
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Bài tập tự luận</p>
                    <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $assignment->title }}</h1>
                    <p class="text-gray-600 mt-2">Bài học: <span class="font-semibold">{{ $lesson->title }}</span></p>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="bg-gray-50 rounded-xl px-4 py-3">
                            <p class="text-gray-500">Tổng nộp</p>
                            <p class="text-xl font-bold text-gray-900">{{ $submissions->count() }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl px-4 py-3">
                            <p class="text-gray-500">Đã chấm</p>
                            <p class="text-xl font-bold text-gray-900">{{ $submissions->where('status', 'graded')->count() }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.assignments.edit', [$lesson, $assignment]) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793z" />
                                <path d="M11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.829-2.828z" />
                            </svg>
                            Sửa
                        </a>
                        <button type="button" onclick="if(confirm('Bạn có chắc chắn muốn xóa bài tập này?')) { document.getElementById('deleteForm').submit(); }" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-red-300 text-red-700 font-semibold hover:bg-red-50 transition text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            Xóa
                        </button>
                    </div>
                </div>
            </div>

            @if($assignment->due_date)
                <p class="mt-4 text-sm text-gray-500">Hạn nộp: {{ $assignment->due_date->format('d/m/Y H:i') }}</p>
            @endif

            <div class="prose prose-sm max-w-none mt-6 text-gray-700">
                {!! $assignment->description !!}
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-8 py-5 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Danh sách học viên đã nộp bài</h2>
                <span class="text-sm text-gray-500">{{ $submissions->count() }} bản nộp</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">STT</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tên học viên</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">File bài nộp</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Thời gian nộp</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Điểm số</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Tải về</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($submissions as $index => $submission)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $submission->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $submission->user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ basename($submission->file_path) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $submission->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold {{ is_null($submission->score) ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                        {{ is_null($submission->score) ? 'Chưa chấm' : $submission->score . '/10' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <a href="{{ route('assignment-submissions.download', $submission) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition font-medium text-sm">
                                        Tải về
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <button type="button" 
                                        onclick="openGradeModal({{ $submission->id }}, '{{ $submission->user->name }}', {{ is_null($submission->score) ? 'null' : $submission->score }})"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition font-medium text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793z" />
                                            <path d="M11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.829-2.828z" />
                                        </svg>
                                        Chấm điểm
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    Chưa có học viên nào nộp bài tập này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Grading Modal -->
        <div id="gradeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50" onclick="closeGradeModal(event)">
            <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4" onclick="event.stopPropagation()">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Chấm điểm bài nộp</h3>
                
                <form id="gradeForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Học viên: <span id="studentName" class="font-semibold text-gray-900"></span></p>
                    </div>

                    <div>
                        <label for="score" class="block text-sm font-semibold text-gray-900 mb-2">
                            Điểm số <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                            id="score" 
                            name="score" 
                            min="0" 
                            max="10" 
                            step="0.5" 
                            placeholder="Nhập điểm từ 0 đến 10" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required>
                        @error('score')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="button" 
                            onclick="closeGradeModal()" 
                            class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition">
                            Hủy
                        </button>
                        <button type="submit" 
                            class="flex-1 px-4 py-2 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700 transition">
                            Lưu điểm
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            let currentSubmissionId = null;

            function openGradeModal(submissionId, studentName, currentScore) {
                currentSubmissionId = submissionId;
                document.getElementById('studentName').textContent = studentName;
                document.getElementById('score').value = currentScore ?? '';
                
                const modal = document.getElementById('gradeModal');
                modal.classList.remove('hidden');

                // Set form action
                const form = document.getElementById('gradeForm');
                form.action = `/admin/lessons/{{ $lesson->id }}/assignments/{{ $assignment->id }}/submissions/${submissionId}/grade`;
            }

            function closeGradeModal(event) {
                if (event && event.target !== event.currentTarget) return;
                document.getElementById('gradeModal').classList.add('hidden');
                currentSubmissionId = null;
            }

            // Close modal when pressing ESC
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeGradeModal();
                }
            });
        </script>
    </div>
</div>

<!-- Delete Form (hidden) -->
<form id="deleteForm" action="{{ route('admin.assignments.destroy', [$lesson, $assignment]) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection