<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationalContent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EducationalContentController extends Controller
{
    public function index()
    {
        $contents = EducationalContent::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.educational-contents.index', compact('contents'));
    }

    public function create()
    {
        return view('admin.educational-contents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:marine_conservation,local_culture,ecotourism,sustainability',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'status' => 'required|in:published,draft',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('educational', 'public');
        }

        EducationalContent::create($validated);

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Educational content created successfully');
    }

    public function edit(EducationalContent $educationalContent)
    {
        return view('admin.educational-contents.edit', compact('educationalContent'));
    }

    public function update(Request $request, EducationalContent $educationalContent)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:marine_conservation,local_culture,ecotourism,sustainability',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'status' => 'required|in:published,draft',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            if ($educationalContent->thumbnail) {
                Storage::disk('public')->delete($educationalContent->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('educational', 'public');
        }

        $educationalContent->update($validated);

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Educational content updated successfully');
    }

    public function destroy(EducationalContent $educationalContent)
    {
        if ($educationalContent->thumbnail) {
            Storage::disk('public')->delete($educationalContent->thumbnail);
        }
        
        $educationalContent->delete();

        return redirect()->route('admin.educational-contents.index')
            ->with('success', 'Educational content deleted successfully');
    }
}