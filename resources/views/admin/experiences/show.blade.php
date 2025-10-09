@extends('layouts.admin')

@section('page-title', 'Experience Details')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Experience Details</h1>
            <p class="text-gray-600 mt-1">View detailed information about this work experience</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.experiences.edit', $experience) }}"
               class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Experience
            </a>
            <a href="{{ route('admin.experiences.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Experiences
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Experience Information -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-briefcase mr-2 text-blue-600"></i>Experience Information
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $experience->position }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $experience->company }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                        <p class="text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }} -
                            @if($experience->end_date)
                                {{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                            @else
                                <span class="text-green-600 font-medium">Present</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            @php
                                $start = \Carbon\Carbon::parse($experience->start_date);
                                $end = $experience->end_date ? \Carbon\Carbon::parse($experience->end_date) : \Carbon\Carbon::now();
                                $duration = $start->diff($end);
                                $years = $duration->y;
                                $months = $duration->m;
                            @endphp
                            @if($years > 0)
                                {{ $years }} {{ Str::plural('year', $years) }}
                                @if($months > 0) {{ $months }} {{ Str::plural('month', $months) }} @endif
                            @else
                                {{ $months }} {{ Str::plural('month', $months) }}
                            @endif
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        @if($experience->is_current)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-clock mr-2"></i>Current Position
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-history mr-2"></i>Past Position
                            </span>
                        @endif
                    </div>

                    @if($experience->location)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <p class="text-sm text-gray-900 flex items-center">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                            {{ $experience->location }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($experience->description)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-align-left mr-2 text-green-600"></i>Description
                </h3>
            </div>
            <div class="p-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">{{ $experience->description }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Responsibilities -->
        @if($experience->responsibilities)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-tasks mr-2 text-purple-600"></i>Key Responsibilities
                </h3>
            </div>
            <div class="p-6">
                <div class="prose max-w-none">
                    @php
                        $responsibilities = explode("\n", $experience->responsibilities);
                        $responsibilities = array_filter(array_map('trim', $responsibilities));
                    @endphp
                    <ul class="space-y-2">
                        @foreach($responsibilities as $responsibility)
                            <li class="flex items-start">
                                <i class="fas fa-chevron-right text-purple-500 mt-1 mr-2 text-sm"></i>
                                <span class="text-gray-700">{{ ltrim($responsibility, '•-') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Achievements -->
        @if($experience->achievements)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-trophy mr-2 text-yellow-600"></i>Key Achievements
                </h3>
            </div>
            <div class="p-6">
                <div class="prose max-w-none">
                    @php
                        $achievements = explode("\n", $experience->achievements);
                        $achievements = array_filter(array_map('trim', $achievements));
                    @endphp
                    <ul class="space-y-2">
                        @foreach($achievements as $achievement)
                            <li class="flex items-start">
                                <i class="fas fa-star text-yellow-500 mt-1 mr-2 text-sm"></i>
                                <span class="text-gray-700">{{ ltrim($achievement, '•-') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- User Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-user mr-2 text-blue-600"></i>User Information
                </h3>
            </div>
            <div class="p-6">
                <div class="flex items-center mb-4">
                    @if($experience->user->profile_photo)
                        <img class="h-12 w-12 rounded-full mr-4" src="{{ asset('storage/' . $experience->user->profile_photo) }}" alt="{{ $experience->user->name }}">
                    @else
                        <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                            <span class="text-lg font-medium text-gray-700">{{ substr($experience->user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <p class="font-medium text-gray-900">{{ $experience->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $experience->user->email }}</p>
                    </div>
                </div>

                @if($experience->user->title)
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <p class="text-sm text-gray-900">{{ $experience->user->title }}</p>
                    </div>
                @endif

                @if($experience->user->bio)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                        <p class="text-sm text-gray-600">{{ Str::limit($experience->user->bio, 100) }}</p>
                    </div>
                @endif

                <div class="flex justify-center">
                    <a href="{{ route('admin.users.show', $experience->user) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>View User Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Other User Experiences -->
        @php
            $otherExperiences = $experience->user->experiences()->where('id', '!=', $experience->id)->orderBy('start_date', 'desc')->limit(5)->get();
        @endphp
        @if($otherExperiences->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-briefcase mr-2 text-green-600"></i>Other Experiences
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($otherExperiences as $otherExp)
                    <div class="border-l-4 border-blue-500 pl-4">
                        <a href="{{ route('admin.experiences.show', $otherExp) }}" class="block group">
                            <p class="font-medium text-gray-900 group-hover:text-blue-600">{{ $otherExp->position }}</p>
                            <p class="text-sm text-gray-600">{{ $otherExp->company }}</p>
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($otherExp->start_date)->format('M Y') }} -
                                @if($otherExp->end_date)
                                    {{ \Carbon\Carbon::parse($otherExp->end_date)->format('M Y') }}
                                @else
                                    Present
                                @endif
                            </p>
                        </a>
                    </div>
                    @endforeach
                </div>

                @if($experience->user->experiences()->count() > 6)
                    <div class="text-center mt-4">
                        <a href="{{ route('admin.experiences.index') }}?user={{ $experience->user_id }}"
                           class="text-sm text-blue-600 hover:text-blue-700">
                            View all {{ $experience->user->experiences()->count() }} experiences
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2 text-yellow-600"></i>Quick Actions
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.experiences.edit', $experience) }}"
                   class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Experience
                </a>

                <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this experience? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Experience
                    </button>
                </form>

                <a href="{{ route('admin.experiences.create') }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add New Experience
                </a>
            </div>
        </div>

        <!-- Timeline Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-clock mr-2 text-indigo-600"></i>Timeline
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Created</label>
                    <p class="text-sm text-gray-900">{{ $experience->created_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $experience->created_at->diffForHumans() }}</p>
                </div>

                @if($experience->updated_at != $experience->created_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                    <p class="text-sm text-gray-900">{{ $experience->updated_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $experience->updated_at->diffForHumans() }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
