@extends('layouts.app')

@section('title', 'Skills')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-green-600 to-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Technical Skills</h1>
        <p class="text-xl text-gray-200">Technologies and tools I work with</p>
    </div>
</section>

<!-- Skills Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($skills->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($skills as $skill)
                    <div class="bg-gray-50 p-6 rounded-lg hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $skill->name }}</h3>
                            <span class="text-sm font-medium text-blue-600">{{ $skill->level }}%</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-500 to-green-500 h-3 rounded-full transition-all duration-1000 ease-out"
                                 style="width: {{ $skill->level }}%"></div>
                        </div>

                        <!-- Skill level description -->
                        <div class="mt-2 text-sm text-gray-600">
                            @if($skill->level >= 90)
                                Expert Level
                            @elseif($skill->level >= 75)
                                Advanced Level
                            @elseif($skill->level >= 50)
                                Intermediate Level
                            @else
                                Beginner Level
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Skills Added Yet</h3>
                <p class="text-gray-500">Skills will be displayed here once they are added.</p>
            </div>
        @endif
    </div>
</section>

@if($skills->count() > 0)
<!-- Skills Categories (Optional Enhancement) -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Skill Categories</h2>
            <p class="text-lg text-gray-600">My expertise across different areas</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Frontend Skills -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Frontend</h3>
                </div>
                @php
                    $frontendSkills = $skills->filter(function($skill) {
                        return in_array(strtolower($skill->name), ['html', 'css', 'javascript', 'react', 'vue', 'angular', 'tailwind', 'bootstrap']);
                    });
                @endphp
                @foreach($frontendSkills as $skill)
                    <div class="mb-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm text-gray-700">{{ $skill->name }}</span>
                            <span class="text-sm text-gray-500">{{ $skill->level }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Backend Skills -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Backend</h3>
                </div>
                @php
                    $backendSkills = $skills->filter(function($skill) {
                        return in_array(strtolower($skill->name), ['php', 'laravel', 'node.js', 'python', 'java', 'c#', 'ruby', 'go']);
                    });
                @endphp
                @foreach($backendSkills as $skill)
                    <div class="mb-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm text-gray-700">{{ $skill->name }}</span>
                            <span class="text-sm text-gray-500">{{ $skill->level }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tools & Others -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Tools & Others</h3>
                </div>
                @php
                    $toolSkills = $skills->filter(function($skill) {
                        return !in_array(strtolower($skill->name), ['html', 'css', 'javascript', 'react', 'vue', 'angular', 'tailwind', 'bootstrap', 'php', 'laravel', 'node.js', 'python', 'java', 'c#', 'ruby', 'go']);
                    });
                @endphp
                @foreach($toolSkills as $skill)
                    <div class="mb-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm text-gray-700">{{ $skill->name }}</span>
                            <span class="text-sm text-gray-500">{{ $skill->level }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
    // Animate progress bars on page load
    document.addEventListener('DOMContentLoaded', function() {
        const progressBars = document.querySelectorAll('[style*="width"]');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    });
</script>
@endpush
