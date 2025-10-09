<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    /**
     * Display a listing of social links.
     */
    public function index()
    {
        $socialLinks = SocialLink::with('user')->latest()->paginate(10);
        return view('admin.social-links.index', compact('socialLinks'));
    }

    /**
     * Show the form for creating a new social link.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.social-links.create', compact('users'));
    }

    /**
     * Store a newly created social link in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'platform' => 'required|string|max:255',
            'custom_platform' => 'nullable|string|max:255',
            'url' => 'required|url|max:500',
        ]);

        // Use custom platform if "Other" is selected
        if ($validated['platform'] === 'Other' && !empty($validated['custom_platform'])) {
            $validated['platform'] = $validated['custom_platform'];
        }

        // Remove custom_platform from validated data
        unset($validated['custom_platform']);

        SocialLink::create($validated);

        return redirect()->route('admin.social-links.index')
                        ->with('success', 'Social link created successfully.');
    }

    /**
     * Display the specified social link.
     */
    public function show(SocialLink $socialLink)
    {
        $socialLink->load('user');
        return view('admin.social-links.show', compact('socialLink'));
    }

    /**
     * Show the form for editing the specified social link.
     */
    public function edit(SocialLink $socialLink)
    {
        $users = User::all();
        return view('admin.social-links.edit', compact('socialLink', 'users'));
    }

    /**
     * Update the specified social link in storage.
     */
    public function update(Request $request, SocialLink $socialLink)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'platform' => 'required|string|max:255',
            'custom_platform' => 'nullable|string|max:255',
            'url' => 'required|url|max:500',
        ]);

        // Use custom platform if "Other" is selected
        if ($validated['platform'] === 'Other' && !empty($validated['custom_platform'])) {
            $validated['platform'] = $validated['custom_platform'];
        }

        // Remove custom_platform from validated data
        unset($validated['custom_platform']);

        $socialLink->update($validated);

        return redirect()->route('admin.social-links.index')
                        ->with('success', 'Social link updated successfully.');
    }

    /**
     * Remove the specified social link from storage.
     */
    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();

        return redirect()->route('admin.social-links.index')
                        ->with('success', 'Social link deleted successfully.');
    }
}
