@extends('layouts.admin')

@section('page-title', 'Project Image Details')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Project Image Details</h1>
            <p class="text-gray-600 mt-1">View and manage project image information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.project-images.edit', $projectImage) }}"
               class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Image
            </a>
            <a href="{{ route('admin.project-images.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Images
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Image Display -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Image Header -->
            <div class="bg-gray-50 px-6 py-4 border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-image mr-2 text-blue-600"></i>Project Image
                    </h2>
                    <div class="flex space-x-2">
                        <a href="{{ asset('storage/' . $projectImage->image_path) }}"
                           target="_blank"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition-colors">
                            <i class="fas fa-external-link-alt mr-1"></i>Full Size
                        </a>
                        <a href="{{ asset('storage/' . $projectImage->image_path) }}"
                           download="{{ basename($projectImage->image_path) }}"
                           class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">
                            <i class="fas fa-download mr-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>

            <!-- Image Container -->
            <div class="p-6">
                <div class="relative bg-gray-100 rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/' . $projectImage->image_path) }}"
                         alt="{{ $projectImage->caption ?? $projectImage->project->title }}"
                         class="w-full h-auto max-h-96 object-contain mx-auto"
                         id="main-image">

                    <!-- Image Overlay Info -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                        <div class="text-white">
                            @if($projectImage->caption)
                                <p class="text-sm font-medium">{{ $projectImage->caption }}</p>
                            @else
                                <p class="text-sm text-gray-300 italic">No caption provided</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Image Actions -->
                <div class="mt-4 flex justify-center space-x-3">
                    <button onclick="zoomIn()" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded transition-colors">
                        <i class="fas fa-search-plus"></i>
                    </button>
                    <button onclick="zoomOut()" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded transition-colors">
                        <i class="fas fa-search-minus"></i>
                    </button>
                    <button onclick="resetZoom()" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded transition-colors">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Other Images from Same Project -->
        @php
            $otherImages = $projectImage->project->images()->where('id', '!=', $projectImage->id)->get();
        @endphp
        @if($otherImages->count() > 0)
        <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-images mr-2 text-purple-600"></i>Other Images from This Project
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($otherImages as $otherImage)
                    <div class="group relative">
                        <a href="{{ route('admin.project-images.show', $otherImage) }}" class="block">
                            <img src="{{ asset('storage/' . $otherImage->image_path) }}"
                                 alt="{{ $otherImage->caption ?? 'Project image' }}"
                                 class="w-full h-24 object-cover rounded-lg border-2 border-transparent group-hover:border-blue-500 transition-all">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-lg transition-all flex items-center justify-center">
                                <i class="fas fa-eye text-white opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Image Information Sidebar -->
    <div class="space-y-6">
        <!-- Project Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-project-diagram mr-2 text-green-600"></i>Project Information
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Project Title</label>
                    <div class="flex items-center">
                        @if($projectImage->project->images->count() > 0)
                            <img class="h-8 w-8 rounded object-cover mr-3" src="{{ asset('storage/' . $projectImage->project->images->first()->image_path) }}" alt="{{ $projectImage->project->title }}">
                        @else
                            <div class="h-8 w-8 rounded bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                <i class="fas fa-project-diagram text-white text-xs"></i>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $projectImage->project->title }}</p>
                            <p class="text-xs text-gray-500">{{ $projectImage->project->user->name }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <p class="text-sm text-gray-600">{{ Str::limit($projectImage->project->description, 100) ?? 'No description available' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Technologies</label>
                    @if($projectImage->project->technologies)
                        <div class="flex flex-wrap gap-1">
                            @foreach(explode(',', $projectImage->project->technologies) as $tech)
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 italic">No technologies specified</p>
                    @endif
                </div>

                <div class="flex justify-center pt-2">
                    <a href="{{ route('admin.projects.show', $projectImage->project) }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>View Project
                    </a>
                </div>
            </div>
        </div>

        <!-- Image Details -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>Image Details
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File Name</label>
                    <p class="text-sm text-gray-900 break-all">{{ basename($projectImage->image_path) }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File Size</label>
                    <p class="text-sm text-gray-900">
                        {{ number_format(Storage::disk('public')->size($projectImage->image_path) / 1024, 1) }} KB
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                    <p class="text-sm text-gray-900">{{ $projectImage->display_order ?? 0 }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Uploaded</label>
                    <p class="text-sm text-gray-900">{{ $projectImage->created_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $projectImage->created_at->diffForHumans() }}</p>
                </div>

                @if($projectImage->updated_at != $projectImage->created_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Modified</label>
                    <p class="text-sm text-gray-900">{{ $projectImage->updated_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $projectImage->updated_at->diffForHumans() }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2 text-yellow-600"></i>Quick Actions
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.project-images.edit', $projectImage) }}"
                   class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Image
                </a>

                <form action="{{ route('admin.project-images.destroy', $projectImage) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this image? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Image
                    </button>
                </form>

                <a href="{{ route('admin.project-images.create') }}?project_id={{ $projectImage->project_id }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Another Image
                </a>
            </div>
        </div>
    </div>
</div>

<script>
let currentZoom = 1;
const maxZoom = 3;
const minZoom = 0.5;
const zoomStep = 0.2;

function zoomIn() {
    if (currentZoom < maxZoom) {
        currentZoom += zoomStep;
        applyZoom();
    }
}

function zoomOut() {
    if (currentZoom > minZoom) {
        currentZoom -= zoomStep;
        applyZoom();
    }
}

function resetZoom() {
    currentZoom = 1;
    applyZoom();
}

function applyZoom() {
    const image = document.getElementById('main-image');
    image.style.transform = `scale(${currentZoom})`;
    image.style.transformOrigin = 'center';
    image.style.transition = 'transform 0.2s ease';
}

// Image keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.target.tagName.toLowerCase() === 'input' || e.target.tagName.toLowerCase() === 'textarea') {
        return;
    }

    switch(e.key) {
        case '+':
        case '=':
            e.preventDefault();
            zoomIn();
            break;
        case '-':
            e.preventDefault();
            zoomOut();
            break;
        case '0':
            e.preventDefault();
            resetZoom();
            break;
    }
});
</script>
@endsection
