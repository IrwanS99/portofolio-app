@extends('layouts.app')

@section('title', 'Experience')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Work Experience</h1>
        <p class="text-xl text-gray-200">My professional journey and career highlights</p>
    </div>
</section>

<!-- Experience Timeline Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($experiences->count() > 0)
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300"></div>

                <div class="space-y-12">
                    @foreach($experiences->sortByDesc('start_date') as $experience)
                        <div class="relative flex items-start">
                            <!-- Timeline Dot -->
                            <div class="absolute left-6 w-4 h-4 bg-blue-600 rounded-full border-4 border-white shadow-md z-10"></div>

                            <!-- Content -->
                            <div class="ml-16 bg-white rounded-lg shadow-md p-6 w-full">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">{{ $experience->position }}</h3>
                                        <p class="text-lg text-blue-600 font-medium">{{ $experience->company }}</p>
                                    </div>
                                    <div class="text-sm text-gray-500 mt-2 md:mt-0">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $experience->start_date->format('M Y') }} -
                                            {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                                        </div>
                                        @php
                                            $startDate = $experience->start_date;
                                            $endDate = $experience->end_date ?? now();
                                            $duration = $startDate->diff($endDate);
                                            $years = $duration->y;
                                            $months = $duration->m;
                                        @endphp
                                        <div class="text-xs text-gray-400 mt-1">
                                            @if($years > 0)
                                                {{ $years }} year{{ $years > 1 ? 's' : '' }}
                                                @if($months > 0) {{ $months }} month{{ $months > 1 ? 's' : '' }} @endif
                                            @else
                                                {{ $months }} month{{ $months > 1 ? 's' : '' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="prose prose-gray max-w-none">
                                    <p class="text-gray-600 whitespace-pre-line">{{ $experience->description }}</p>
                                </div>

                                <!-- Current Job Badge -->
                                @if(!$experience->end_date)
                                    <div class="mt-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Current Position
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Work Experience Added Yet</h3>
                <p class="text-gray-500">Professional experience will be displayed here once added.</p>
            </div>
        @endif
    </div>
</section>

@if($experiences->count() > 0)
<!-- Career Statistics -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Career Highlights</h2>
            <p class="text-lg text-gray-600">Some key statistics from my professional journey</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Total Experience -->
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                @php
                    $totalMonths = 0;
                    foreach($experiences as $exp) {
                        $start = $exp->start_date;
                        $end = $exp->end_date ?? now();
                        $totalMonths += $start->diffInMonths($end);
                    }
                    $totalYears = floor($totalMonths / 12);
                    $remainingMonths = $totalMonths % 12;
                @endphp
                <div class="text-3xl font-bold text-gray-900">{{ $totalYears }}+</div>
                <div class="text-sm text-gray-600">Years Experience</div>
            </div>

            <!-- Total Companies -->
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-2m-6 0h2m6 0v-4.5a2 2 0 00-2-2h-1a2 2 0 00-2 2V21m0 0h-2m0 0h2"></path>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $experiences->count() }}</div>
                <div class="text-sm text-gray-600">Companies</div>
            </div>

            <!-- Current Status -->
            <div class="text-center">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900">
                    {{ $experiences->where('end_date', null)->count() > 0 ? 'Active' : 'Available' }}
                </div>
                <div class="text-sm text-gray-600">Status</div>
            </div>

            <!-- Positions -->
            <div class="text-center">
                <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $experiences->pluck('position')->unique()->count() }}</div>
                <div class="text-sm text-gray-600">Different Roles</div>
            </div>
        </div>
    </div>
</section>

<!-- Skills from Experience -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Professional Skills</h2>
            <p class="text-lg text-gray-600">Skills developed through professional experience</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Technical Skills</h3>
                <div class="space-y-2">
                    <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Web Development</span>
                    <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Backend Systems</span>
                    <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Database Design</span>
                    <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">API Development</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Soft Skills</h3>
                <div class="space-y-2">
                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Team Leadership</span>
                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Project Management</span>
                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Problem Solving</span>
                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Communication</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Industry Knowledge</h3>
                <div class="space-y-2">
                    <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Agile Methodology</span>
                    <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">DevOps Practices</span>
                    <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Code Review</span>
                    <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Best Practices</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endsection
