@extends('layouts.admin')

@section('page-title', 'Edit Social Link')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Edit Social Link</h1>
    <div class="flex space-x-2">
        <a href="{{ route('admin.social-links.show', $socialLink) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-eye mr-2"></i>View
        </a>
        <a href="{{ route('admin.social-links.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to List
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('admin.social-links.update', $socialLink) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- User Selection -->
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User *</label>
                <select name="user_id" id="user_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                    <option value="">Select a user</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ (old('user_id', $socialLink->user_id) == $user->id) ? 'selected' : '' }}>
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
                    <option value="Facebook" {{ (old('platform', $socialLink->platform) == 'Facebook') ? 'selected' : '' }}>
                        Facebook
                    </option>
                    <option value="Twitter" {{ (old('platform', $socialLink->platform) == 'Twitter') ? 'selected' : '' }}>
                        Twitter
                    </option>
                    <option value="Instagram" {{ (old('platform', $socialLink->platform) == 'Instagram') ? 'selected' : '' }}>
                        Instagram
                    </option>
                    <option value="LinkedIn" {{ (old('platform', $socialLink->platform) == 'LinkedIn') ? 'selected' : '' }}>
                        LinkedIn
                    </option>
                    <option value="GitHub" {{ (old('platform', $socialLink->platform) == 'GitHub') ? 'selected' : '' }}>
                        GitHub
                    </option>
                    <option value="YouTube" {{ (old('platform', $socialLink->platform) == 'YouTube') ? 'selected' : '' }}>
                        YouTube
                    </option>
                    <option value="TikTok" {{ (old('platform', $socialLink->platform) == 'TikTok') ? 'selected' : '' }}>
                        TikTok
                    </option>
                    <option value="WhatsApp" {{ (old('platform', $socialLink->platform) == 'WhatsApp') ? 'selected' : '' }}>
                        WhatsApp
                    </option>
                    <option value="Telegram" {{ (old('platform', $socialLink->platform) == 'Telegram') ? 'selected' : '' }}>
                        Telegram
                    </option>
                    <option value="Discord" {{ (old('platform', $socialLink->platform) == 'Discord') ? 'selected' : '' }}>
                        Discord
                    </option>
                    <option value="Other" {{ (!in_array(old('platform', $socialLink->platform), ['Facebook', 'Twitter', 'Instagram', 'LinkedIn', 'GitHub', 'YouTube', 'TikTok', 'WhatsApp', 'Telegram', 'Discord'])) ? 'selected' : '' }}>
                        Other
                    </option>
                </select>
                @error('platform')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Custom Platform Input -->
        <div id="custom-platform-div" class="mt-6 {{ (!in_array(old('platform', $socialLink->platform), ['Facebook', 'Twitter', 'Instagram', 'LinkedIn', 'GitHub', 'YouTube', 'TikTok', 'WhatsApp', 'Telegram', 'Discord'])) ? '' : 'hidden' }}">
            <label for="custom_platform" class="block text-sm font-medium text-gray-700 mb-2">Custom Platform Name</label>
            <input type="text" name="custom_platform" id="custom_platform" value="{{ old('custom_platform', $socialLink->platform) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Enter custom platform name">
        </div>

        <!-- URL -->
        <div class="mt-6">
            <label for="url" class="block text-sm font-medium text-gray-700 mb-2">URL *</label>
            <input type="url" name="url" id="url" value="{{ old('url', $socialLink->url) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('url') border-red-500 @enderror"
                   placeholder="https://example.com/your-profile" required>
            @error('url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-sm text-gray-500">Enter the full URL to your social media profile</p>
        </div>

        <!-- Current Link Preview -->
        <div class="mt-6 bg-gray-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Current Link:</h4>
            <div class="flex items-center justify-between bg-white border border-gray-200 rounded p-3">
                <div class="flex items-center">
                    @php
                        $platform = strtolower($socialLink->platform);
                        $iconClass = 'fas fa-link';
                        $colorClass = 'text-gray-600';

                        if(str_contains($platform, 'facebook')) {
                            $iconClass = 'fab fa-facebook';
                            $colorClass = 'text-blue-600';
                        } elseif(str_contains($platform, 'twitter')) {
                            $iconClass = 'fab fa-twitter';
                            $colorClass = 'text-sky-500';
                        } elseif(str_contains($platform, 'instagram')) {
                            $iconClass = 'fab fa-instagram';
                            $colorClass = 'text-pink-600';
                        } elseif(str_contains($platform, 'linkedin')) {
                            $iconClass = 'fab fa-linkedin';
                            $colorClass = 'text-blue-700';
                        } elseif(str_contains($platform, 'github')) {
                            $iconClass = 'fab fa-github';
                            $colorClass = 'text-gray-800';
                        } elseif(str_contains($platform, 'youtube')) {
                            $iconClass = 'fab fa-youtube';
                            $colorClass = 'text-red-600';
                        } elseif(str_contains($platform, 'tiktok')) {
                            $iconClass = 'fab fa-tiktok';
                            $colorClass = 'text-black';
                        }
                    @endphp
                    <i class="{{ $iconClass }} {{ $colorClass }} text-lg mr-3"></i>
                    <div>
                        <div class="font-medium">{{ $socialLink->platform }}</div>
                        <div class="text-sm text-gray-500">{{ Str::limit($socialLink->url, 50) }}</div>
                    </div>
                </div>
                <a href="{{ $socialLink->url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
        </div>

        <!-- Platform Examples -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4">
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
            <a href="{{ route('admin.social-links.show', $socialLink) }}"
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-save mr-2"></i>Update Social Link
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
