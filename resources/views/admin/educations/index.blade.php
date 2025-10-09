@extends('layouts.admin')

@section('page-title', 'Education Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Education Management</h1>
    <a href="{{ route('admin.educations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Education
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($educations->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Institution & Degree
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Period
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Grade
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($educations as $education)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-green-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-white"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $education->degree }}</div>
                                    <div class="text-sm text-gray-500">{{ $education->institution }}</div>
                                    @if($education->field_of_study)
                                        <div class="text-xs text-gray-400">{{ $education->field_of_study }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($education->user->profile_photo)
                                    <img class="h-8 w-8 rounded-full mr-3" src="{{ asset('storage/' . $education->user->profile_photo) }}" alt="{{ $education->user->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <span class="text-sm font-medium text-gray-700">{{ substr($education->user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $education->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $education->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $education->start_date ? \Carbon\Carbon::parse($education->start_date)->format('M Y') : 'N/A' }} -
                                @if($education->end_date)
                                    {{ \Carbon\Carbon::parse($education->end_date)->format('M Y') }}
                                @else
                                    <span class="text-green-600 font-medium">Present</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($education->grade)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $education->grade }}
                                </span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.educations.show', $education) }}"
                                   class="text-blue-600 hover:text-blue-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.educations.edit', $education) }}"
                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.educations.destroy', $education) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this education record?')"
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
            <i class="fas fa-graduation-cap text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No education records found</h3>
            <p class="text-gray-500 mb-4">Get started by adding the first education record.</p>
            <a href="{{ route('admin.educations.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Education
            </a>
        </div>
    @endif

    @if($educations->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $educations->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($educations->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-graduation-cap text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Records</p>
                <p class="text-xl font-bold text-gray-900">{{ $educations->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-university text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Institutions</p>
                <p class="text-xl font-bold text-gray-900">{{ $educations->pluck('institution')->unique()->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-award text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">With Grades</p>
                <p class="text-xl font-bold text-gray-900">{{ $educations->whereNotNull('grade')->where('grade', '!=', '')->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-clock text-orange-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">In Progress</p>
                <p class="text-xl font-bold text-gray-900">{{ $educations->whereNull('end_date')->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
