<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternalInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class InternalInformationController extends Controller
{
    public function index(): View
    {
        $informations = InternalInformation::latest()->get();
        return view('admin.panduan.index', compact('informations'));
    }

    public function create(): View
    {
        return view('admin.panduan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:tutorial,memo',
            'content' => 'nullable|string',
            'attachment' => 'nullable|mimes:pdf|max:15360',
        ]);

        $data = $request->only(['title', 'type', 'content']);

        if ($request->hasFile('attachment')) {
            $data['attachment_url'] = $request->file('attachment')->store('attachments', 'public');
        }

        InternalInformation::create($data);

        return redirect()->route('admin.internal-informations.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $information = InternalInformation::findOrFail($id);
        return view('admin.panduan.edit', compact('information'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $info = InternalInformation::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:tutorial,memo',
            'content' => 'nullable|string',
            'attachment' => 'nullable|mimes:pdf|max:15360',
        ]);

        $data = $request->only(['title', 'type', 'content']);

        if ($request->hasFile('attachment')) {
            if ($info->attachment_url) {
                Storage::disk('public')->delete($info->attachment_url);
            }
            $data['attachment_url'] = $request->file('attachment')->store('attachments', 'public');
        }

        $info->update($data);

        return redirect()->route('admin.internal-informations.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $info = InternalInformation::findOrFail($id);
        
        if ($info->attachment_url) {
            Storage::disk('public')->delete($info->attachment_url);
        }
        
        $info->delete();

        return redirect()->route('admin.internal-informations.index')->with('success', 'Data berhasil dihapus.');
    }
}
