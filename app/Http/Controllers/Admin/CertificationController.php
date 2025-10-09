<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    /**
     * Display a listing of certifications.
     */
    public function index()
    {
        $certifications = Certification::with('user')->ordered()->paginate(10);
        return view('admin.certifications.index', compact('certifications'));
    }

    /**
     * Show the form for creating a new certification.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.certifications.create', compact('users'));
    }

    /**
     * Store a newly created certification in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'certificate_url' => 'nullable|url|max:500',
            'display_order' => 'required|integer|min:1',
        ]);

        // Auto-adjust display order jika sudah ada yang menggunakan nomor tersebut
        $this->adjustDisplayOrder($validated['display_order']);

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')
                        ->with('success', 'Certification created successfully.');
    }

    /**
     * Display the specified certification.
     */
    public function show(Certification $certification)
    {
        $certification->load('user');
        return view('admin.certifications.show', compact('certification'));
    }

    /**
     * Show the form for editing the specified certification.
     */
    public function edit(Certification $certification)
    {
        $users = User::all();
        return view('admin.certifications.edit', compact('certification', 'users'));
    }

    /**
     * Update the specified certification in storage.
     */
    public function update(Request $request, Certification $certification)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'certificate_url' => 'nullable|url|max:500',
            'display_order' => 'required|integer|min:1',
        ]);

        // Jika display_order berubah, adjust yang lain
        if ($certification->display_order != $validated['display_order']) {
            $this->adjustDisplayOrder($validated['display_order'], $certification->id);
        }

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')
                        ->with('success', 'Certification updated successfully.');
    }

    /**
     * Remove the specified certification from storage.
     */
    public function destroy(Certification $certification)
    {
        $certification->delete();

        return redirect()->route('admin.certifications.index')
                        ->with('success', 'Certification deleted successfully.');
    }

    /**
     * Method untuk quick reorder via AJAX
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:certifications,id',
            'items.*.display_order' => 'required|integer|min:1'
        ]);

        foreach ($request->items as $item) {
            Certification::where('id', $item['id'])
                ->update(['display_order' => $item['display_order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Adjust display order when inserting new order
     */
    private function adjustDisplayOrder($newOrder, $excludeId = null)
    {
        // Geser semua certification yang display_order >= newOrder
        $query = Certification::where('display_order', '>=', $newOrder);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $certifications = $query->get();

        foreach ($certifications as $cert) {
            $cert->increment('display_order');
        }
    }
}
