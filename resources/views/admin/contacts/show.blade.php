@extends('layouts.admin')

@section('page-title', 'Contact Message Details')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.contacts.index') }}" class="text-gray-400 hover:text-gray-600 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Contact Message Details</h1>
                <p class="text-sm text-gray-600">Received {{ $contact->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <div class="flex space-x-3">
            @if($contact->email)
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Your message' }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-reply mr-2"></i>Reply via Email
                </a>
            @endif
            @if(!$contact->is_read)
                <form action="{{ route('admin.contacts.update', $contact) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_read" value="1">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-check mr-2"></i>Mark as Read
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.contacts.edit', $contact) }}"
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Message Content -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ $contact->subject ?: 'Contact Message' }}
                        </h2>
                        <p class="text-sm text-gray-600">From {{ $contact->name }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if($contact->is_read)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>Read
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-envelope mr-1"></i>Unread
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    <!-- Sender Information -->
                    <div class="flex items-center mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 h-12 w-12">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                <span class="text-white font-medium text-lg">{{ substr($contact->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ $contact->name }}</h3>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                                        <span><i class="fas fa-envelope mr-1"></i>{{ $contact->email }}</span>
                                        @if($contact->phone)
                                            <span><i class="fas fa-phone mr-1"></i>{{ $contact->phone }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <div>{{ $contact->created_at->format('M d, Y') }}</div>
                                    <div>{{ $contact->created_at->format('g:i A') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div class="prose max-w-none">
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <div class="whitespace-pre-wrap text-gray-700 leading-relaxed">{{ $contact->message }}</div>
                        </div>
                    </div>

                    <!-- Message Metadata -->
                    <div class="mt-6 grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-gray-400"></i>
                            <span>Received: {{ $contact->created_at->format('F d, Y \a\t g:i A') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                            <span>{{ $contact->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @if($contact->email)
                        <a href="mailto:{{ $contact->email }}"
                           class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-envelope text-blue-600 mr-2"></i>
                            <span class="text-sm font-medium">Send Email</span>
                        </a>
                    @endif

                    @if($contact->phone)
                        <a href="tel:{{ $contact->phone }}"
                           class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-phone text-green-600 mr-2"></i>
                            <span class="text-sm font-medium">Call</span>
                        </a>
                    @endif

                    <button onclick="copyContactInfo()"
                            class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-copy text-purple-600 mr-2"></i>
                        <span class="text-sm font-medium">Copy Info</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Assigned User -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Assigned User</h3>
                @if($contact->user)
                    <div class="flex items-center">
                        @if($contact->user->profile_photo)
                            <img class="h-12 w-12 rounded-full mr-4" src="{{ asset('storage/' . $contact->user->profile_photo) }}" alt="{{ $contact->user->name }}">
                        @else
                            <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-4">
                                <span class="text-lg font-medium text-gray-700">{{ substr($contact->user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $contact->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $contact->user->email }}</div>
                            @if($contact->user->phone)
                                <div class="text-sm text-gray-500">{{ $contact->user->phone }}</div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="flex items-center justify-center py-8">
                        <div class="text-center">
                            <div class="h-12 w-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-user-times text-red-600 text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-red-900">No User Assigned</p>
                            <p class="text-xs text-red-500">This contact needs to be assigned to a user</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Contact Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Messages</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ $contact->where('email', $contact->email)->count() }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">First Contact</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ $contact->where('email', $contact->email)->oldest()->first()->created_at->format('M d, Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Response Time</span>
                        <span class="text-sm font-medium text-gray-900">
                            @if($contact->is_read)
                                {{ $contact->updated_at->diffInHours($contact->created_at) }}h
                            @else
                                Pending
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.contacts.edit', $contact) }}"
                       class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Contact
                    </a>

                    @if(!$contact->is_read)
                        <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_read" value="1">
                            <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 hover:bg-blue-50 transition-colors">
                                <i class="fas fa-check mr-2"></i>Mark as Read
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this contact message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-2 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Contact
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyContactInfo() {
    const contactInfo = `
Name: {{ $contact->name }}
Email: {{ $contact->email }}
@if($contact->phone)Phone: {{ $contact->phone }}@endif
@if($contact->subject)Subject: {{ $contact->subject }}@endif
Message: {{ $contact->message }}
Date: {{ $contact->created_at->format('F d, Y \a\t g:i A') }}
    `.trim();

    navigator.clipboard.writeText(contactInfo).then(function() {
        // Show success feedback
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check text-green-600 mr-2"></i><span class="text-sm font-medium">Copied!</span>';

        setTimeout(() => {
            button.innerHTML = originalContent;
        }, 2000);
    }).catch(function() {
        alert('Failed to copy contact information');
    });
}
</script>
@endsection
