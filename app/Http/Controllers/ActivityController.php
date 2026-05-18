<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Herosection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    /**
     * BACKEND PAGE
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $hero = Herosection::where(
            'page',
            'activity'
        )->first();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        $activities = Activity::when($search, function ($query) use ($search) {

            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");

        })->latest()->get();

        return view(
            'pages.backend.BusinessActivitiesPage',
            compact(
                'hero',
                'activities'
            )
        );
    }

    public function showByCategory($category)
    {
        $activities = Activity::whereRaw('LOWER(category) = ?', [strtolower($category)])
            ->latest()
            ->get();

        return view('pages.frontend.Activity', compact('activities', 'category'));
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'required|image',
            'images.*' => 'nullable|image'
        ]);

        $mainImage = $request->file('image')
            ? $request->file('image')->store('activities', 'public')
            : null;

        $gallery = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $gallery[] = $img->store('activities/gallery', 'public');
            }
        }

        Activity::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'category' => strtolower($validated['category']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'image' => $mainImage,
            'images' => $gallery,
        ]);

        return back()->with('success', 'Activity created successfully.');
    }

    /**
     * FRONTEND DETAIL PAGE
     */
    public function show($slug)
    {
        $activity = Activity::where(
            'slug',
            $slug
        )->firstOrFail();

        return view(
            'pages.frontend.ActivityDetailPage',
            compact('activity')
        );
    }

    /**
     * UPDATE
     */
    public function update(Request $request, string $id)
    {
        $activity = Activity::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|image',
            'images.*' => 'nullable|image'
        ]);

        // MAIN IMAGE
        if ($request->hasFile('image')) {
            if ($activity->image && Storage::disk('public')->exists($activity->image)) {
                Storage::disk('public')->delete($activity->image);
            }

            $activity->image = $request->file('image')->store('activities', 'public');
        }

        // GALLERY
        if ($request->hasFile('images')) {

            if ($activity->images) {
                foreach ($activity->images as $old) {
                    if (Storage::disk('public')->exists($old)) {
                        Storage::disk('public')->delete($old);
                    }
                }
            }

            $gallery = [];

            foreach ($request->file('images') as $img) {
                $gallery[] = $img->store('activities/gallery', 'public');
            }

            $activity->images = $gallery;
        }

        $activity->update([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title'], $activity->id),
            'category' => strtolower($validated['category']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'image' => $activity->image,
            'images' => $activity->images,
        ]);

        return back()->with('success', 'Activity updated successfully.');
    }

    /**
     * DELETE
     */
    public function destroy(string $id)
    {
        $activity = Activity::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | DELETE MAIN IMAGE
        |--------------------------------------------------------------------------
        */
        if (
            $activity->image &&
            Storage::disk('public')->exists($activity->image)
        ) {
            Storage::disk('public')->delete(
                $activity->image
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DELETE GALLERY
        |--------------------------------------------------------------------------
        */
        if ($activity->images) {

            foreach ($activity->images as $img) {

                if (
                    Storage::disk('public')->exists($img)
                ) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $activity->delete();

        return back()->with(
            'success',
            'Activity deleted successfully.'
        );
    }
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (
            Activity::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}

