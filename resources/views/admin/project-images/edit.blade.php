@extends('layouts.admin')

@section('page-title', 'Edit Project Image')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Project Image</h1>
            <p class="text-gray-600 mt-1">Update image information and replace the file if needed</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.project-images.show', $projectImage) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>View Image
            </a>
            <a href="{{ route('admin.project-images.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Images
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Edit Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <form action="{{ route('admin.project-images.update', $projectImage) }}" method="POST" enctype="multipart/form-data" id="project-image-form">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    <!-- Project Selection -->
                    <div>
                        <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Project <span class="text-red-500">*</span>
                        </label>
                        <select id="project_id" name="project_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('project_id') border-red-500 @enderror">
                            <option value="">Select a project</option>
                            @php
                                $projects = \App\Models\Project::with('user')->orderBy('title')->get();
                            @endphp
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id', $projectImage->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->title }} ({{ $project->user->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Image Display -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                        <div class="border border-gray-300 rounded-lg p-4 bg-gray-50">
                            <div class="flex items-center space-x-4">
                                <img src="{{ asset('storage/' . $projectImage->image_path) }}"
                                     alt="{{ $projectImage->caption ?? $projectImage->project->title }}"
                                     class="h-20 w-20 object-cover rounded-lg border">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ basename($projectImage->image_path) }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ number_format(Storage::disk('public')->size($projectImage->image_path) / 1024, 1) }} KB
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Uploaded {{ $projectImage->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Replace Image (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Replace Image (Optional)
                        </label>

                        <!-- Drag and Drop Area -->
                        <div id="drop-area" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition-colors @error('image') border-red-500 @enderror">
                            <div id="upload-content">
                                <i class="fas fa-image text-3xl text-gray-400 mb-3"></i>
                                <p class="text-gray-600 mb-2">Drag and drop a new image to replace the current one</p>
                                <p class="text-sm text-gray-500 mb-3">or</p>
                                <label for="image" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg cursor-pointer transition-colors">
                                    <i class="fas fa-folder-open mr-2"></i>Browse Files
                                </label>
                                <input type="file" id="image" name="image" accept="image/*" class="hidden">
                                <p class="text-xs text-gray-500 mt-3">Supported formats: JPG, PNG, GIF (Max: 2MB)</p>
                            </div>

                            <!-- Preview Area -->
                            <div id="preview-area" class="hidden">
                                <div class="relative inline-block">
                                    <img id="preview-image" src="" alt="Preview" class="max-h-48 rounded-lg shadow">
                                    <button type="button" id="remove-image" class="absolute -top-2 -right-2 bg-red-600 hover:bg-red-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div id="file-info" class="mt-3 text-sm text-gray-600"></div>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Leave empty to keep the current image</p>
                    </div>

                    <!-- Caption -->
                    <div>
                        <label for="caption" class="block text-sm font-medium text-gray-700 mb-2">
                            Caption
                        </label>
                        <textarea id="caption" name="caption" rows="3" placeholder="Add a description for this image..."
                                 class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('caption') border-red-500 @enderror">{{ old('caption', $projectImage->caption) }}</textarea>
                        @error('caption')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Describe what this image shows</p>
                    </div>

                    <!-- Display Order -->
                    <div>
                        <label for="display_order" class="block text-sm font-medium text-gray-700 mb-2">
                            Display Order
                        </label>
                        <input type="number" id="display_order" name="display_order" min="0"
                               value="{{ old('display_order', $projectImage->display_order ?? 0) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('display_order') border-red-500 @enderror">
                        @error('display_order')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Lower numbers appear first (0 = first)</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <a href="{{ route('admin.project-images.show', $projectImage) }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                        Cancel
                    </a>
                    <button type="submit" id="submit-btn"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save mr-2"></i>Update Image
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar Information -->
    <div class="space-y-6">
        <!-- Current Project Info -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-project-diagram mr-2 text-green-600"></i>Current Project
                </h3>
            </div>
            <div class="p-6">
                <div class="flex items-center mb-4">
                    @if($projectImage->project->images->count() > 0)
                        <img class="h-10 w-10 rounded object-cover mr-3" src="{{ asset('storage/' . $projectImage->project->images->first()->image_path) }}" alt="{{ $projectImage->project->title }}">
                    @else
                        <div class="h-10 w-10 rounded bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                            <i class="fas fa-project-diagram text-white text-sm"></i>
                        </div>
                    @endif
                    <div>
                        <p class="font-medium text-gray-900">{{ $projectImage->project->title }}</p>
                        <p class="text-sm text-gray-500">{{ $projectImage->project->user->name }}</p>
                    </div>
                </div>

                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($projectImage->project->description, 100) ?? 'No description available' }}</p>

                <div class="flex justify-center">
                    <a href="{{ route('admin.projects.show', $projectImage->project) }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>View Project
                    </a>
                </div>
            </div>
        </div>

        <!-- Other Images from Project -->
        @php
            $otherImages = $projectImage->project->images()->where('id', '!=', $projectImage->id)->limit(6)->get();
        @endphp
        @if($otherImages->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-images mr-2 text-purple-600"></i>Other Project Images
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-3 gap-2">
                    @foreach($otherImages as $otherImage)
                    <a href="{{ route('admin.project-images.show', $otherImage) }}" class="block group">
                        <img src="{{ asset('storage/' . $otherImage->image_path) }}"
                             alt="{{ $otherImage->caption ?? 'Project image' }}"
                             class="w-full h-16 object-cover rounded border-2 border-transparent group-hover:border-blue-500 transition-all">
                    </a>
                    @endforeach
                </div>
                @if($projectImage->project->images()->count() > 7)
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.project-images.index') }}?project={{ $projectImage->project_id }}"
                           class="text-sm text-blue-600 hover:text-blue-700">
                            View all {{ $projectImage->project->images()->count() }} images
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-bolt mr-2 text-yellow-600"></i>Quick Actions
                </h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.project-images.create') }}?project_id={{ $projectImage->project_id }}"
                   class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Another Image
                </a>

                <form action="{{ route('admin.project-images.destroy', $projectImage) }}" method="POST" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this image? This action cannot be undone.')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Image
                    </button>
                </form>
            </div>
        </div>

        <!-- Image Guidelines -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-sm font-medium text-blue-800 mb-2">
                <i class="fas fa-info-circle mr-2"></i>Image Guidelines:
            </h4>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Use high-quality images (1200x800px recommended)</li>
                <li>• Keep file sizes under 2MB for faster loading</li>
                <li>• Add descriptive captions for better accessibility</li>
                <li>• Use display order to control image sequence</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropArea = document.getElementById('drop-area');
    const imageInput = document.getElementById('image');
    const uploadContent = document.getElementById('upload-content');
    const previewArea = document.getElementById('preview-area');
    const previewImage = document.getElementById('preview-image');
    const removeImageBtn = document.getElementById('remove-image');
    const fileInfo = document.getElementById('file-info');
    const submitBtn = document.getElementById('submit-btn');
    const form = document.getElementById('project-image-form');

    // Drag and drop functionality
    dropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropArea.classList.add('border-blue-500', 'bg-blue-50');
    });

    dropArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50');
    });

    dropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    // File input change
    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });

    // Remove image
    removeImageBtn.addEventListener('click', () => {
        imageInput.value = '';
        uploadContent.classList.remove('hidden');
        previewArea.classList.add('hidden');
        dropArea.classList.remove('border-green-500');
        dropArea.classList.add('border-gray-300');
    });

    // Handle file selection
    function handleFileSelect(file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB.');
            return;
        }

        // Create file reader
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            uploadContent.classList.add('hidden');
            previewArea.classList.remove('hidden');
            dropArea.classList.remove('border-gray-300');
            dropArea.classList.add('border-green-500');

            // Update file info
            fileInfo.innerHTML = `
                <strong>${file.name}</strong><br>
                Size: ${(file.size / 1024).toFixed(1)} KB<br>
                Type: ${file.type}
            `;
        };
        reader.readAsDataURL(file);

        // Update the file input (for drag and drop)
        const dt = new DataTransfer();
        dt.items.add(file);
        imageInput.files = dt.files;
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
    });
});
</script>
@endsection
