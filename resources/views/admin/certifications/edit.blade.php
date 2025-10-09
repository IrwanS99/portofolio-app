@extends('layouts.admin')

@section('page-title', 'Edit Certification')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Certification</h1>
            <p class="text-gray-600 mt-1">Update certification information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.certifications.show', $certification) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>View Certification
            </a>
            <a href="{{ route('admin.certifications.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Certifications
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <form action="{{ route('admin.certifications.update', $certification) }}" method="POST">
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
                        <option value="{{ $user->id }}" {{ old('user_id', $certification->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Certification Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Certification Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required value="{{ old('name', $certification->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                           placeholder="e.g., AWS Certified Solutions Architect">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Issuing Organization -->
                <div>
                    <label for="issuer" class="block text-sm font-medium text-gray-700 mb-2">
                        Issuer <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="issuer" name="issuer" required value="{{ old('issuer', $certification->issuer) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('issuer') border-red-500 @enderror"
                           placeholder="e.g., Amazon Web Services">
                    @error('issuer')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Issue Date -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-2">
                        Year <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="year" name="year" required
                           value="{{ old('year', $certification->year) }}"
                           min="1950" max="{{ date('Y') + 10 }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('year') border-red-500 @enderror"
                           placeholder="e.g., {{ date('Y') }}">
                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Display Order -->
                <div>
                    <label for="display_order" class="block text-sm font-medium text-gray-700 mb-2">
                        Display Order <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="display_order" name="display_order" required
                           value="{{ old('display_order', $certification->display_order ?? 1) }}"
                           min="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('display_order') border-red-500 @enderror"
                           placeholder="1">
                    @error('display_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Current position: {{ $certification->display_order ?? 'Not set' }}. Enter new position to reorder.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Expiry Date -->
                <div>
                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Expiry Date
                    </label>
                    <input type="date" id="expiry_date" name="expiry_date"
                           value="{{ old('expiry_date', $certification->expiry_date ? $certification->expiry_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('expiry_date') border-red-500 @enderror">
                    @error('expiry_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Leave empty if certification doesn't expire</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Credential ID -->
                <div>
                    <label for="credential_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Credential ID
                    </label>
                    <input type="text" id="credential_id" name="credential_id" value="{{ old('credential_id', $certification->credential_id) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('credential_id') border-red-500 @enderror"
                           placeholder="Certificate ID or number">
                    @error('credential_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Credential URL -->
                <div>
                    <label for="credential_url" class="block text-sm font-medium text-gray-700 mb-2">
                        Credential URL
                    </label>
                    <input type="url" id="credential_url" name="credential_url" value="{{ old('credential_url', $certification->credential_url) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('credential_url') border-red-500 @enderror"
                           placeholder="https://...">
                    @error('credential_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Link to verify or view the certificate</p>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea id="description" name="description" rows="3"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                         placeholder="Describe what this certification covers...">{{ old('description', $certification->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Skills Covered -->
            <div>
                <label for="skills_covered" class="block text-sm font-medium text-gray-700 mb-2">
                    Skills Covered
                </label>
                <textarea id="skills_covered" name="skills_covered" rows="2"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('skills_covered') border-red-500 @enderror"
                         placeholder="AWS, Cloud Computing, Architecture Design, Security...">{{ old('skills_covered', $certification->skills_covered) }}</textarea>
                @error('skills_covered')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Comma-separated list of skills</p>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <a href="{{ route('admin.certifications.show', $certification) }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-save mr-2"></i>Update Certification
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
            <strong>Name:</strong> {{ $certification->name }}<br>
            <strong>Organization:</strong> {{ $certification->issuer }}<br>
            @if($certification->credential_id)
                <strong>Credential ID:</strong> {{ $certification->credential_id }}
            @endif
        </div>
        <div>
            <strong>Year:</strong> {{ $certification->year }}<br>
            <strong>Expiry Date:</strong> {{ $certification->expiry_date ? $certification->expiry_date->format('M d, Y') : 'No expiry' }}<br>
            @if($certification->credential_url)
                <strong>Has URL:</strong> Yes
            @endif
        </div>
    </div>
</div>
@endsection
