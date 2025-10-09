@extends('layouts.admin')

@section('page-title', 'Edit Project')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Edit Project</h1>
    <div class="flex space-x-2">
        <a href="{{ route('admin.projects.show', $project) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-eye mr-2"></i>View
        </a>
        <a href="{{ route('admin.projects.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to List
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- User Selection -->
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Project Owner *</label>
                <select name="user_id" id="user_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                    <option value="">Select project owner</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ (old('user_id', $project->user_id) == $user->id) ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Project Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Project Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                       placeholder="Enter project title" required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Project Description -->
        <div class="mt-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Project Description *</label>
            <textarea name="description" id="description" rows="4" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                      placeholder="Describe your project in detail...">{{ old('description', $project->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Technologies -->
        <div class="mt-6">
            <label for="technologies" class="block text-sm font-medium text-gray-700 mb-2">Technologies Used</label>
            <input type="text" name="technologies" id="technologies" value="{{ old('technologies', $project->technologies) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('technologies') border-red-500 @enderror"
                   placeholder="e.g., Laravel, Vue.js, MySQL, Tailwind CSS">
            @error('technologies')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-sm text-gray-500">Separate multiple technologies with commas</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Demo URL -->
            <div>
                <label for="demo_url" class="block text-sm font-medium text-gray-700 mb-2">Demo URL</label>
                <input type="url" name="demo_url" id="demo_url" value="{{ old('demo_url', $project->demo_url) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('demo_url') border-red-500 @enderror"
                       placeholder="https://example.com/demo">
                @error('demo_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Link to live demo or preview</p>
            </div>

            <!-- Repository URL -->
            <div>
                <label for="repo_url" class="block text-sm font-medium text-gray-700 mb-2">Repository URL</label>
                <input type="url" name="repo_url" id="repo_url" value="{{ old('repo_url', $project->repo_url) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('repo_url') border-red-500 @enderror"
                       placeholder="https://github.com/username/repository">
                @error('repo_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Link to source code repository</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Playstore URL -->
            <div>
                <label for="playstore_url" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fab fa-google-play text-green-600 mr-1"></i>Google Play Store URL
                </label>
                <input type="url" name="playstore_url" id="playstore_url" value="{{ old('playstore_url', $project->playstore_url) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('playstore_url') border-red-500 @enderror"
                       placeholder="https://play.google.com/store/apps/details?id=com.example.app">
                @error('playstore_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Link to Google Play Store app</p>
            </div>

            <!-- AppStore URL -->
            <div>
                <label for="appstore_url" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fab fa-app-store-ios text-blue-600 mr-1"></i>Apple App Store URL
                </label>
                <input type="url" name="appstore_url" id="appstore_url" value="{{ old('appstore_url', $project->appstore_url) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('appstore_url') border-red-500 @enderror"
                       placeholder="https://apps.apple.com/app/example-app/id123456789">
                @error('appstore_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Link to Apple App Store app</p>
            </div>
        </div>

        <!-- Current Project Info -->
        <div class="mt-6 bg-gray-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Current Project Info:</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <strong>Created:</strong> {{ $project->created_at->format('M d, Y') }}<br>
                    <strong>Last Updated:</strong> {{ $project->updated_at->format('M d, Y') }}<br>
                    <strong>Images:</strong> {{ $project->images->count() }} uploaded
                </div>
                <div>
                    <strong>Current Links:</strong><br>
                    @if($project->demo_url)
                        <a href="{{ $project->demo_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-external-link-alt mr-1"></i>Demo
                        </a><br>
                    @endif
                    @if($project->repo_url)
                        <a href="{{ $project->repo_url }}" target="_blank" class="text-gray-600 hover:text-gray-800">
                            <i class="fab fa-github mr-1"></i>Repository
                        </a>
                    @endif
                    @if(!$project->demo_url && !$project->repo_url)
                        <span class="text-gray-500">No links set</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Technologies Suggestions -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Popular Technologies:</h4>
            <div class="flex flex-wrap gap-2">
                @php
                    $popularTechs = ['Laravel', 'Vue.js', 'React', 'Angular', 'Node.js', 'PHP', 'JavaScript', 'TypeScript', 'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Docker', 'AWS', 'Tailwind CSS', 'Bootstrap', 'Sass', 'Webpack', 'Git', 'GitHub Actions'];
                @endphp
                @foreach($popularTechs as $tech)
                    <button type="button" class="tech-tag px-3 py-1 bg-white border border-blue-200 text-blue-700 text-sm rounded-full hover:bg-blue-100 transition-colors">
                        {{ $tech }}
                    </button>
                @endforeach
            </div>
            <p class="text-xs text-gray-600 mt-2">Click on tags to add them to technologies field</p>
        </div>

        <!-- Current Technologies Display -->
        @if($project->technologies)
        <div class="mt-6 bg-green-50 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Current Technologies:</h4>
            <div class="flex flex-wrap gap-2">
                @foreach(explode(',', $project->technologies) as $tech)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <i class="fas fa-code mr-1 text-xs"></i>
                        {{ trim($tech) }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Submit Buttons -->
        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('admin.projects.show', $project) }}"
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-save mr-2"></i>Update Project
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Technology tags functionality
    document.querySelectorAll('.tech-tag').forEach(tag => {
        tag.addEventListener('click', function() {
            const techInput = document.getElementById('technologies');
            const techName = this.textContent.trim();
            const currentTechs = techInput.value.trim();

            if (currentTechs === '') {
                techInput.value = techName;
            } else if (!currentTechs.split(',').map(t => t.trim()).includes(techName)) {
                techInput.value = currentTechs + ', ' + techName;
            }

            // Visual feedback
            this.classList.add('bg-blue-200');
            setTimeout(() => {
                this.classList.remove('bg-blue-200');
            }, 200);
        });
    });

    // URL validation and formatting
    document.getElementById('demo_url').addEventListener('blur', function() {
        let url = this.value.trim();
        if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
            this.value = 'https://' + url;
        }
    });

    document.getElementById('repo_url').addEventListener('blur', function() {
        let url = this.value.trim();
        if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
            this.value = 'https://' + url;
        }
    });
</script>
@endpush
@endsection
