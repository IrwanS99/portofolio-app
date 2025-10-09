@extends('layouts.admin')

@section('page-title', 'Projects Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Projects Management</h1>
    <a href="{{ route('admin.projects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Project
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Project
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Owner
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Technologies
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Links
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
                @forelse($projects as $project)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                @if($project->images->count() > 0)
                                    <img class="h-10 w-10 rounded-lg object-cover"
                                         src="{{ asset('storage/' . $project->images->first()->image_path) }}"
                                         alt="{{ $project->title }}"
                                         onerror="this.src='https://via.placeholder.com/40x40/3B82F6/ffffff?text={{ substr($project->title, 0, 1) }}'">
                                @else
                                    <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                        <span class="text-white text-sm font-semibold">{{ substr($project->title, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $project->title }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($project->description, 50) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $project->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $project->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($project->technologies)
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice(explode(',', $project->technologies), 0, 3) as $tech)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                                @if(count(explode(',', $project->technologies)) > 3)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        +{{ count(explode(',', $project->technologies)) - 3 }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">No technologies listed</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <div class="flex space-x-2">
                            @if($project->demo_url)
                                <a href="{{ $project->demo_url }}" target="_blank" class="text-green-600 hover:text-green-900" title="Demo">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            @endif
                            @if($project->repo_url)
                                <a href="{{ $project->repo_url }}" target="_blank" class="text-gray-600 hover:text-gray-900" title="Repository">
                                    <i class="fab fa-github"></i>
                                </a>
                            @endif
                            @if($project->playstore_url)
                                <a href="{{ $project->playstore_url }}" target="_blank" class="text-green-600 hover:text-green-800" title="Google Play Store">
                                    <i class="fab fa-google-play"></i>
                                </a>
                            @endif
                            @if($project->appstore_url)
                                <a href="{{ $project->appstore_url }}" target="_blank" class="text-blue-600 hover:text-blue-800" title="Apple App Store">
                                    <i class="fab fa-app-store-ios"></i>
                                </a>
                            @endif
                            @if(!$project->demo_url && !$project->repo_url && !$project->playstore_url && !$project->appstore_url)
                                <span class="text-gray-400">No links</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $project->created_at ? $project->created_at->format('M d, Y') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="text-blue-600 hover:text-blue-900" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project? All associated images will also be deleted.')">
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
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        <div class="py-8">
                            <i class="fas fa-project-diagram text-gray-400 text-4xl mb-4"></i>
                            <p class="text-lg">No projects found</p>
                            <p class="text-sm">Get started by creating your first project.</p>
                            <a href="{{ route('admin.projects.create') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                <i class="fas fa-plus mr-2"></i>Add Project
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($projects->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $projects->links() }}
    </div>
    @endif
</div>
@endsection
