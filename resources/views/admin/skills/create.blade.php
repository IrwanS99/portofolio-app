@extends('layouts.admin')

@section('page-title', 'Create Skill')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Add New Skill</h1>
    <a href="{{ route('admin.skills.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Back to Skills
    </a>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('admin.skills.store') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- User Selection -->
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User *</label>
                <select name="user_id" id="user_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                    <option value="">Select a user</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Skill Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Skill Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="e.g., Laravel, JavaScript, PHP" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Skill Level -->
        <div class="mt-6">
            <label for="level" class="block text-sm font-medium text-gray-700 mb-2">Skill Level (%) *</label>
            <div class="flex items-center space-x-4">
                <input type="range" name="level" id="level" min="1" max="100" value="{{ old('level', 50) }}"
                       class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider">
                <div class="flex items-center">
                    <input type="number" name="level_display" id="level_display" value="{{ old('level', 50) }}" min="1" max="100"
                           class="w-16 px-2 py-1 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <span class="ml-1 text-gray-600">%</span>
                </div>
            </div>

            <!-- Visual Progress Bar -->
            <div class="mt-3">
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div id="progress-bar" class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ old('level', 50) }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Beginner</span>
                    <span>Intermediate</span>
                    <span>Expert</span>
                </div>
            </div>

            @error('level')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Skill Level Guide -->
        <div class="mt-6 bg-gray-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Skill Level Guide:</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-400 rounded-full mr-2"></div>
                    <span><strong>1-30%:</strong> Beginner</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></div>
                    <span><strong>31-70%:</strong> Intermediate</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-400 rounded-full mr-2"></div>
                    <span><strong>71-100%:</strong> Expert</span>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.skills.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-save mr-2"></i>Create Skill
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Sync range slider with number input
    const levelSlider = document.getElementById('level');
    const levelDisplay = document.getElementById('level_display');
    const progressBar = document.getElementById('progress-bar');

    function updateProgress(value) {
        progressBar.style.width = value + '%';

        // Change color based on level
        if (value <= 30) {
            progressBar.className = 'bg-gradient-to-r from-red-400 to-red-500 h-3 rounded-full transition-all duration-300';
        } else if (value <= 70) {
            progressBar.className = 'bg-gradient-to-r from-yellow-400 to-yellow-500 h-3 rounded-full transition-all duration-300';
        } else {
            progressBar.className = 'bg-gradient-to-r from-green-400 to-green-500 h-3 rounded-full transition-all duration-300';
        }
    }

    levelSlider.addEventListener('input', function() {
        levelDisplay.value = this.value;
        updateProgress(this.value);
    });

    levelDisplay.addEventListener('input', function() {
        if (this.value >= 1 && this.value <= 100) {
            levelSlider.value = this.value;
            updateProgress(this.value);
        }
    });

    // Initial progress bar update
    updateProgress(levelSlider.value);
</script>
@endpush
@endsection
