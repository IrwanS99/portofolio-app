@extends('layouts.admin')

@section('page-title', 'Testimonials Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Testimonials Management</h1>
    <a href="{{ route('admin.testimonials.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Testimonial
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($testimonials->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Client & Message
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rating
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($testimonials as $testimonial)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 h-10 w-10">
                                    @if($testimonial->client_photo)
                                        <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $testimonial->client_photo) }}" alt="{{ $testimonial->client_name }}">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                            <i class="fas fa-quote-left text-white"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex-1">
                                    <div class="text-sm font-medium text-gray-900">{{ $testimonial->client_name }}</div>
                                    @if($testimonial->client_position && $testimonial->client_company)
                                        <div class="text-sm text-gray-500">{{ $testimonial->client_position }} at {{ $testimonial->client_company }}</div>
                                    @elseif($testimonial->client_position)
                                        <div class="text-sm text-gray-500">{{ $testimonial->client_position }}</div>
                                    @elseif($testimonial->client_company)
                                        <div class="text-sm text-gray-500">{{ $testimonial->client_company }}</div>
                                    @endif
                                    <div class="text-sm text-gray-600 mt-1">{{ Str::limit($testimonial->message, 80) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($testimonial->user)
                                    @if($testimonial->user->profile_photo)
                                        <img class="h-8 w-8 rounded-full mr-3" src="{{ asset('storage/' . $testimonial->user->profile_photo) }}" alt="{{ $testimonial->user->name }}">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-gray-700">{{ substr($testimonial->user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $testimonial->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $testimonial->user->email }}</div>
                                    </div>
                                @else
                                    <div class="h-8 w-8 rounded-full bg-red-300 flex items-center justify-center mr-3">
                                        <i class="fas fa-user-times text-red-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-red-900">No User Assigned</div>
                                        <div class="text-sm text-red-500">Unassigned testimonial</div>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($testimonial->rating)
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="fas fa-star text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-gray-300"></i>
                                        @endif
                                    @endfor
                                    <span class="ml-2 text-sm text-gray-600">({{ $testimonial->rating }}/5)</span>
                                </div>
                            @else
                                <span class="text-gray-400 text-sm">No rating</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($testimonial->is_featured)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-star mr-1"></i>Featured
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fas fa-comment mr-1"></i>Regular
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.testimonials.show', $testimonial) }}"
                                   class="text-blue-600 hover:text-blue-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this testimonial?')"
                                            class="text-red-600 hover:text-red-900" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-quote-left text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No testimonials found</h3>
            <p class="text-gray-500 mb-4">Get started by adding the first testimonial.</p>
            <a href="{{ route('admin.testimonials.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Testimonial
            </a>
        </div>
    @endif

    @if($testimonials->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $testimonials->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($testimonials->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-quote-left text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Testimonials</p>
                <p class="text-xl font-bold text-gray-900">{{ $testimonials->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-star text-yellow-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Featured</p>
                <p class="text-xl font-bold text-gray-900">{{ $testimonials->where('is_featured', true)->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-chart-line text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Avg Rating</p>
                <p class="text-xl font-bold text-gray-900">
                    @php
                        $avgRating = $testimonials->whereNotNull('rating')->avg('rating');
                    @endphp
                    {{ $avgRating ? number_format($avgRating, 1) : 'N/A' }}
                </p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-calendar text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">This Month</p>
                <p class="text-xl font-bold text-gray-900">{{ $testimonials->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
