@extends('layouts.admin')

@section('page-title', 'Certification Details')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Certification Details</h1>
            <p class="text-gray-600 mt-1">View detailed certification information</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.certifications.edit', $certification) }}"
               class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Certification
            </a>
            <a href="{{ route('admin.certifications.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Certifications
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Certification Information -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-certificate mr-2 text-yellow-600"></i>Certification Information
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Certification Name</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $certification->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Issuer</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $certification->issuer }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                        <p class="text-sm text-gray-900">{{ $certification->year }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Certificate URL</label>
                        @if($certification->certificate_url)
                            <a href="{{ $certification->certificate_url }}" target="_blank"
                               class="text-blue-600 hover:text-blue-800 text-sm break-all">
                                {{ $certification->certificate_url }}
                                <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        @else
                                                    @else
                            <p class="text-sm text-gray-400">No certificate URL provided</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>

                    @if($certification->credential_id)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Credential ID</label>
                        <p class="text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">{{ $certification->credential_id }}</p>
                    </div>
                    @endif

                    @if($certification->credential_url)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Credential URL</label>
                        <a href="{{ $certification->credential_url }}" target="_blank"
                           class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            View Certificate
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Status Badge -->
                <div class="mt-6 flex justify-start">
                    @if($certification->expiry_date)
                        @php
                            $isExpired = \Carbon\Carbon::parse($certification->expiry_date)->isPast();
                            $isExpiringSoon = \Carbon\Carbon::parse($certification->expiry_date)->diffInDays(now()) <= 30;
                        @endphp
                        @if($isExpired)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-2"></i>Expired
                            </span>
                        @elseif($isExpiringSoon)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Expiring Soon
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-2"></i>Valid
                            </span>
                        @endif
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-infinity mr-2"></i>No Expiry
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($certification->description)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-align-left mr-2 text-green-600"></i>Description
                </h3>
            </div>
            <div class="p-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">{{ $certification->description }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Skills Covered -->
        @if($certification->skills_covered)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-cogs mr-2 text-purple-600"></i>Skills Covered
                </h3>
            </div>
            <div class="p-6">
                <div class="flex flex-wrap gap-2">
                    @foreach(explode(',', $certification->skills_covered) as $skill)
                        <span class="inline-block bg-purple-100 text-purple-800 text-sm px-3 py-1 rounded-full">
                            {{ trim($skill) }}
                        </span>
                    @endforeach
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
                    @if($certification->user->profile_photo)
                        <img class="h-12 w-12 rounded-full mr-4" src="{{ asset('storage/' . $certification->user->profile_photo) }}" alt="{{ $certification->user->name }}">
                    @else
                        <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                            <span class="text-lg font-medium text-gray-700">{{ substr($certification->user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <p class="font-medium text-gray-900">{{ $certification->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $certification->user->email }}</p>
                    </div>
                </div>

                @if($certification->user->title)
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <p class="text-sm text-gray-900">{{ $certification->user->title }}</p>
                    </div>
                @endif

                <div class="flex justify-center">
                    <a href="{{ route('admin.users.show', $certification->user) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>View User Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Other User Certifications -->
        @php
            $otherCertifications = $certification->user->certifications()->where('id', '!=', $certification->id)->orderBy('issue_date', 'desc')->limit(5)->get();
        @endphp
        @if($otherCertifications->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-certificate mr-2 text-yellow-600"></i>Other Certifications
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($otherCertifications as $otherCert)
                    <div class="border-l-4 border-yellow-500 pl-4">
                        <a href="{{ route('admin.certifications.show', $otherCert) }}" class="block group">
                            <p class="font-medium text-gray-900 group-hover:text-blue-600">{{ $otherCert->name }}</p>
                            <p class="text-sm text-gray-600">{{ $otherCert->issuing_organization }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($otherCert->issue_date)->format('M Y') }}</p>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2 text-orange-600"></i>Quick Actions
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.certifications.edit', $certification) }}"
                   class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Certification
                </a>

                @if($certification->credential_url)
                    <a href="{{ $certification->credential_url }}" target="_blank"
                       class="block w-full bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>View Certificate
                    </a>
                @endif

                <form action="{{ route('admin.certifications.destroy', $certification) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this certification? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Certification
                    </button>
                </form>

                <a href="{{ route('admin.certifications.create') }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add New Certification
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
                    <p class="text-sm text-gray-900">{{ $certification->created_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $certification->created_at->diffForHumans() }}</p>
                </div>

                @if($certification->updated_at != $certification->created_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                    <p class="text-sm text-gray-900">{{ $certification->updated_at->format('M d, Y \a\t g:i A') }}</p>
                    <p class="text-xs text-gray-500">{{ $certification->updated_at->diffForHumans() }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
