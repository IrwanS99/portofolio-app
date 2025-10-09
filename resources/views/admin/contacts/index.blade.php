@extends('layouts.admin')

@section('page-title', 'Contact Messages Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Contact Messages Management</h1>
    <div class="flex space-x-3">
        <a href="{{ route('admin.contacts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>Add New Contact
        </a>
    </div>
</div>

<!-- Filter Tabs -->
<div class="mb-6">
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <a href="{{ route('admin.contacts.index') }}"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ !request('status') ? 'border-blue-500 text-blue-600' : '' }}">
                All Messages
                <span class="bg-gray-100 text-gray-900 ml-2 py-0.5 px-2.5 rounded-full text-xs">{{ $contacts->total() }}</span>
            </a>
            <a href="{{ route('admin.contacts.index', ['status' => 'unread']) }}"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') == 'unread' ? 'border-blue-500 text-blue-600' : '' }}">
                Unread
                <span class="bg-red-100 text-red-900 ml-2 py-0.5 px-2.5 rounded-full text-xs">{{ $contacts->where('is_read', false)->count() }}</span>
            </a>
            <a href="{{ route('admin.contacts.index', ['status' => 'read']) }}"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') == 'read' ? 'border-blue-500 text-blue-600' : '' }}">
                Read
                <span class="bg-green-100 text-green-900 ml-2 py-0.5 px-2.5 rounded-full text-xs">{{ $contacts->where('is_read', true)->count() }}</span>
            </a>
        </nav>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($contacts->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Sender & Subject
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date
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
                    @foreach($contacts as $contact)
                    <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'bg-blue-50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-envelope text-white"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center">
                                        <div class="text-sm font-medium text-gray-900">{{ $contact->name }}</div>
                                        @if(!$contact->is_read)
                                            <span class="ml-2 inline-block w-2 h-2 bg-blue-600 rounded-full"></span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">{{ $contact->email }}</div>
                                    @if($contact->subject)
                                        <div class="text-sm text-gray-600 font-medium">{{ Str::limit($contact->subject, 50) }}</div>
                                    @endif
                                    <div class="text-sm text-gray-600 mt-1">{{ Str::limit($contact->message, 80) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($contact->user)
                                    @if($contact->user->profile_photo)
                                        <img class="h-8 w-8 rounded-full mr-3" src="{{ asset('storage/' . $contact->user->profile_photo) }}" alt="{{ $contact->user->name }}">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-gray-700">{{ substr($contact->user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $contact->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $contact->user->email }}</div>
                                    </div>
                                @else
                                    <div class="h-8 w-8 rounded-full bg-red-300 flex items-center justify-center mr-3">
                                        <i class="fas fa-user-times text-red-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-red-900">No User Assigned</div>
                                        <div class="text-sm text-red-500">Unassigned contact</div>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $contact->created_at ? $contact->created_at->format('M d, Y') : 'N/A' }}</div>
                            <div class="text-sm text-gray-500">{{ $contact->created_at ? $contact->created_at->format('g:i A') : '' }}</div>
                            <div class="text-xs text-gray-400">{{ $contact->created_at ? $contact->created_at->diffForHumans() : '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($contact->is_read)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Read
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-envelope mr-1"></i>Unread
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.contacts.show', $contact) }}"
                                   class="text-blue-600 hover:text-blue-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($contact->email)
                                    <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Your message' }}"
                                       class="text-green-600 hover:text-green-900" title="Reply">
                                        <i class="fas fa-reply"></i>
                                    </a>
                                @endif
                                @if(!$contact->is_read)
                                    <form action="{{ route('admin.contacts.update', $contact) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="is_read" value="1">
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-900" title="Mark as Read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.contacts.edit', $contact) }}"
                                   class="text-purple-600 hover:text-purple-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this contact message?')"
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
            <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No contact messages found</h3>
            <p class="text-gray-500 mb-4">{{ request('status') ? 'No ' . request('status') . ' messages' : 'No messages yet' }}.</p>
            <a href="{{ route('admin.contacts.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Contact Message
            </a>
        </div>
    @endif

    @if($contacts->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $contacts->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($contacts->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-envelope text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Messages</p>
                <p class="text-xl font-bold text-gray-900">{{ $contacts->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-envelope-open text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Unread</p>
                <p class="text-xl font-bold text-gray-900">{{ $contacts->where('is_read', false)->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-calendar text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Today</p>
                <p class="text-xl font-bold text-gray-900">{{ $contacts->where('created_at', '>=', now()->startOfDay())->count() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-chart-line text-orange-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">This Week</p>
                <p class="text-xl font-bold text-gray-900">{{ $contacts->where('created_at', '>=', now()->startOfWeek())->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
