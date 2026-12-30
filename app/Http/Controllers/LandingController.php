<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Carousel;
use App\Models\MediaGallery;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $setting = \App\Models\LandingSetting::first();
        $featuredPrograms = \App\Models\FeaturedProgram::all();
        $carousels = Carousel::where('is_active', true)->orderBy('order')->get();
        $latestNews = News::where('status', 'published')
            ->where('category', '!=', 'pengumuman')
            ->latest('published_at')
            ->take(2)
            ->get();

        $latestAnnouncements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestPortals = MediaGallery::latest()->take(4)->get();
        $latestGuides = \App\Models\InternalInformation::latest()->take(3)->get();
        $latestForms = \App\Models\FormDocument::latest()->take(3)->get();

        return view('landing.index', compact(
            'latestNews',
            'latestAnnouncements',
            'latestPortals',
            'latestGuides',
            'latestForms',
            'setting',
            'featuredPrograms',
            'carousels'
        ));
    }

    /**
     * Display the profile page.
     */
    public function profile()
    {
        $profile = \App\Models\CompanyProfiles::first();
        $leaders = \App\Models\CompanyLeader::all();
        return view('landing.profile', compact('profile', 'leaders'));
    }

    /**
     * Display the announcements page.
     */
    public function announcements()
    {
        $announcements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->paginate(12);

        return view('landing.announcements', compact('announcements'));
    }

    public function news(Request $request)
    {
        $query = News::where('status', 'published');

        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $news = $query
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $announcements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('landing.news', compact('news', 'announcements'));
    }

    /**
     * Display a specific news or announcement.
     */
    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::where('id', '!=', $news->id)
            ->where('status', 'published')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('landing.show-news', compact('news', 'relatedNews'));
    }

    /**
     * Display the gallery page.
     */
    public function gallery(Request $request)
    {
        $query = \App\Models\MediaGallery::latest('event_date');

        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $galleries = $query->paginate(12)->withQueryString();

        return view('landing.gallery', compact('galleries'));
    }

    public function viewPdf($id)
    {
        $gallery = \App\Models\MediaGallery::findOrFail($id);

        if (!$gallery->file_pdf) {
            abort(404);
        }

        return view('landing.view-pdf', compact('gallery'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $contact = \App\Models\CompanyContacts::first();
        return view('landing.contact', compact('contact'));
    }

    /**
     * Display the panduan page.
     */
    public function panduan(Request $request)
    {
        // 1. Buat query dasar untuk tutorial dan memo
        $queryTutorials = \App\Models\InternalInformation::where('type', 'tutorial');
        $queryMemos = \App\Models\InternalInformation::where('type', 'memo');

        // 2. Filter berdasarkan kata kunci pencarian (search)
        if ($request->filled('search')) {
            $search = $request->search;
            
            $queryTutorials->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });

            $queryMemos->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // 3. Filter berdasarkan tipe kategori dropdown
        if ($request->filled('type')) {
            if ($request->type == 'tutorial') {
                $memos = collect(); // Kosongkan memo jika yang dipilih hanya tutorial
                $tutorials = $queryTutorials->latest()->get();
            } elseif ($request->type == 'memo') {
                $tutorials = collect(); // Kosongkan tutorial jika yang dipilih hanya memo
                $memos = $queryMemos->latest()->get();
            } else {
                $tutorials = $queryTutorials->latest()->get();
                $memos = $queryMemos->latest()->get();
            }
        } else {
            $tutorials = $queryTutorials->latest()->get();
            $memos = $queryMemos->latest()->get();
        }

        return view('landing.panduan', compact('tutorials', 'memos'));
    }

    // Fungsi khusus untuk menampilkan PDF Panduan & Memo
    public function viewInternalPdf($id)
    {
        $item = \App\Models\InternalInformation::findOrFail($id);

        if (!$item->attachment_url) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        $path = storage_path('app/public/' . $item->attachment_url);

        if (!file_exists($path)) {
            $path = public_path($item->attachment_url);
            if (!file_exists($path)) {
                abort(404, 'File fisik tidak ditemukan di server.');
            }
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="document.pdf"'
        ]);
    }

    public function forms(Request $request)
    {
        // Jika sudah ada model FormDocument (kolom: title, category, description, file_url)
        $query = \App\Models\FormDocument::latest();

        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $forms = $query->paginate(12)->withQueryString();

        return view('landing.forms', compact('forms'));
    }

    public function downloadForm($id)
    {
        $form = \App\Models\FormDocument::findOrFail($id);

        $cleanPath = ltrim(str_replace(['storage/', 'public/'], '', $form->file_url), '/');

        $path = storage_path('app/public/' . $cleanPath);
        if (!file_exists($path)) {
            $path = public_path($form->file_url);
            if (!file_exists($path)) {
                abort(404, 'File form tidak ditemukan.');
            }
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $fileName = \Illuminate\Support\Str::slug($form->title ?: 'form-dokumen') . ($extension ? '.' . $extension : '');

        return response()->download($path, $fileName);
    }

       public function telepon(Request $request)
    {
        $query = \App\Models\PhoneExtension::query();

        // 1. Filter per kolom header
        if ($request->filled('department') && $request->department !== 'all') {
            $query->where('department', $request->department);
        }

        if ($request->filled('area_name')) {
            $query->where('area_name', 'like', '%' . $request->area_name . '%');
        }

        if ($request->filled('floor') && $request->floor !== 'all') {
            $query->where('floor', $request->floor);
        }

        if ($request->filled('tower') && $request->tower !== 'all') {
            $query->where('tower', $request->tower);
        }

        if ($request->filled('extension_number')) {
            $query->where('extension_number', 'like', '%' . $request->extension_number . '%');
        }

        // 2. Pencarian lintas kolom (Departemen, Nama Area, Lantai, Tower, Nomor Extension)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('department', 'like', "%{$search}%")
                  ->orWhere('area_name', 'like', "%{$search}%")
                  ->orWhere('floor', 'like', "%{$search}%")
                  ->orWhere('tower', 'like', "%{$search}%")
                  ->orWhere('extension_number', 'like', "%{$search}%");
            });
        }

        // 3. Sorting kolom yang aman
        $allowedSorts = ['id', 'department', 'area_name', 'floor', 'tower', 'extension_number'];
        $sortBy = in_array($request->get('sort'), $allowedSorts) ? $request->get('sort') : 'id';
        $sortDir = $request->get('dir') === 'desc' ? 'desc' : 'asc';

        $extensions = $query->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->withQueryString();

        // 4. Daftar opsi unik untuk dropdown filter header
        $departments = \App\Models\PhoneExtension::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $floors = \App\Models\PhoneExtension::whereNotNull('floor')
            ->where('floor', '!=', '')
            ->distinct()
            ->orderBy('floor')
            ->pluck('floor');

        $towers = \App\Models\PhoneExtension::whereNotNull('tower')
            ->where('tower', '!=', '')
            ->distinct()
            ->orderBy('tower')
            ->pluck('tower');

        return view('landing.telepon', compact('extensions', 'departments', 'floors', 'towers'));
    }

}