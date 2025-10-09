@extends('layouts.admin')

@section('page-title', 'Project Images Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Project Images Management</h1>
    <a href="{{ route('admin.project-images.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Upload New Image
    </a>
</div>

<!-- Filter by Project -->
<div class="mb-6">
    <form method="GET" action="{{ route('admin.project-images.index') }}" class="flex items-center space-x-4">
        <div class="flex-1 max-w-md">
            <select name="project" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Projects</option>
                @php
                    $projects = \App\Models\Project::with('user')->get();
                @endphp
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ request('project') == $project->id ? 'selected' : '' }}>
                        {{ $project->title }} ({{ $project->user->name }})
                    </option>
                @endforeach
            </select>
        </div>
        @if(request('project'))
            <a href="{{ route('admin.project-images.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-times mr-2"></i>Clear Filter
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($projectImages->count() > 0)
        <!-- Grid View for Images -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($projectImages as $projectImage)
                <div class="group relative bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow duration-200">
                    <!-- Image -->
                    <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                        <img src="{{ asset('storage/' . $projectImage->image_path) }}"
                             alt="{{ $projectImage->caption ?? $projectImage->project->title }}"
                             class="w-full h-48 object-cover">
                        <!-- Overlay on hover -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-200 flex items-center justify-center">
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex space-x-2">
                                <a href="{{ route('admin.project-images.show', $projectImage) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.project-images.edit', $projectImage) }}"
                                   class="bg-yellow-600 hover:bg-yellow-700 text-white p-2 rounded-full">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.project-images.destroy', $projectImage) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this image?')"
                                            class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-full">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Image Info -->
                    <div class="p-4">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0 h-8 w-8">
                                @if($projectImage->project->images->count() > 0 && $projectImage->project->images->first()->id != $projectImage->id)
                                    <img class="h-8 w-8 rounded object-cover" src="{{ asset('storage/' . $projectImage->project->images->first()->image_path) }}" alt="{{ $projectImage->project->title }}">
                                @else
                                    <div class="h-8 w-8 rounded bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-project-diagram text-white text-xs"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $projectImage->project->title }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $projectImage->project->user->name }}</p>
                            </div>
                        </div>

                        @if($projectImage->caption)
                            <p class="text-sm text-gray-600 mb-2">{{ Str::limit($projectImage->caption, 50) }}</p>
                        @else
                            <p class="text-sm text-gray-400 italic mb-2">No caption</p>
                        @endif

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $projectImage->created_at ? $projectImage->created_at->format('M d, Y') : 'N/A' }}</span>
                            <span>{{ number_format(Storage::disk('public')->size($projectImage->image_path) / 1024, 1) }} KB</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <i class="fas fa-images text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No project images found</h3>
            @if(request('project'))
                <p class="text-gray-500 mb-4">No images found for the selected project.</p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('admin.project-images.create') }}?project_id={{ request('project') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-plus mr-2"></i>Upload Image for This Project
                    </a>
                    <a href="{{ route('admin.project-images.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-list mr-2"></i>View All Images
                    </a>
                </div>
            @else
                <p class="text-gray-500 mb-4">Get started by uploading your first project image.</p>
                <a href="{{ route('admin.project-images.create') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Upload Image
                </a>
            @endif
        </div>
    @endif

    @if($projectImages->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $projectImages->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($projectImages->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-images text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Images</p>
                <p class="text-xl font-bold text-gray-900">{{ $projectImages->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-project-diagram text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Projects with Images</p>
                <p class="text-xl font-bold text-gray-900">{{ $projectImages->pluck('project_id')->unique()->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-file-image text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">With Captions</p>
                <p class="text-xl font-bold text-gray-900">{{ $projectImages->whereNotNull('caption')->where('caption', '!=', '')->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-calendar text-orange-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">This Month</p>
                <p class="text-xl font-bold text-gray-900">{{ $projectImages->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
