@extends('layouts.admin')

@section('page-title', 'Edit Experience')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Experience</h1>
            <p class="text-gray-600 mt-1">Update work experience information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.experiences.show', $experience) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>View Experience
            </a>
            <a href="{{ route('admin.experiences.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Experiences
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <form action="{{ route('admin.experiences.update', $experience) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="p-6 space-y-6">
            <!-- User Selection -->
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                    User <span class="text-red-500">*</span>
                </label>
                <select id="user_id" name="user_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                    <option value="">Select a user</option>
                    @foreach(\App\Models\User::orderBy('name')->get() as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $experience->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Company -->
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 mb-2">
                        Company <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="company" name="company" required value="{{ old('company', $experience->company) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('company') border-red-500 @enderror"
                           placeholder="Company name">
                    @error('company')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Position -->
                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                        Position <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="position" name="position" required value="{{ old('position', $experience->position) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('position') border-red-500 @enderror"
                           placeholder="Job title or position">
                    @error('position')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="start_date" name="start_date" required
                           value="{{ old('start_date', $experience->start_date ? $experience->start_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                        End Date
                    </label>
                    <input type="date" id="end_date" name="end_date"
                           value="{{ old('end_date', $experience->end_date ? $experience->end_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Leave empty if this is a current position</p>
                </div>
            </div>

            <!-- Current Position Checkbox -->
            <div>
                <div class="flex items-center">
                    <input type="checkbox" id="is_current" name="is_current" value="1"
                           {{ old('is_current', $experience->is_current) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_current" class="ml-2 block text-sm text-gray-900">
                        This is my current position
                    </label>
                </div>
                <p class="mt-1 text-xs text-gray-500">Check this if you're still working at this company</p>
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                    Location
                </label>
                <input type="text" id="location" name="location" value="{{ old('location', $experience->location) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('location') border-red-500 @enderror"
                       placeholder="City, State, Country">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea id="description" name="description" rows="4"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                         placeholder="Describe your role, responsibilities, and achievements...">{{ old('description', $experience->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Responsibilities -->
            <div>
                <label for="responsibilities" class="block text-sm font-medium text-gray-700 mb-2">
                    Key Responsibilities
                </label>
                <textarea id="responsibilities" name="responsibilities" rows="3"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('responsibilities') border-red-500 @enderror"
                         placeholder="• Responsibility 1&#10;• Responsibility 2&#10;• Responsibility 3">{{ old('responsibilities', $experience->responsibilities) }}</textarea>
                @error('responsibilities')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">List your main responsibilities, one per line</p>
            </div>

            <!-- Achievements -->
            <div>
                <label for="achievements" class="block text-sm font-medium text-gray-700 mb-2">
                    Key Achievements
                </label>
                <textarea id="achievements" name="achievements" rows="3"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('achievements') border-red-500 @enderror"
                         placeholder="• Achievement 1&#10;• Achievement 2&#10;• Achievement 3">{{ old('achievements', $experience->achievements) }}</textarea>
                @error('achievements')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Highlight your major accomplishments and impact</p>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <a href="{{ route('admin.experiences.show', $experience) }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-save mr-2"></i>Update Experience
            </button>
        </div>
    </form>
</div>

<!-- Current Information Display -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h3 class="text-sm font-medium text-blue-800 mb-2">
        <i class="fas fa-info-circle mr-2"></i>Current Information:
    </h3>
    <div class="text-sm text-blue-700 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <strong>Position:</strong> {{ $experience->position }}<br>
            <strong>Company:</strong> {{ $experience->company }}<br>
            <strong>Status:</strong> {{ $experience->is_current ? 'Current' : 'Past' }}
        </div>
        <div>
            <strong>Duration:</strong>
            {{ $experience->start_date->format('M Y') }} -
            {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}<br>
            <strong>Location:</strong> {{ $experience->location ?? 'Not specified' }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isCurrentCheckbox = document.getElementById('is_current');
    const endDateInput = document.getElementById('end_date');

    function toggleEndDate() {
        if (isCurrentCheckbox.checked) {
            endDateInput.value = '';
            endDateInput.disabled = true;
            endDateInput.classList.add('bg-gray-100');
        } else {
            endDateInput.disabled = false;
            endDateInput.classList.remove('bg-gray-100');
        }
    }

    isCurrentCheckbox.addEventListener('change', toggleEndDate);

    // Initialize state
    toggleEndDate();
});
</script>
@endsection
