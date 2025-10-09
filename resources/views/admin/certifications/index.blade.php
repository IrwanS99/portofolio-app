@extends('layouts.admin')

@section('page-title', 'Certifications Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Certifications Management</h1>
    <a href="{{ route('admin.certifications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i>Add New Certification
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($certifications->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Order
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Certification & Issuer
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Year
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="sortable-certifications">
                    @foreach($certifications as $certification)
                    <tr class="hover:bg-gray-50" data-id="{{ $certification->id }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">
                                    {{ $certification->display_order ?? 0 }}
                                </span>
                                <i class="fas fa-grip-vertical text-gray-400 cursor-move"></i>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-yellow-500 to-orange-600 flex items-center justify-center">
                                        <i class="fas fa-certificate text-white"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $certification->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $certification->issuer }}</div>
                                    <div class="text-xs text-gray-400">Year: {{ $certification->year }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($certification->user->profile_photo)
                                    <img class="h-8 w-8 rounded-full mr-3" src="{{ asset('storage/' . $certification->user->profile_photo) }}" alt="{{ $certification->user->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                        <span class="text-sm font-medium text-gray-700">{{ substr($certification->user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $certification->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $certification->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $certification->year }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($certification->certificate_url)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Verified
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fas fa-certificate mr-1"></i>Certificate
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.certifications.show', $certification) }}"
                                   class="text-blue-600 hover:text-blue-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.certifications.edit', $certification) }}"
                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($certification->certificate_url)
                                    <a href="{{ $certification->certificate_url }}" target="_blank"
                                       class="text-green-600 hover:text-green-900" title="View Certificate">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @endif
                                <form action="{{ route('admin.certifications.destroy', $certification) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this certification?')"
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
            <i class="fas fa-certificate text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No certifications found</h3>
            <p class="text-gray-500 mb-4">Get started by adding the first certification.</p>
            <a href="{{ route('admin.certifications.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Certification
            </a>
        </div>
    @endif

    @if($certifications->hasPages())
    <div class="bg-gray-50 px-6 py-3">
        {{ $certifications->links() }}
    </div>
    @endif
</div>

<!-- Quick Stats -->
@if($certifications->count() > 0)
<div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-certificate text-blue-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Total Certifications</p>
                <p class="text-xl font-bold text-gray-900">{{ $certifications->total() }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Valid</p>
                <p class="text-xl font-bold text-gray-900">
                    {{ $certifications->filter(function($cert) {
                        return !$cert->expiry_date || \Carbon\Carbon::parse($cert->expiry_date)->isFuture();
                    })->count() }}
                </p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Expiring Soon</p>
                <p class="text-xl font-bold text-gray-900">
                    {{ $certifications->filter(function($cert) {
                        return $cert->expiry_date && \Carbon\Carbon::parse($cert->expiry_date)->diffInDays(now()) <= 30 && \Carbon\Carbon::parse($cert->expiry_date)->isFuture();
                    })->count() }}
                </p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <i class="fas fa-building text-purple-600 text-2xl mr-3"></i>
            <div>
                <p class="text-sm text-gray-600">Organizations</p>
                <p class="text-xl font-bold text-gray-900">{{ $certifications->pluck('issuing_organization')->unique()->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sortableElement = document.getElementById('sortable-certifications');

    if (sortableElement) {
        const sortable = Sortable.create(sortableElement, {
            handle: '.fa-grip-vertical',
            animation: 150,
            onEnd: function(evt) {
                const items = Array.from(evt.to.children).map((row, index) => ({
                    id: row.dataset.id,
                    display_order: index + 1
                }));

                fetch('{{ route("admin.certifications.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ items: items })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update badge numbers
                        items.forEach((item, index) => {
                            const row = document.querySelector(`tr[data-id="${item.id}"]`);
                            const badge = row.querySelector('.bg-blue-100');
                            badge.textContent = index + 1;
                        });

                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                        alert.textContent = 'Order updated successfully!';
                        document.body.appendChild(alert);

                        setTimeout(() => {
                            alert.remove();
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    const alert = document.createElement('div');
                    alert.className = 'fixed top-4 right-4 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                    alert.textContent = 'Error updating order!';
                    document.body.appendChild(alert);

                    setTimeout(() => {
                        alert.remove();
                    }, 3000);
                });
            }
        });
    }
});
</script>
@endpush
