@extends('layouts.admin')

@section('page-title', 'Testimonial Details')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Testimonial Details</h1>
            <p class="text-gray-600 mt-1">View detailed testimonial information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
               class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Testimonial
            </a>
            <a href="{{ route('admin.testimonials.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Testimonials
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Testimonial Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Testimonial Message -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-quote-left mr-2 text-indigo-600"></i>Testimonial Message
                </h2>
            </div>
            <div class="p-6">
                <div class="relative">
                    <div class="absolute top-0 left-0 text-6xl text-indigo-200 leading-none">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <div class="relative pl-16">
                        <blockquote class="text-lg text-gray-700 leading-relaxed italic">
                            {{ $testimonial->message }}
                        </blockquote>

                        <div class="mt-6 flex items-center">
                            @if($testimonial->client_photo)
                                <img class="h-12 w-12 rounded-full object-cover mr-4" src="{{ asset('storage/' . $testimonial->client_photo) }}" alt="{{ $testimonial->client_name }}">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mr-4">
                                    <span class="text-white font-medium">{{ substr($testimonial->client_name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-900">{{ $testimonial->client_name }}</div>
                                @if($testimonial->client_position && $testimonial->client_company)
                                    <div class="text-sm text-gray-600">{{ $testimonial->client_position }} at {{ $testimonial->client_company }}</div>
                                @elseif($testimonial->client_position)
                                    <div class="text-sm text-gray-600">{{ $testimonial->client_position }}</div>
                                @elseif($testimonial->client_company)
                                    <div class="text-sm text-gray-600">{{ $testimonial->client_company }}</div>
                                @endif
                            </div>
                        </div>

                        @if($testimonial->rating)
                            <div class="mt-4 flex items-center">
                                <div class="flex items-center mr-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="fas fa-star text-yellow-400 text-lg"></i>
                                        @else
                                            <i class="far fa-star text-gray-300 text-lg"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">({{ $testimonial->rating }}/5 stars)</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        @if($testimonial->project_reference)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-project-diagram mr-2 text-green-600"></i>Project Reference
                </h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700">{{ $testimonial->project_reference }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Client Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-user mr-2 text-blue-600"></i>Client Information
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center mb-4">
                    @if($testimonial->client_photo)
                        <img class="h-24 w-24 rounded-full object-cover mx-auto mb-4" src="{{ asset('storage/' . $testimonial->client_photo) }}" alt="{{ $testimonial->client_name }}">
                    @else
                        <div class="h-24 w-24 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mx-auto mb-4">
                            <span class="text-white text-2xl font-medium">{{ substr($testimonial->client_name, 0, 1) }}</span>
                        </div>
                    @endif
                    <h4 class="text-lg font-medium text-gray-900">{{ $testimonial->client_name }}</h4>
                </div>

                @if($testimonial->client_position)
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                        <p class="text-sm text-gray-900">{{ $testimonial->client_position }}</p>
                    </div>
                @endif

                @if($testimonial->client_company)
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                        <p class="text-sm text-gray-900">{{ $testimonial->client_company }}</p>
                    </div>
                @endif

                @if($testimonial->client_email)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <a href="mailto:{{ $testimonial->client_email }}" class="text-sm text-blue-600 hover:text-blue-800">
                            {{ $testimonial->client_email }}
                        </a>
                    </div>
                @endif

                <!-- Status -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    @if($testimonial->is_featured)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                            <i class="fas fa-star mr-2"></i>Featured
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            <i class="fas fa-comment mr-2"></i>Regular
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-user-tie mr-2 text-green-600"></i>Portfolio Owner
                </h3>
            </div>
            <div class="p-6">
                @if($testimonial->user)
                    <div class="flex items-center mb-4">
                        @if($testimonial->user->profile_photo)
                            <img class="h-12 w-12 rounded-full mr-4" src="{{ asset('storage/' . $testimonial->user->profile_photo) }}" alt="{{ $testimonial->user->name }}">
                        @else
                            <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                                <span class="text-lg font-medium text-gray-700">{{ substr($testimonial->user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900">{{ $testimonial->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $testimonial->user->email }}</p>
                        </div>
                    </div>

                    <div class="flex justify-center">
                        <a href="{{ route('admin.users.show', $testimonial->user) }}"
                           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>View User Profile
                        </a>
                    </div>
                @else
                    <div class="flex items-center justify-center py-8">
                        <div class="text-center">
                            <div class="h-12 w-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-user-times text-red-600 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-red-900">No User Assigned</p>
                            <p class="text-xs text-red-500">This testimonial needs to be assigned to a user</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2 text-orange-600"></i>Quick Actions
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                   class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Testimonial
                </a>

                @if(!$testimonial->is_featured)
                    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_featured" value="1">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-star mr-2"></i>Mark as Featured
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Testimonial
                    </button>
                </form>

                <a href="{{ route('admin.testimonials.create') }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add New Testimonial
                </a>
            </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-clock mr-2 text-indigo-600"></i>Timeline
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Created</label>
                    <p class="text-sm text-gray-900">{{ $testimonial->created_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $testimonial->created_at->diffForHumans() }}</p>
                </div>

                @if($testimonial->updated_at != $testimonial->created_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                    <p class="text-sm text-gray-900">{{ $testimonial->updated_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $testimonial->updated_at->diffForHumans() }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
