@extends('layouts.admin')

@section('page-title', 'Experiences Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Experiences Management</h1>
    <a href="{{ route('admin.experiences.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Experience
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($experiences->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Company & Position
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Duration
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($experiences as $experience)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-building text-white"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $experience->position }}</div>
                                    <div class="text-sm text-gray-500">{{ $experience->company }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($experience->user->profile_photo)
                                    <img class="h-8 w-8 rounded-full mr-3" src="{{ asset('storage/' . $experience->user->profile_photo) }}" alt="{{ $experience->user->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <span class="text-sm font-medium text-gray-700">{{ substr($experience->user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $experience->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $experience->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $experience->start_date ? \Carbon\Carbon::parse($experience->start_date)->format('M Y') : 'N/A' }} -
                                @if($experience->end_date)
                                    {{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                                @else
                                    <span class="text-green-600 font-medium">Present</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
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
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($experience->is_current)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-clock mr-1"></i>Current
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fas fa-history mr-1"></i>Past
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.experiences.show', $experience) }}"
                                   class="text-blue-600 hover:text-blue-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.experiences.edit', $experience) }}"
                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this experience?')"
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
            <i class="fas fa-briefcase text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No experiences found</h3>
            <p class="text-gray-500 mb-4">Get started by adding the first work experience.</p>
            <a href="{{ route('admin.experiences.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Experience
            </a>
        </div>
    @endif

    @if($experiences->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $experiences->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($experiences->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-briefcase text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Experiences</p>
                <p class="text-xl font-bold text-gray-900">{{ $experiences->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-clock text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Current Positions</p>
                <p class="text-xl font-bold text-gray-900">{{ $experiences->where('is_current', true)->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-building text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Unique Companies</p>
                <p class="text-xl font-bold text-gray-900">{{ $experiences->pluck('company')->unique()->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-calendar text-orange-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">This Month</p>
                <p class="text-xl font-bold text-gray-900">{{ $experiences->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
