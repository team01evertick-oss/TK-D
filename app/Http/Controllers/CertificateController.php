<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    /**
     * Store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'order' => 'required|integer|unique:tbl_certificate,order',

            // multiple images
            'images' => 'required|array',
            'images.*' => 'image|mimes:png,jpg,jpeg'
        ]);

        $imagePaths = [];

        // upload multiple images
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('certificate', 'public');

                $imagePaths[] = $path;
            }
        }

        Certificate::create([
            'title' => $validated['title'],
            'order' => $validated['order'],
            'images' => $imagePaths
        ]);

        return back()->with('success', 'Certificate created successfully!');
    }

    /**
     * Update
     */
    public function update(Request $request, string $id)
    {
        $certificate = Certificate::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'order' => 'required|integer|unique:tbl_certificate,order,' . $certificate->id,

            'images.*' => 'nullable|image|mimes:png,jpg,jpeg',
            'old_images' => 'nullable|array'
        ]);

        // remaining old images
        $remainingImages = $request->old_images ?? [];

        // delete removed images
        foreach ($certificate->images ?? [] as $oldImage) {

            if (!in_array($oldImage, $remainingImages)) {

                Storage::disk('public')->delete($oldImage);
            }
        }

        // upload new images
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('certificate', 'public');

                $remainingImages[] = $path;
            }
        }

        $certificate->update([
            'title' => $validated['title'],
            'order' => $validated['order'],
            'images' => $remainingImages
        ]);

        return back()->with('success', 'Certificate updated!');
    }

    /**
     * Delete
     */
    public function destroy(string $id)
    {
        $certificate = Certificate::findOrFail($id);

        // delete all images
        if ($certificate->images) {

            foreach ($certificate->images as $image) {

                Storage::disk('public')->delete($image);
            }
        }

        $certificate->delete();

        return back()->with('success', 'Certificate deleted!');
    }
}
