@extends('layouts.admin')

@section('title', 'Education Details')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Education Details</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.educations.edit', $education) }}"
                   class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('admin.educations.index') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Education Information -->
            <div class="space-y-6">
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-graduation-cap text-blue-600 mr-2"></i>
                        Education Information
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Institution</label>
                            <p class="text-gray-900 font-medium">{{ $education->institution }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Degree</label>
                            <p class="text-gray-900">{{ $education->degree }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Field of Study</label>
                            <p class="text-gray-900">{{ $education->field_of_study ?? 'Not specified' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Duration</label>
                            <div class="flex items-center space-x-2">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $education->start_year }}
                                </span>
                                <span class="text-gray-400">to</span>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $education->end_year ?? 'Present' }}
                                </span>
                            </div>
                            @if($education->start_year && $education->end_year)
                                <p class="text-sm text-gray-500 mt-1">
                                    Duration: {{ $education->end_year - $education->start_year }} year(s)
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            <div class="space-y-6">
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user text-green-600 mr-2"></i>
                        Associated User
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name</label>
                            <p class="text-gray-900 font-medium">{{ $education->user->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="text-gray-900">{{ $education->user->email }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Profile</label>
                            <a href="{{ route('admin.users.show', $education->user) }}"
                               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                View User Profile
                                <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Metadata -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                        Record Information
                    </h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="text-gray-900">{{ $education->created_at->format('M d, Y \\a\\t H:i') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="text-gray-900">{{ $education->updated_at->format('M d, Y \\a\\t H:i') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">ID:</span>
                            <span class="text-gray-900 font-mono">#{{ $education->id }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
            <form action="{{ route('admin.educations.destroy', $education) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this education? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete Education
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
