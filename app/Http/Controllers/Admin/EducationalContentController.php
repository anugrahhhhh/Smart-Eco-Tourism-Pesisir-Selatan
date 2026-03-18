<?php

namespace App\Http\Controllers\Admin; // <--- PERHATIKAN: Namespace harus ada \Admin

use App\Http\Controllers\Controller;
use App\Models\EducationalContent;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EducationalContentController extends Controller
{
    public function index()
    {
        // Logika Admin: Menampilkan semua data (termasuk draft) untuk dikelola
        $contents = EducationalContent::with('destination')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.educational-contents.index', compact('contents'));
    }

    public function create()
    {
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.educational-contents.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'nullable|exists:destinations,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:article,video',
            'content' => 'required|string',
'video_url' => 'nullable|url',
'journal_url' => 'nullable|url',
'thumbnail' => 'nullable|image|max:2048',

            'status' => 'required|in:published,draft',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('educational-contents', 'public');
        }

        EducationalContent::create($validated);

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Content created successfully');
    }

    public function edit($id)
    {
        $educationalContent = EducationalContent::findOrFail($id);
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.educational-contents.edit', compact('educationalContent', 'destinations'));
    }

    public function update(Request $request, $id)
    {
        $educationalContent = EducationalContent::findOrFail($id);

        $validated = $request->validate([
            'destination_id' => 'nullable|exists:destinations,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:article,video',
            'content' => 'required|string',
'video_url' => 'nullable|url',
'journal_url' => 'nullable|url',
'thumbnail' => 'nullable|image|max:2048',

            'status' => 'required|in:published,draft',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            if ($educationalContent->thumbnail) {
                Storage::disk('public')->delete($educationalContent->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('educational-contents', 'public');
        }

        $educationalContent->update($validated);

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Content updated successfully');
    }

    public function destroy($id)
    {
        $educationalContent = EducationalContent::findOrFail($id);

        if ($educationalContent->thumbnail) {
            Storage::disk('public')->delete($educationalContent->thumbnail);
        }

        $educationalContent->delete();

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Content deleted successfully');
    }
}