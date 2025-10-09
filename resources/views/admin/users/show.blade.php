@extends('layouts.admin')

@section('page-title', 'User Profile')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">User Profile</h1>
        <p class="text-gray-600 mt-1">View detailed user information and portfolio data</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit User
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Users
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- User Information -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Profile Card -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-8 text-center">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover mx-auto mb-4 border-4 border-white">
                @else
                    <div class="h-24 w-24 rounded-full bg-white flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl font-medium text-gray-700">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                @endif
                <h2 class="text-xl font-semibold text-white">{{ $user->name }}</h2>
                <p class="text-blue-100">{{ $user->email }}</p>
            </div>

            <div class="p-6 space-y-4">
                @if($user->phone)
                    <div class="flex items-center">
                        <i class="fas fa-phone text-gray-400 mr-3"></i>
                        <span class="text-gray-700">{{ $user->phone }}</span>
                    </div>
                @endif

                <div class="flex items-center">
                    <i class="fas fa-calendar text-gray-400 mr-3"></i>
                    <span class="text-gray-700">Joined {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</span>
                </div>

                <div class="flex items-center">
                    <i class="fas fa-clock text-gray-400 mr-3"></i>
                    <span class="text-gray-700">{{ $user->created_at ? $user->created_at->diffForHumans() : 'N/A' }}</span>
                </div>

                @if($user->bio)
                    <div class="pt-4 border-t">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Bio</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $user->bio }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Profile
                </a>

                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Portfolio Data -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Portfolio Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $user->socialLinks->count() }}</div>
                <div class="text-sm text-gray-600">Social Links</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $user->skills->count() }}</div>
                <div class="text-sm text-gray-600">Skills</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $user->projects->count() }}</div>
                <div class="text-sm text-gray-600">Projects</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $user->experiences->count() }}</div>
                <div class="text-sm text-gray-600">Experiences</div>
            </div>
        </div>

        <!-- Recent Projects -->
        @if($user->projects->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Recent Projects</h3>
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($user->projects->take(3) as $project)
                        <div class="flex items-start border-b border-gray-100 pb-4 last:border-b-0 last:pb-0">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $project->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($project->description, 100) }}</p>
                                @if($project->technologies)
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach(explode(',', $project->technologies) as $tech)
                                            <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ trim($tech) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4 flex space-x-2">
                                @if($project->demo_url)
                                    <a href="{{ $project->demo_url }}" target="_blank" class="text-blue-600 hover:text-blue-800" title="View Demo">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @endif
                                @if($project->repo_url)
                                    <a href="{{ $project->repo_url }}" target="_blank" class="text-gray-600 hover:text-gray-800" title="View Repository">
                                        <i class="fab fa-github"></i>
                                    </a>
                                @endif
                                @if($project->playstore_url)
                                    <a href="{{ $project->playstore_url }}" target="_blank" class="text-green-600 hover:text-green-800" title="Download on Google Play">
                                        <i class="fab fa-google-play"></i>
                                    </a>
                                @endif
                                @if($project->appstore_url)
                                    <a href="{{ $project->appstore_url }}" target="_blank" class="text-gray-900 hover:text-gray-700" title="Download on App Store">
                                        <i class="fab fa-app-store-ios"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Skills -->
        @if($user->skills->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Skills</h3>
                <a href="{{ route('admin.skills.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($user->skills->take(8) as $skill)
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-900">{{ $skill->name }}</span>
                            <div class="flex items-center">
                                <div class="w-20 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600">{{ $skill->level }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Recent Experience -->
        @if($user->experiences->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Work Experience</h3>
                <a href="{{ route('admin.experiences.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($user->experiences->take(3) as $experience)
                        <div class="border-l-4 border-blue-500 pl-4">
                            <h4 class="font-medium text-gray-900">{{ $experience->position }}</h4>
                            <p class="text-sm text-gray-600">{{ $experience->company }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $experience->start_date ? $experience->start_date->format('M Y') : 'N/A' }} -
                                {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                            </p>
                            @if($experience->description)
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($experience->description, 150) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Education -->
        @if($user->educations->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Education</h3>
                <a href="{{ route('admin.educations.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($user->educations->take(3) as $education)
                        <div class="border-l-4 border-green-500 pl-4">
                            <h4 class="font-medium text-gray-900">{{ $education->degree }}</h4>
                            <p class="text-sm text-gray-600">{{ $education->institution }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $education->start_year ?? 'N/A' }} -
                                {{ $education->end_year ?? 'Present' }}
                            </p>
                            @if($education->description)
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($education->description, 150) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Social Links -->
        @if($user->socialLinks->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Social Links</h3>
                <a href="{{ route('admin.social-links.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($user->socialLinks as $socialLink)
                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fab fa-{{ strtolower($socialLink->platform) }} text-lg mr-3 text-gray-600"></i>
                                <span class="font-medium text-gray-900">{{ $socialLink->platform }}</span>
                            </div>
                            <a href="{{ $socialLink->url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
