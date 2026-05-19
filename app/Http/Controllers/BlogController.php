<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    /**
     * BACKEND PAGE
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $blogs = Blog::when($search, function ($query) use ($search) {

                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

            })
            ->orderBy('order')
            ->latest()
            ->get();

        return view(
            'pages.backend.BlogPage',
            compact('blogs')
        );
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'required|string',

            'order' => 'required|integer|min:0|unique:tbl_blog,order',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MAIN IMAGE
        |--------------------------------------------------------------------------
        */
        $mainImage = null;

        if ($request->hasFile('image')) {

            $mainImage = $request
                ->file('image')
                ->store('blogs', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | GALLERY
        |--------------------------------------------------------------------------
        */
        $gallery = [];

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $img) {

                $gallery[] = $img->store(
                    'blogs/gallery',
                    'public'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE
        |--------------------------------------------------------------------------
        */
        Blog::create([
            'title' => $validated['title'],

            'slug' => $this->generateUniqueSlug(
                $validated['title']
            ),

            'short_description' =>
                $validated['short_description'] ?? null,

            'description' =>
                $validated['description'],

            'order' =>
                $validated['order'],

            'image' =>
                $mainImage,

            'images' =>
                $gallery,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog created successfully'
        ]);
    }

    /**
     * SHOW DETAIL PAGE
     */
    public function show($slug)
    {
        $blog = Blog::where(
            'slug',
            $slug
        )->firstOrFail();

        return view(
            'pages.frontend.BlogDetail',
            compact('blog')
        );
    }

    /**
     * UPDATE
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'required|string',

            'order' => [
                'required',
                'integer',
                'min:0',
                Rule::unique('tbl_blog', 'order')->ignore($id),
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MAIN IMAGE
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('image')) {

            if (
                $blog->image &&
                Storage::disk('public')->exists($blog->image)
            ) {
                Storage::disk('public')->delete(
                    $blog->image
                );
            }

            $blog->image = $request
                ->file('image')
                ->store('blogs', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | GALLERY
        |--------------------------------------------------------------------------
        */
        /*
        |--------------------------------------------------------------------------
        | REMOVE GALLERY
        |--------------------------------------------------------------------------
        */
        if ($request->remove_gallery == 'true') {

            if ($blog->images) {

                foreach ($blog->images as $oldImage) {

                    if (
                        Storage::disk('public')->exists($oldImage)
                    ) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }

            $blog->images = [];
        }
        if ($request->hasFile('images')) {

            if ($blog->images) {

                foreach ($blog->images as $oldImage) {

                    if (
                        Storage::disk('public')->exists($oldImage)
                    ) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }

            $gallery = [];

            foreach ($request->file('images') as $img) {

                $gallery[] = $img->store(
                    'blogs/gallery',
                    'public'
                );
            }

            $blog->images = $gallery;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */
        $blog->update([
            'title' => $validated['title'],

            'slug' => $this->generateUniqueSlug(
                $validated['title'],
                $blog->id
            ),

            'short_description' =>
                $validated['short_description'] ?? null,

            'description' =>
                $validated['description'],

            'order' =>
                $validated['order'],

            'image' =>
                $blog->image,

            'images' =>
                $blog->images,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog updated successfully'
        ]);
    }

    /**
     * DELETE
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | DELETE MAIN IMAGE
        |--------------------------------------------------------------------------
        */
        if (
            $blog->image &&
            Storage::disk('public')->exists($blog->image)
        ) {
            Storage::disk('public')->delete(
                $blog->image
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DELETE GALLERY
        |--------------------------------------------------------------------------
        */
        if ($blog->images) {

            foreach ($blog->images as $img) {

                if (
                    Storage::disk('public')->exists($img)
                ) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }

    /**
     * UNIQUE SLUG
     */
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);

        $originalSlug = $slug;

        $count = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {

                    $query->where('id', '!=', $ignoreId);

                })
                ->exists()
        ) {

            $slug = $originalSlug . '-' . $count;

            $count++;
        }

        return $slug;
    }
}
