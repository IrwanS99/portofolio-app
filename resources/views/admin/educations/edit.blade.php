@extends('layouts.admin')

@section('title', 'Edit Education')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Edit Education</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.educations.show', $education) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-eye mr-2"></i>View
                </a>
                <a href="{{ route('admin.educations.index') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <form action="{{ route('admin.educations.update', $education) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User Selection -->
                <div class="md:col-span-2">
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        User <span class="text-red-500">*</span>
                    </label>
                    <select name="user_id" id="user_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('user_id') border-red-500 @enderror">
                        <option value="">Select User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                    {{ (old('user_id', $education->user_id) == $user->id) ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Institution -->
                <div>
                    <label for="institution" class="block text-sm font-medium text-gray-700 mb-2">
                        Institution <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="institution" id="institution"
                           value="{{ old('institution', $education->institution) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('institution') border-red-500 @enderror"
                           placeholder="e.g., Harvard University">
                    @error('institution')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Degree -->
                <div>
                    <label for="degree" class="block text-sm font-medium text-gray-700 mb-2">
                        Degree <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="degree" id="degree"
                           value="{{ old('degree', $education->degree) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('degree') border-red-500 @enderror"
                           placeholder="e.g., Bachelor of Science">
                    @error('degree')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Field of Study -->
                <div class="md:col-span-2">
                    <label for="field_of_study" class="block text-sm font-medium text-gray-700 mb-2">
                        Field of Study
                    </label>
                    <input type="text" name="field_of_study" id="field_of_study"
                           value="{{ old('field_of_study', $education->field_of_study) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('field_of_study') border-red-500 @enderror"
                           placeholder="e.g., Computer Science">
                    @error('field_of_study')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Start Year -->
                <div>
                    <label for="start_year" class="block text-sm font-medium text-gray-700 mb-2">
                        Start Year <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="start_year" id="start_year"
                           value="{{ old('start_year', $education->start_year) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('start_year') border-red-500 @enderror"
                           min="1900" max="{{ date('Y') + 10 }}" placeholder="{{ date('Y') }}">
                    @error('start_year')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- End Year -->
                <div>
                    <label for="end_year" class="block text-sm font-medium text-gray-700 mb-2">
                        End Year
                    </label>
                    <input type="number" name="end_year" id="end_year"
                           value="{{ old('end_year', $education->end_year) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('end_year') border-red-500 @enderror"
                           min="1900" max="{{ date('Y') + 10 }}" placeholder="Leave blank if currently studying">
                    @error('end_year')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-1">Leave blank if currently studying</p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('admin.educations.show', $education) }}"
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Education
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
