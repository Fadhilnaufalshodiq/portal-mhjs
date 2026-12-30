<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MediaGallery;

class MediaGalleryController extends Controller
{
    public function index()
    {
        $galleries = MediaGallery::latest('event_date')->paginate(12);
        return view('admin.media-gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.media-gallery.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Validasi berdasarkan kategori
        $request->validate([
            'link' => 'nullable|url',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
        ]);

        if (!$request->filled('link') && !$request->hasFile('file_pdf')) {

            return back()
                ->withErrors([
                    'link' => 'Isi Link Portal atau Upload PDF.'
                ])
                ->withInput();

        }

        $data = $request->only([
            'title',
            'description',
            'link',
            'category',
            'event_date'
        ]);

        if (empty($data['event_date'])) {
            $data['event_date'] = now();
        }

        // Upload PDF
        if ($request->hasFile('file_pdf')) {

            $file = $request->file('file_pdf');

            $filename = time().'_document.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/document'), $filename);

            $data['file_pdf'] = 'uploads/document/'.$filename;

            $data['link'] = null;
        }
        // Jika menggunakan Link
        if ($request->filled('link')) {
            $data['file_pdf'] = null;
        }

        // Upload gambar
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = time().'_gallery.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/gallery'), $filename);

            $data['image_url'] = 'uploads/gallery/'.$filename;
        }

        MediaGallery::create($data);

        return redirect()
            ->route('admin.media-galleries.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gallery = MediaGallery::findOrFail($id);
        return view('admin.media-gallery.form', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = MediaGallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

                $request->validate([
            'link' => 'nullable|url',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
        ]);

        if (!$request->filled('link') && !$request->hasFile('file_pdf') && !$gallery->file_pdf) {

            return back()
                ->withErrors([
                    'link' => 'Silakan isi Link Portal atau upload PDF.'
                ])
                ->withInput();

        }

        $data = $request->only([
            'title',
            'description',
            'link',
            'category',
            'event_date'
        ]);

        if (empty($data['event_date'])) {
            $data['event_date'] = now();
        }

        // Upload PDF
        if ($request->hasFile('file_pdf')) {

            if ($gallery->file_pdf && file_exists(public_path($gallery->file_pdf))) {
                unlink(public_path($gallery->file_pdf));
            }

            $file = $request->file('file_pdf');

            $filename = time().'_document.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/document'), $filename);

            $data['file_pdf'] = 'uploads/document/'.$filename;

            $data['link'] = null;
        }

        if ($request->filled('link')) {

            if ($gallery->file_pdf && file_exists(public_path($gallery->file_pdf))) {
                unlink(public_path($gallery->file_pdf));
            }

            $data['file_pdf'] = null;
        }

        // Upload gambar
        if ($request->hasFile('image')) {

            if ($gallery->image_url && file_exists(public_path($gallery->image_url))) {
                unlink(public_path($gallery->image_url));
            }

            $file = $request->file('image');

            $filename = time().'_gallery.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/gallery'), $filename);

            $data['image_url'] = 'uploads/gallery/'.$filename;
        }

        $gallery->update($data);

        return redirect()
            ->route('admin.media-galleries.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = MediaGallery::findOrFail($id);

        if ($gallery->image_url && file_exists(public_path($gallery->image_url))) {
            unlink(public_path($gallery->image_url));
        }

        if ($gallery->file_pdf && file_exists(public_path($gallery->file_pdf))) {
            unlink(public_path($gallery->file_pdf));
        }

        $gallery->delete();

        return redirect()
            ->route('admin.media-galleries.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}