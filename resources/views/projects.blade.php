@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">My Projects</h1>
        <p class="text-xl text-gray-200">A showcase of my work and personal projects</p>
    </div>
</section>

<!-- Projects Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <!-- Project Image -->
                        <div class="relative h-48 bg-gray-200">
                            @if($project->images->first())
                                <img src="{{ asset('storage/' . $project->images->first()->image_path) }}"
                                     alt="{{ $project->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500">
                                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Project Type Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                    Project
                                </span>
                            </div>
                        </div>

                        <!-- Project Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $project->title }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $project->description }}</p>

                            <!-- Technologies -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 flex-wrap">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank"
                                       class="flex-1 min-w-0 bg-blue-600 text-white text-center px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Live Demo
                                    </a>
                                @endif
                                @if($project->repo_url)
                                    <a href="{{ $project->repo_url }}" target="_blank"
                                       class="flex-1 min-w-0 border border-gray-300 text-gray-700 text-center px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                        </svg>
                                        Code
                                    </a>
                                @endif
                                @if($project->playstore_url)
                                    <a href="{{ $project->playstore_url }}" target="_blank"
                                       class="flex-1 min-w-0 bg-green-600 text-white text-center px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors"
                                       title="Download on Google Play">
                                        <i class="fab fa-google-play mr-1"></i>Play Store
                                    </a>
                                @endif
                                @if($project->appstore_url)
                                    <a href="{{ $project->appstore_url }}" target="_blank"
                                       class="flex-1 min-w-0 bg-gray-900 text-white text-center px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors"
                                       title="Download on App Store">
                                        <i class="fab fa-app-store-ios mr-1"></i>App Store
                                    </a>
                                @endif
                            </div>

                            <!-- View Details Button -->
                            <button onclick="openProjectModal({{ $project->id }})"
                                    class="w-full mt-3 bg-gray-100 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($projects->hasPages())
                <div class="mt-12">
                    {{ $projects->links() }}
                </div>
            @endif

        @else
            <div class="text-center py-16">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Projects Yet</h3>
                <p class="text-gray-500">Projects will be displayed here once they are added.</p>
            </div>
        @endif
    </div>
</section>

<!-- Project Modal -->
<div id="projectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-6">
                <h2 id="modalTitle" class="text-2xl font-bold text-gray-900"></h2>
                <button onclick="closeProjectModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div id="modalContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const projects = {!! json_encode($projects->map(function($project) {
        return [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
            'technologies' => $project->technologies,
            'demo_url' => $project->demo_url,
            'repo_url' => $project->repo_url,
            'images' => $project->images->map(function($image) {
                return asset('storage/' . $image->image_path);
            })->toArray()
        ];
    })->toArray()) !!};

    function openProjectModal(projectId) {
        const project = projects.find(p => p.id === projectId);
        if (!project) return;

        document.getElementById('modalTitle').textContent = project.title;

        const modalContent = document.getElementById('modalContent');
        modalContent.innerHTML = `
            <!-- Project Images Gallery -->
            ${project.images.length > 0 ? `
                <div class="mb-6">
                    <div class="grid grid-cols-1 ${project.images.length > 1 ? 'md:grid-cols-2' : ''} gap-4">
                        ${project.images.map(image => `
                            <img src="${image}" alt="${project.title}" class="w-full rounded-lg">
                        `).join('')}
                    </div>
                </div>
            ` : ''}

            <!-- Project Description -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-600 whitespace-pre-line">${project.description}</p>
            </div>

            <!-- Technologies -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Technologies Used</h3>
                <div class="flex flex-wrap gap-2">
                    ${project.technologies.split(',').map(tech => `
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">${tech.trim()}</span>
                    `).join('')}
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                ${project.demo_url ? `
                    <a href="${project.demo_url}" target="_blank"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        View Live Demo
                    </a>
                ` : ''}
                ${project.repo_url ? `
                    <a href="${project.repo_url}" target="_blank"
                       class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                        View Source Code
                    </a>
                ` : ''}
            </div>
        `;

        document.getElementById('projectModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeProjectModal() {
        document.getElementById('projectModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Close modal when clicking outside
    document.getElementById('projectModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeProjectModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeProjectModal();
        }
    });
</script>
@endpush
