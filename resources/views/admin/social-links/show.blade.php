@extends('layouts.admin')

@section('page-title', 'View Social Link')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Social Link Details</h1>
    <div class="flex space-x-2">
        <a href="{{ route('admin.social-links.edit', $socialLink) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit
        </a>
        <a href="{{ route('admin.social-links.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to List
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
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
            <i class="{{ $iconClass }} {{ $colorClass }} text-3xl mr-4"></i>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $socialLink->platform }}</h2>
                <p class="text-gray-600">Social Media Link</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Platform</dt>
                <dd class="mt-1 text-sm text-gray-900 flex items-center">
                    <i class="{{ $iconClass }} {{ $colorClass }} mr-2"></i>
                    {{ $socialLink->platform }}
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    <div class="flex items-center">
                        @if($socialLink->user->profile_photo)
                            <img class="h-8 w-8 rounded-full object-cover mr-3" src="{{ asset('storage/' . $socialLink->user->profile_photo) }}" alt="{{ $socialLink->user->name }}">
                        @else
                            <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-gray-600 text-sm"></i>
                            </div>
                        @endif
                        <div>
                            <div class="font-medium">{{ $socialLink->user->name }}</div>
                            <div class="text-gray-500">{{ $socialLink->user->email }}</div>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-500">URL</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    <a href="{{ $socialLink->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 flex items-center">
                        {{ $socialLink->url }}
                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                    </a>
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    {{ $socialLink->created_at ? $socialLink->created_at->format('F d, Y \a\t g:i A') : 'N/A' }}
                    @if($socialLink->created_at)
                        <span class="text-gray-500">({{ $socialLink->created_at->diffForHumans() }})</span>
                    @endif
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    {{ $socialLink->updated_at ? $socialLink->updated_at->format('F d, Y \a\t g:i A') : 'N/A' }}
                    @if($socialLink->updated_at)
                        <span class="text-gray-500">({{ $socialLink->updated_at->diffForHumans() }})</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <!-- Preview Section -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Link Preview</h3>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="{{ $iconClass }} {{ $colorClass }} text-2xl mr-3"></i>
                    <div>
                        <div class="font-medium text-gray-900">{{ $socialLink->platform }}</div>
                        <div class="text-sm text-gray-500">{{ $socialLink->user->name }}'s Profile</div>
                    </div>
                </div>
                <a href="{{ $socialLink->url }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    <i class="fas fa-external-link-alt mr-2"></i>Visit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-2">
        <a href="{{ route('admin.social-links.edit', $socialLink) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit Link
        </a>
        <form action="{{ route('admin.social-links.destroy', $socialLink) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this social link?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition-colors">
                <i class="fas fa-trash mr-2"></i>Delete Link
            </button>
        </form>
    </div>
</div>
@endsection
