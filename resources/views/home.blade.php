@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Hi, I'm <span class="text-yellow-400">{{ $user->name ?? 'Your Name' }}</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-200">
                    {{ $user->bio ?? 'Full Stack Developer & Tech Enthusiast' }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}" class="bg-yellow-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition-colors">
                        View My Work
                    </a>
                    <a href="{{ route('contact') }}" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition-colors">
                        Get In Touch
                    </a>
                </div>
            </div>
            <div class="text-center">
                @if($user->profile_photo ?? false)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}"
                         class="w-64 h-64 md:w-80 md:h-80 rounded-full mx-auto object-cover border-4 border-white shadow-2xl">
                @else
                    <div class="w-64 h-64 md:w-80 md:h-80 rounded-full mx-auto bg-gray-300 flex items-center justify-center border-4 border-white shadow-2xl">
                        <span class="text-6xl text-gray-600">👨‍💻</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Skills Preview Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Technical Skills</h2>
            <p class="text-lg text-gray-600">Technologies I work with</p>
        </div>

        @if($skills->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($skills->take(8) as $skill)
                    <div class="text-center p-4 bg-gray-50 rounded-lg hover:shadow-md transition-shadow">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $skill->name }}</h3>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                        </div>
                        <span class="text-sm text-gray-600 mt-1 block">{{ $skill->level }}%</span>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('skills') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    View All Skills
                </a>
            </div>
        @else
            <div class="text-center text-gray-500">
                <p>No skills added yet.</p>
            </div>
        @endif
    </div>
</section>

<!-- Recent Projects Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Recent Projects</h2>
            <p class="text-lg text-gray-600">Some of my latest work</p>
        </div>

        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects->take(3) as $project)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        @if($project->images->first())
                            <img src="{{ asset('storage/' . $project->images->first()->image_path) }}"
                                 alt="{{ $project->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif

                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $project->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($project->description, 100) }}</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                            <div class="flex gap-2 flex-wrap">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank"
                                       class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition-colors flex items-center">
                                        <i class="fas fa-external-link-alt mr-1"></i>Live Demo
                                    </a>
                                @endif
                                @if($project->repo_url)
                                    <a href="{{ $project->repo_url }}" target="_blank"
                                       class="border border-gray-300 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-50 transition-colors flex items-center">
                                        <i class="fab fa-github mr-1"></i>Source Code
                                    </a>
                                @endif
                                @if($project->playstore_url)
                                    <a href="{{ $project->playstore_url }}" target="_blank"
                                       class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 transition-colors flex items-center"
                                       title="Download on Google Play">
                                        <i class="fab fa-google-play mr-1"></i>Play Store
                                    </a>
                                @endif
                                @if($project->appstore_url)
                                    <a href="{{ $project->appstore_url }}" target="_blank"
                                       class="bg-gray-900 text-white px-4 py-2 rounded text-sm hover:bg-gray-800 transition-colors flex items-center"
                                       title="Download on App Store">
                                        <i class="fab fa-app-store-ios mr-1"></i>App Store
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('projects') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    View All Projects
                </a>
            </div>
        @else
            <div class="text-center text-gray-500">
                <p>No projects added yet.</p>
            </div>
        @endif
    </div>
</section>

<!-- Social Links Section -->
@if($socialLinks->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8">Let's Connect</h2>
        <div class="flex justify-center gap-6">
            @foreach($socialLinks as $social)
                <a href="{{ $social->url }}" target="_blank"
                   class="bg-gray-100 hover:bg-gray-200 p-4 rounded-full transition-colors">
                    <span class="text-xl">{{ $social->platform }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
