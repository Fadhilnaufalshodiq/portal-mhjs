<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormDocumentController extends Controller
{
    public function index()
    {
        $forms = FormDocument::latest()->paginate(12);
        return view('admin.form-documents.index', compact('forms'));
    }

    public function create()
    {
        return view('admin.form-documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string',
            'file'        => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $path = $request->file('file')->store('forms', 'public');

        FormDocument::create([
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'description' => $validated['description'] ?? null,
            'file_url'    => $path,
        ]);

        return redirect()->route('admin.form-documents.index')
            ->with('success', 'Form berhasil diunggah.');
    }

    public function edit(FormDocument $formDocument)
    {
        return view('admin.form-documents.edit', compact('formDocument'));
    }

    public function update(Request $request, FormDocument $formDocument)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $data = [
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('file')) {
            if ($formDocument->file_url && Storage::disk('public')->exists($formDocument->file_url)) {
                Storage::disk('public')->delete($formDocument->file_url);
            }
            $data['file_url'] = $request->file('file')->store('forms', 'public');
        }

        $formDocument->update($data);

        return redirect()->route('admin.form-documents.index')
            ->with('success', 'Data form berhasil diperbarui.');
    }

    public function destroy(FormDocument $formDocument)
    {
        if ($formDocument->file_url && Storage::disk('public')->exists($formDocument->file_url)) {
            Storage::disk('public')->delete($formDocument->file_url);
        }

        $formDocument->delete();

        return redirect()->route('admin.form-documents.index')
            ->with('success', 'Form berhasil dihapus.');
    }
}