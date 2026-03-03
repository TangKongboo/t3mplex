<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminSolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::latest()->paginate(12);
        return view('admin.solutions.index', compact('solutions'));
    }

    public function create()
    {
        return view('admin.solutions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:160'],
            'slug' => ['nullable','string','max:180','unique:solutions,slug'],
            'excerpt' => ['nullable','string','max:300'],
            'content' => ['nullable','string','max:20000'],
            'icon' => ['nullable','string','max:80'],
            'cover_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['slug'] = $this->makeSlug($data['title'], $data['slug'] ?? null);
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('solutions', 'public');
        }

        Solution::create($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution created successfully.');
    }

    public function edit(Solution $solution)
    {
        return view('admin.solutions.edit', compact('solution'));
    }

    public function update(Request $request, Solution $solution)
    {
        $data = $request->validate([
            'title' => ['required','string','max:160'],
            'slug' => ['nullable','string','max:180','unique:solutions,slug,'.$solution->id],
            'excerpt' => ['nullable','string','max:300'],
            'content' => ['nullable','string','max:20000'],
            'icon' => ['nullable','string','max:80'],
            'cover_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_cover_image' => ['nullable','boolean'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['slug'] = $this->makeSlug($data['title'], $data['slug'] ?? null, $solution->id);
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        if (!empty($data['remove_cover_image']) && $solution->cover_image) {
            Storage::disk('public')->delete($solution->cover_image);
            $data['cover_image'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($solution->cover_image) {
                Storage::disk('public')->delete($solution->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('solutions', 'public');
        }

        unset($data['remove_cover_image']);

        $solution->update($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution updated successfully.');
    }

    public function destroy(Solution $solution)
    {
        if ($solution->cover_image) {
            Storage::disk('public')->delete($solution->cover_image);
        }
        $solution->delete();

        return redirect()->route('admin.solutions.index')->with('success', 'Solution deleted.');
    }

    private function makeSlug(string $title, ?string $slug = null, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title);
        $final = $base;
        $i = 2;

        while (
            Solution::where('slug', $final)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $final = $base.'-'.$i;
            $i++;
        }

        return $final;
    }
}