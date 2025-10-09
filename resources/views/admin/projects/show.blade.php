@extends('layouts.admin')

@section('page-title', 'View Project')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Project Details</h1>
    <div class="flex space-x-2">
        <a href="{{ route('admin.projects.edit', $project) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit
        </a>
        <a href="{{ route('admin.projects.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to List
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Project Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Project Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-project-diagram text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-xl font-semibold">{{ $project->title }}</h2>
                        <p class="text-blue-100">Project Portfolio</p>
                    </div>
                </div>
            </div>

            <!-- Project Details -->
            <div class="p-6">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <p class="whitespace-pre-line">{{ $project->description }}</p>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Owner</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <div class="flex items-center">
                                @if($project->user->profile_photo)
                                    <img class="h-8 w-8 rounded-full object-cover mr-3" src="{{ asset('storage/' . $project->user->profile_photo) }}" alt="{{ $project->user->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-gray-600 text-sm"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium">{{ $project->user->name }}</div>
                                    <div class="text-gray-500">{{ $project->user->email }}</div>
                                </div>
                            </div>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $project->created_at->format('F d, Y \a\t g:i A') }}
                            <span class="text-gray-500">({{ $project->created_at->diffForHumans() }})</span>
                        </dd>
                    </div>

                    @if($project->technologies)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Technologies Used</dt>
                        <dd class="mt-1">
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-code mr-1 text-xs"></i>
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                            </div>
                        </dd>
                    </div>
                    @endif

                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Project Links</dt>
                        <dd class="mt-1">
                            <div class="flex flex-wrap gap-3">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-external-link-alt mr-2"></i>
                                        Live Demo
                                    </a>
                                @endif
                                @if($project->repo_url)
                                    <a href="{{ $project->repo_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition-colors">
                                        <i class="fab fa-github mr-2"></i>
                                        Source Code
                                    </a>
                                @endif
                                @if($project->playstore_url)
                                    <a href="{{ $project->playstore_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fab fa-google-play mr-2"></i>
                                        Google Play
                                    </a>
                                @endif
                                @if($project->appstore_url)
                                    <a href="{{ $project->appstore_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fab fa-app-store-ios mr-2"></i>
                                        App Store
                                    </a>
                                @endif
                                @if(!$project->demo_url && !$project->repo_url && !$project->playstore_url && !$project->appstore_url)
                                    <span class="text-gray-500 italic">No external links available</span>
                                @endif
                            </div>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $project->updated_at->format('F d, Y \a\t g:i A') }}
                            <span class="text-gray-500">({{ $project->updated_at->diffForHumans() }})</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Total Images</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-images mr-1"></i>
                                {{ $project->images->count() }} {{ Str::plural('image', $project->images->count()) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Project Images -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="fas fa-images mr-2"></i>
                    Project Images
                </h3>
            </div>
            <div class="p-6">
                @if($project->images->count() > 0)
                    <div class="space-y-4">
                        @foreach($project->images as $image)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $image->caption ?? $project->title }}"
                                     class="w-full h-32 object-cover rounded-lg">
                                @if($image->caption)
                                    <div class="mt-2 text-sm text-gray-600">{{ $image->caption }}</div>
                                @endif
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 rounded-lg flex items-center justify-center">
                                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 bg-white text-gray-800 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-expand mr-1"></i>View Full Size
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.project-images.create') }}?project_id={{ $project->id }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-center block">
                            <i class="fas fa-plus mr-2"></i>Add More Images
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-images text-gray-400 text-3xl mb-4"></i>
                        <p class="text-gray-500 mb-4">No images uploaded yet</p>
                        <a href="{{ route('admin.project-images.create') }}?project_id={{ $project->id }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Images
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="mt-6 bg-white rounded-lg shadow">
    <div class="px-6 py-4 flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-900">Actions</h3>
        <div class="flex space-x-2">
            <a href="{{ route('admin.projects.edit', $project) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Project
            </a>
            <a href="{{ route('admin.project-images.index') }}?project={{ $project->id }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded transition-colors">
                <i class="fas fa-images mr-2"></i>Manage Images
            </a>
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project? All associated images will also be deleted.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete Project
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
