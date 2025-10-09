@extends('layouts.admin')

@section('page-title', 'Create Social Link')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Add New Social Link</h1>
    <a href="{{ route('admin.social-links.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Back to Social Links
    </a>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('admin.social-links.store') }}" method="POST" class="p-6">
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

            <!-- Platform -->
            <div>
                <label for="platform" class="block text-sm font-medium text-gray-700 mb-2">Platform *</label>
                <select name="platform" id="platform" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('platform') border-red-500 @enderror">
                    <option value="">Select a platform</option>
                    <option value="Facebook" {{ old('platform') == 'Facebook' ? 'selected' : '' }}>
                        <i class="fab fa-facebook mr-2"></i>Facebook
                    </option>
                    <option value="Twitter" {{ old('platform') == 'Twitter' ? 'selected' : '' }}>
                        <i class="fab fa-twitter mr-2"></i>Twitter
                    </option>
                    <option value="Instagram" {{ old('platform') == 'Instagram' ? 'selected' : '' }}>
                        <i class="fab fa-instagram mr-2"></i>Instagram
                    </option>
                    <option value="LinkedIn" {{ old('platform') == 'LinkedIn' ? 'selected' : '' }}>
                        <i class="fab fa-linkedin mr-2"></i>LinkedIn
                    </option>
                    <option value="GitHub" {{ old('platform') == 'GitHub' ? 'selected' : '' }}>
                        <i class="fab fa-github mr-2"></i>GitHub
                    </option>
                    <option value="YouTube" {{ old('platform') == 'YouTube' ? 'selected' : '' }}>
                        <i class="fab fa-youtube mr-2"></i>YouTube
                    </option>
                    <option value="TikTok" {{ old('platform') == 'TikTok' ? 'selected' : '' }}>
                        <i class="fab fa-tiktok mr-2"></i>TikTok
                    </option>
                    <option value="WhatsApp" {{ old('platform') == 'WhatsApp' ? 'selected' : '' }}>
                        <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                    </option>
                    <option value="Telegram" {{ old('platform') == 'Telegram' ? 'selected' : '' }}>
                        <i class="fab fa-telegram mr-2"></i>Telegram
                    </option>
                    <option value="Discord" {{ old('platform') == 'Discord' ? 'selected' : '' }}>
                        <i class="fab fa-discord mr-2"></i>Discord
                    </option>
                    <option value="Other" {{ old('platform') == 'Other' ? 'selected' : '' }}>
                        <i class="fas fa-link mr-2"></i>Other
                    </option>
                </select>
                @error('platform')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Custom Platform Input (hidden by default) -->
        <div id="custom-platform-div" class="mt-6 hidden">
            <label for="custom_platform" class="block text-sm font-medium text-gray-700 mb-2">Custom Platform Name</label>
            <input type="text" name="custom_platform" id="custom_platform" value="{{ old('custom_platform') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Enter custom platform name">
        </div>

        <!-- URL -->
        <div class="mt-6">
            <label for="url" class="block text-sm font-medium text-gray-700 mb-2">URL *</label>
            <input type="url" name="url" id="url" value="{{ old('url') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('url') border-red-500 @enderror"
                   placeholder="https://example.com/your-profile" required>
            @error('url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-sm text-gray-500">Enter the full URL to your social media profile</p>
        </div>

        <!-- Platform Examples -->
        <div class="mt-6 bg-gray-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">URL Examples:</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                <div>
                    <strong>Facebook:</strong> https://facebook.com/username<br>
                    <strong>Twitter:</strong> https://twitter.com/username<br>
                    <strong>Instagram:</strong> https://instagram.com/username
                </div>
                <div>
                    <strong>LinkedIn:</strong> https://linkedin.com/in/username<br>
                    <strong>GitHub:</strong> https://github.com/username<br>
                    <strong>YouTube:</strong> https://youtube.com/c/channelname
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.social-links.index') }}"
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-save mr-2"></i>Create Social Link
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Show/hide custom platform input
    document.getElementById('platform').addEventListener('change', function() {
        const customDiv = document.getElementById('custom-platform-div');
        const customInput = document.getElementById('custom_platform');

        if (this.value === 'Other') {
            customDiv.classList.remove('hidden');
            customInput.required = true;
        } else {
            customDiv.classList.add('hidden');
            customInput.required = false;
            customInput.value = '';
        }
    });

    // URL validation and formatting
    document.getElementById('url').addEventListener('blur', function() {
        let url = this.value.trim();
        if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
            this.value = 'https://' + url;
        }
    });
</script>
@endpush
@endsection
