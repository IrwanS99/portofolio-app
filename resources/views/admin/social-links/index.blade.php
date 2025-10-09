@extends('layouts.admin')

@section('page-title', 'Social Links Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Social Links Management</h1>
    <a href="{{ route('admin.social-links.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Social Link
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Platform
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        User
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        URL
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Created At
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($socialLinks as $socialLink)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @php
                                    $platform = strtolower($socialLink->platform);
                                    $iconClass = 'fas fa-link';
                                    if(str_contains($platform, 'facebook')) $iconClass = 'fab fa-facebook';
                                    elseif(str_contains($platform, 'twitter')) $iconClass = 'fab fa-twitter';
                                    elseif(str_contains($platform, 'instagram')) $iconClass = 'fab fa-instagram';
                                    elseif(str_contains($platform, 'linkedin')) $iconClass = 'fab fa-linkedin';
                                    elseif(str_contains($platform, 'github')) $iconClass = 'fab fa-github';
                                    elseif(str_contains($platform, 'youtube')) $iconClass = 'fab fa-youtube';
                                    elseif(str_contains($platform, 'tiktok')) $iconClass = 'fab fa-tiktok';
                                @endphp
                                <i class="{{ $iconClass }} text-xl text-gray-600"></i>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">{{ $socialLink->platform }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $socialLink->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $socialLink->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ $socialLink->url }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-sm">
                            {{ Str::limit($socialLink->url, 40) }}
                            <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $socialLink->created_at ? $socialLink->created_at->format('M d, Y') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.social-links.show', $socialLink) }}" class="text-blue-600 hover:text-blue-900" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.social-links.edit', $socialLink) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.social-links.destroy', $socialLink) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this social link?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        <div class="py-8">
                            <i class="fas fa-share-alt text-gray-400 text-4xl mb-4"></i>
                            <p class="text-lg">No social links found</p>
                            <p class="text-sm">Get started by adding your first social media link.</p>
                            <a href="{{ route('admin.social-links.create') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                <i class="fas fa-plus mr-2"></i>Add Social Link
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($socialLinks->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $socialLinks->links() }}
    </div>
    @endif
</div>
@endsection
