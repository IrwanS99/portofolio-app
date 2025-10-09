@extends('layouts.admin')

@section('page-title', 'Edit User')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
        <p class="text-gray-600 mt-1">Update user information and profile</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('admin.users.show', $user) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-eye mr-2"></i>View Profile
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Users
        </a>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover mr-4">
            @else
                <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                    <span class="text-xl font-medium text-gray-700">{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->email }}</p>
                <p class="text-sm text-gray-500">Joined {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="Enter full name" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                       placeholder="Enter email address" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                <input type="password" name="password" id="password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                       placeholder="Enter new password (leave blank to keep current)">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Leave blank to keep current password</p>
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Confirm new password">
                <p class="mt-1 text-sm text-gray-500">Required only if changing password</p>
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                       placeholder="Enter phone number">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Profile Photo -->
            <div>
                <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">Profile Photo</label>
                <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/jpg,image/gif"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('profile_photo') border-red-500 @enderror">
                @error('profile_photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</p>
                @if($user->profile_photo)
                    <div class="mt-2">
                        <p class="text-sm font-medium text-gray-700 mb-1">Current photo:</p>
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Current photo" class="h-20 w-20 rounded-lg object-cover">
                        <p class="text-sm text-gray-500 mt-1">Upload a new image to replace this one</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Bio -->
        <div class="mt-6">
            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
            <textarea name="bio" id="bio" rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('bio') border-red-500 @enderror"
                      placeholder="Enter a brief description about yourself">{{ old('bio', $user->bio) }}</textarea>
            @error('bio')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Account Information -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-sm font-medium text-gray-900 mb-2">Account Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                <div>
                    <span class="font-medium">Created:</span> {{ $user->created_at ? $user->created_at->format('M d, Y g:i A') : 'N/A' }}
                </div>
                <div>
                    <span class="font-medium">Last Updated:</span> {{ $user->updated_at ? $user->updated_at->format('M d, Y g:i A') : 'N/A' }}
                </div>
                <div>
                    <span class="font-medium">Account Age:</span> {{ $user->created_at ? $user->created_at->diffForHumans() : 'N/A' }}
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-8 flex justify-between">
            <div class="flex space-x-3">
                <a href="{{ route('admin.users.index') }}"
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <a href="{{ route('admin.users.show', $user) }}"
                   class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-eye mr-2"></i>View Profile
                </a>
            </div>

            <div class="flex space-x-3">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Update User
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Separate Delete Form (Outside main form) -->
<div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-medium text-red-900">Danger Zone</h3>
            <p class="text-sm text-red-700">Once you delete this user, there is no going back. Please be certain.</p>
        </div>
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                    class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                <i class="fas fa-trash mr-2"></i>Delete User
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Form validation and user experience improvements
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form[action*="users"]');
        const passwordField = document.getElementById('password');
        const confirmField = document.getElementById('password_confirmation');
        const profilePhotoField = document.getElementById('profile_photo');

        // Password validation
        function validatePasswords() {
            const password = passwordField.value;
            const confirm = confirmField.value;

            if (password && !confirm) {
                confirmField.setCustomValidity('Please confirm your new password');
                confirmField.classList.add('border-red-500');
            } else if (password && confirm && password !== confirm) {
                confirmField.setCustomValidity('Passwords do not match');
                confirmField.classList.add('border-red-500');
            } else {
                confirmField.setCustomValidity('');
                confirmField.classList.remove('border-red-500');
            }
        }

        // Add event listeners for password validation
        if (passwordField && confirmField) {
            passwordField.addEventListener('input', validatePasswords);
            confirmField.addEventListener('input', validatePasswords);
        }

        // Image preview functionality
        if (profilePhotoField) {
            profilePhotoField.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (2MB = 2 * 1024 * 1024 bytes)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB');
                        this.value = '';
                        return;
                    }

                    // Validate file type
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    if (!allowedTypes.includes(file.type)) {
                        alert('Please select a valid image file (JPEG, PNG, JPG, or GIF)');
                        this.value = '';
                        return;
                    }

                    // Create image preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing preview if any
                        const existingPreview = document.getElementById('new-image-preview');
                        if (existingPreview) {
                            existingPreview.remove();
                        }

                        // Create new preview
                        const previewDiv = document.createElement('div');
                        previewDiv.id = 'new-image-preview';
                        previewDiv.className = 'mt-2';
                        previewDiv.innerHTML = `
                            <img src="${e.target.result}" alt="New photo preview" class="h-20 w-20 rounded-lg object-cover">
                            <p class="text-sm text-green-600 mt-1">New photo preview</p>
                        `;

                        // Insert preview after the file input
                        profilePhotoField.parentNode.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);

                    console.log('Valid file selected:', file.name, 'Size:', (file.size / 1024 / 1024).toFixed(2) + 'MB');
                }
            });
        }

        // Form submission handling
        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('Form submission started');

                // Ensure we're submitting the UPDATE form, not DELETE
                const actionUrl = form.getAttribute('action');
                if (!actionUrl.includes('/users/') || !form.querySelector('input[name="_method"][value="PUT"]')) {
                    console.error('Invalid form submission detected');
                    e.preventDefault();
                    alert('Error: Invalid form submission. Please try again.');
                    return false;
                }

                // Log form data for debugging
                const formData = new FormData(form);
                console.log('Form data:');
                for (let [key, value] of formData.entries()) {
                    if (key === 'profile_photo' && value instanceof File) {
                        console.log(key + ': File - ' + value.name + ' (' + (value.size / 1024 / 1024).toFixed(2) + 'MB)');
                    } else {
                        console.log(key + ': ' + value);
                    }
                }

                // Final password validation before submit
                if (passwordField.value && confirmField.value && passwordField.value !== confirmField.value) {
                    e.preventDefault();
                    alert('Passwords do not match. Please check and try again.');
                    confirmField.focus();
                    return false;
                }

                // Show loading state
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';

                    // Re-enable button after 15 seconds to prevent permanent disable
                    setTimeout(function() {
                        submitButton.disabled = false;
                        submitButton.innerHTML = '<i class="fas fa-save mr-2"></i>Update User';
                    }, 15000);
                }

                console.log('Form submission proceeding to:', actionUrl);
            });
        }

        // Auto-hide success messages after 5 seconds
        const successAlert = document.querySelector('.bg-green-100');
        if (successAlert) {
            setTimeout(function() {
                successAlert.style.transition = 'opacity 0.5s';
                successAlert.style.opacity = '0';
                setTimeout(function() {
                    successAlert.remove();
                }, 500);
            }, 5000);
        }
    });
</script>
@endpush
@endsection
