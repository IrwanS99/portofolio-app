@extends('layouts.admin')

@section('page-title', 'Upload Project Image')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Upload Project Image</h1>
            <p class="text-gray-600 mt-1">Add a new image to your project gallery</p>
        </div>
        <a href="{{ route('admin.project-images.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Images
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <form action="{{ route('admin.project-images.store') }}" method="POST" enctype="multipart/form-data" id="project-image-form">
        @csrf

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
                        $selectedProjectId = request('project_id') ?? old('project_id');
                    @endphp
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                            {{ $project->title }} ({{ $project->user->name }})
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- File Upload Area -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Image File <span class="text-red-500">*</span>
                </label>

                <!-- Drag and Drop Area -->
                <div id="drop-area" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-500 transition-colors @error('image') border-red-500 @enderror">
                    <div id="upload-content">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-lg text-gray-600 mb-2">Drag and drop your image here</p>
                        <p class="text-sm text-gray-500 mb-4">or</p>
                        <label for="image" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg cursor-pointer transition-colors">
                            <i class="fas fa-folder-open mr-2"></i>Browse Files
                        </label>
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" required>
                        <p class="text-xs text-gray-500 mt-4">Supported formats: JPG, PNG, GIF (Max: 2MB)</p>
                    </div>

                    <!-- Preview Area -->
                    <div id="preview-area" class="hidden">
                        <div class="relative inline-block">
                            <img id="preview-image" src="" alt="Preview" class="max-h-64 rounded-lg shadow">
                            <button type="button" id="remove-image" class="absolute -top-2 -right-2 bg-red-600 hover:bg-red-700 text-white rounded-full w-8 h-8 flex items-center justify-center">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div id="file-info" class="mt-4 text-sm text-gray-600"></div>
                    </div>
                </div>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Caption -->
            <div>
                <label for="caption" class="block text-sm font-medium text-gray-700 mb-2">
                    Caption
                </label>
                <textarea id="caption" name="caption" rows="3" placeholder="Add a description for this image..."
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('caption') border-red-500 @enderror">{{ old('caption') }}</textarea>
                @error('caption')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Optional: Describe what this image shows</p>
            </div>

            <!-- Display Order -->
            <div>
                <label for="display_order" class="block text-sm font-medium text-gray-700 mb-2">
                    Display Order
                </label>
                <input type="number" id="display_order" name="display_order" min="0" value="{{ old('display_order', 0) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('display_order') border-red-500 @enderror">
                @error('display_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Lower numbers appear first (0 = first)</p>
            </div>

            <!-- Upload Progress -->
            <div id="upload-progress" class="hidden">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mr-3"></div>
                        <span class="text-blue-800">Uploading image...</span>
                    </div>
                    <div class="mt-2 bg-blue-200 rounded-full h-2">
                        <div id="progress-bar" class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <a href="{{ route('admin.project-images.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit" id="submit-btn"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-upload mr-2"></i>Upload Image
            </button>
        </div>
    </form>
</div>

<!-- Quick Tips -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h3 class="text-sm font-medium text-blue-800 mb-2">
        <i class="fas fa-lightbulb mr-2"></i>Tips for better project images:
    </h3>
    <ul class="text-sm text-blue-700 space-y-1">
        <li>• Use high-quality images that showcase your project clearly</li>
        <li>• Optimal image dimensions: 1200x800 pixels or similar 3:2 ratio</li>
        <li>• Include screenshots, diagrams, or photos relevant to the project</li>
        <li>• Add descriptive captions to provide context</li>
        <li>• Use display order to arrange images in a logical sequence</li>
    </ul>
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

    // Form submission with progress
    form.addEventListener('submit', function(e) {
        if (!imageInput.files.length) {
            e.preventDefault();
            alert('Please select an image to upload.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    });
});
</script>
@endsection
