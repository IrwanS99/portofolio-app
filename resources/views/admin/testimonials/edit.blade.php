@extends('layouts.admin')

@section('page-title', 'Edit Testimonial')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Testimonial</h1>
            <p class="text-gray-600 mt-1">Update testimonial information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.testimonials.show', $testimonial) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>View Testimonial
            </a>
            <a href="{{ route('admin.testimonials.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Testimonials
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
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
                        <option value="{{ $user->id }}" {{ old('user_id', $testimonial->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Client Name -->
                <div>
                    <label for="client_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Client Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="client_name" name="client_name" required value="{{ old('client_name', $testimonial->client_name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_name') border-red-500 @enderror"
                           placeholder="Client's full name">
                    @error('client_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client Email -->
                <div>
                    <label for="client_email" class="block text-sm font-medium text-gray-700 mb-2">
                        Client Email
                    </label>
                    <input type="email" id="client_email" name="client_email" value="{{ old('client_email', $testimonial->client_email) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_email') border-red-500 @enderror"
                           placeholder="client@example.com">
                    @error('client_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Client Position -->
                <div>
                    <label for="client_position" class="block text-sm font-medium text-gray-700 mb-2">
                        Client Position
                    </label>
                    <input type="text" id="client_position" name="client_position" value="{{ old('client_position', $testimonial->client_position) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_position') border-red-500 @enderror"
                           placeholder="e.g., CEO, Project Manager">
                    @error('client_position')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client Company -->
                <div>
                    <label for="client_company" class="block text-sm font-medium text-gray-700 mb-2">
                        Client Company
                    </label>
                    <input type="text" id="client_company" name="client_company" value="{{ old('client_company', $testimonial->client_company) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_company') border-red-500 @enderror"
                           placeholder="Company name">
                    @error('client_company')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Current Photo -->
            @if($testimonial->client_photo)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Photo</label>
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('storage/' . $testimonial->client_photo) }}" alt="{{ $testimonial->client_name }}" class="h-16 w-16 rounded-full object-cover">
                    <div>
                        <p class="text-sm text-gray-600">Current client photo</p>
                        <p class="text-xs text-gray-500">Upload a new photo below to replace this image</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Client Photo -->
            <div>
                <label for="client_photo" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $testimonial->client_photo ? 'Replace Photo' : 'Client Photo' }}
                </label>
                <input type="file" id="client_photo" name="client_photo" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_photo') border-red-500 @enderror">
                @error('client_photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    {{ $testimonial->client_photo ? 'Leave empty to keep current photo' : 'Upload client\'s profile photo' }} (JPG, PNG, max 2MB)
                </p>
            </div>

            <!-- Message -->
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                    Testimonial Message <span class="text-red-500">*</span>
                </label>
                <textarea id="message" name="message" rows="4" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('message') border-red-500 @enderror"
                         placeholder="Write the client's testimonial message...">{{ old('message', $testimonial->message) }}</textarea>
                @error('message')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Project Reference -->
            <div>
                <label for="project_reference" class="block text-sm font-medium text-gray-700 mb-2">
                    Project Reference
                </label>
                <input type="text" id="project_reference" name="project_reference" value="{{ old('project_reference', $testimonial->project_reference) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('project_reference') border-red-500 @enderror"
                       placeholder="Project name or description">
                @error('project_reference')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Which project or service was this testimonial about?</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                        Rating
                    </label>
                    <select id="rating" name="rating"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('rating') border-red-500 @enderror">
                        <option value="">Select rating</option>
                        <option value="5" {{ old('rating', $testimonial->rating) == '5' ? 'selected' : '' }}>5 Stars - Excellent</option>
                        <option value="4" {{ old('rating', $testimonial->rating) == '4' ? 'selected' : '' }}>4 Stars - Very Good</option>
                        <option value="3" {{ old('rating', $testimonial->rating) == '3' ? 'selected' : '' }}>3 Stars - Good</option>
                        <option value="2" {{ old('rating', $testimonial->rating) == '2' ? 'selected' : '' }}>2 Stars - Fair</option>
                        <option value="1" {{ old('rating', $testimonial->rating) == '1' ? 'selected' : '' }}>1 Star - Poor</option>
                    </select>
                    @error('rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured -->
                <div class="flex items-center justify-center">
                    <div class="flex items-center h-full">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                            Featured testimonial
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <a href="{{ route('admin.testimonials.show', $testimonial) }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-save mr-2"></i>Update Testimonial
            </button>
        </div>
    </form>
</div>
@endsection
