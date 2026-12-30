<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CompanyProfiles;
use App\Models\CompanyLeader;
use Illuminate\Support\Facades\Storage;

class CompanyProfilesController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfiles::first();
        $leaders = CompanyLeader::all();
        return view('admin.company-profiles.edit', compact('profile', 'leaders'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        $profile = CompanyProfiles::firstOrNew();
        $data = $request->only([
            'title',
            'vision',
            'mission'
        ]);

        if ($request->hasFile('image')) {
            if ($profile->image_url && file_exists(public_path($profile->image_url))) {
                unlink(public_path($profile->image_url));
            }
            $file = $request->file('image');
            $filename = time() . '_company-profiles.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/company-profiles'), $filename);
            $data['image_url'] = 'uploads/company-profiles/' . $filename;
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->back()->with('success', 'Profil Company berhasil diperbarui.');
    }
}
