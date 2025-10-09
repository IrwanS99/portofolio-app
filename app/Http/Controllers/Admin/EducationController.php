<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\User;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of educations.
     */
    public function index()
    {
        $educations = Education::with('user')->latest()->paginate(10);
        return view('admin.educations.index', compact('educations'));
    }

    /**
     * Show the form for creating a new education.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.educations.create', compact('users'));
    }

    /**
     * Store a newly created education in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'end_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 10) . '|gte:start_year',
        ]);

        Education::create($validated);

        return redirect()->route('admin.educations.index')
                        ->with('success', 'Education created successfully.');
    }

    /**
     * Display the specified education.
     */
    public function show(Education $education)
    {
        $education->load('user');
        return view('admin.educations.show', compact('education'));
    }

    /**
     * Show the form for editing the specified education.
     */
    public function edit(Education $education)
    {
        $users = User::all();
        return view('admin.educations.edit', compact('education', 'users'));
    }

    /**
     * Update the specified education in storage.
     */
    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'end_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 10) . '|gte:start_year',
        ]);

        $education->update($validated);

        return redirect()->route('admin.educations.index')
                        ->with('success', 'Education updated successfully.');
    }

    /**
     * Remove the specified education from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()->route('admin.educations.index')
                        ->with('success', 'Education deleted successfully.');
    }
}
