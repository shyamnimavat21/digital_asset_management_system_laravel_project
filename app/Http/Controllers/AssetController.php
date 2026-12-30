<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        $assets = $query->paginate(10)->withQueryString();
        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'file'        => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,mp4,mov,docx,xlsx,zip|max:51200',
        ]);

        $file = $request->file('file');
        $path = $file->store('assets', 'public');

        Asset::create([
            'title'         => $validated['title'],
            'category'      => $validated['category'],
            'description'   => $validated['description'] ?? null,
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
            'file_type'     => $file->getClientMimeType(),
            'file_size'     => $file->getSize(),
        ]);

        return redirect()->route('assets.index')->with('success', 'Asset uploaded successfully!');
    }

    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,mp4,mov,docx,xlsx,zip|max:51200',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($asset->file_path);
            $file = $request->file('file');
            $asset->file_path     = $file->store('assets', 'public');
            $asset->original_name = $file->getClientOriginalName();
            $asset->file_type     = $file->getClientMimeType();
            $asset->file_size     = $file->getSize();
        }

        $asset->title       = $validated['title'];
        $asset->category    = $validated['category'];
        $asset->description = $validated['description'] ?? null;
        $asset->save();

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully!');
    }

    public function destroy(Asset $asset)
    {
        Storage::disk('public')->delete($asset->file_path);
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully!');
    }
}
