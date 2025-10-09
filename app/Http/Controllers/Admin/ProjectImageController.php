<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectImage;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectImageController extends Controller
{
    /**
     * Display a listing of project images.
     */
    public function index()
    {
        $projectImages = ProjectImage::with('project')->latest()->paginate(10);
        return view('admin.project-images.index', compact('projectImages'));
    }

    /**
     * Show the form for creating a new project image.
     */
    public function create()
    {
        $projects = Project::with('user')->get();
        return view('admin.project-images.create', compact('projects'));
    }

    /**
     * Store a newly created project image in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('project-images', 'public');
        }

        unset($validated['image']);
        ProjectImage::create($validated);

        return redirect()->route('admin.project-images.index')
                        ->with('success', 'Project image created successfully.');
    }

    /**
     * Display the specified project image.
     */
    public function show(ProjectImage $projectImage)
    {
        $projectImage->load('project');
        return view('admin.project-images.show', compact('projectImage'));
    }

    /**
     * Show the form for editing the specified project image.
     */
    public function edit(ProjectImage $projectImage)
    {
        $projects = Project::with('user')->get();
        return view('admin.project-images.edit', compact('projectImage', 'projects'));
    }

    /**
     * Update the specified project image in storage.
     */
    public function update(Request $request, ProjectImage $projectImage)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($projectImage->image_path) {
                Storage::disk('public')->delete($projectImage->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('project-images', 'public');
        }

        unset($validated['image']);
        $projectImage->update($validated);

        return redirect()->route('admin.project-images.index')
                        ->with('success', 'Project image updated successfully.');
    }

    /**
     * Remove the specified project image from storage.
     */
    public function destroy(ProjectImage $projectImage)
    {
        // Delete image file if exists
        if ($projectImage->image_path) {
            Storage::disk('public')->delete($projectImage->image_path);
        }

        $projectImage->delete();

        return redirect()->route('admin.project-images.index')
                        ->with('success', 'Project image deleted successfully.');
    }
}
