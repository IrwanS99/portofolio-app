@extends('layouts.app')

@section('title', 'Education')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-green-600 to-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Education</h1>
        <p class="text-xl text-gray-200">My academic background and learning journey</p>
    </div>
</section>

<!-- Education Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($educations->count() > 0)
            <div class="space-y-8">
                @foreach($educations as $education)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $education->degree }}</h3>
                                <h4 class="text-lg text-blue-600 font-medium mb-2">{{ $education->field_of_study }}</h4>
                                <p class="text-gray-700 font-medium">{{ $education->institution }}</p>
                            </div>

                            <div class="mt-4 md:mt-0 md:ml-6">
                                <div class="flex items-center text-gray-500">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $education->start_year }} - {{ $education->end_year ?? 'Present' }}
                                </div>
                                @if(!$education->end_year)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                                        Currently Studying
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Education Records Yet</h3>
                <p class="text-gray-500">Educational background will be displayed here once added.</p>
            </div>
        @endif
    </div>
</section>

@if($educations->count() > 0)
<!-- Education Statistics -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Academic Journey</h2>
            <p class="text-lg text-gray-600">Key highlights from my educational path</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Total Degrees -->
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $educations->count() }}</div>
                <div class="text-sm text-gray-600">Degrees</div>
            </div>

            <!-- Institutions -->
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-2m-6 0h2m6 0v-4.5a2 2 0 00-2-2h-1a2 2 0 00-2 2V21m0 0h-2m0 0h2"></path>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $educations->pluck('institution')->unique()->count() }}</div>
                <div class="text-sm text-gray-600">Institutions</div>
            </div>

            <!-- Years of Study -->
            <div class="text-center">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                @php
                    $totalYears = 0;
                    foreach($educations as $edu) {
                        $endYear = $edu->end_year ?? date('Y');
                        $totalYears += ($endYear - $edu->start_year);
                    }
                @endphp
                <div class="text-3xl font-bold text-gray-900">{{ $totalYears }}+</div>
                <div class="text-sm text-gray-600">Years of Study</div>
            </div>
        </div>
    </div>
</section>

<!-- Fields of Study -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Fields of Study</h2>
            <p class="text-lg text-gray-600">Areas of academic specialization</p>
        </div>

        <div class="flex flex-wrap justify-center gap-4">
            @foreach($educations->pluck('field_of_study')->unique() as $field)
                <span class="bg-white px-4 py-2 rounded-full text-gray-700 shadow-sm border border-gray-200">
                    {{ $field }}
                </span>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
