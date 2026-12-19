<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brands.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Brand::with('translation')->latest()->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        $locale = app()->getLocale();
                        $fallbackLocale = config('app.fallback_locale', 'en');

                        $translation = $row->translations->firstWhere('language_code', $locale);
                        if ($translation && !empty($translation->name)) {
                            return $translation->name;
                        }

                        $fallbackTranslation = $row->translations->firstWhere('language_code', $fallbackLocale);
                        if ($fallbackTranslation && !empty($fallbackTranslation->name)) {
                            return $fallbackTranslation->name;
                        }

                        $anyTranslation = $row->translations->first();
                        if ($anyTranslation && !empty($anyTranslation->name)) {
                            return $anyTranslation->name;
                        }

                        return $row->slug; // Fallback to slug if no name is found
                    })
                    ->addColumn('status', function ($row) {
                        $checked = $row->status == 'active' ? 'checked' : '';
                        return '<div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox" role="switch" data-id="' . $row->id . '" ' . $checked . '>
                                </div>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('admin.brands.edit', $row->id);
                        $deleteUrl = route('admin.brands.destroy', $row->id);
                        $btn = '<a href="' . $editUrl . '" class="btn btn-primary btn-sm me-1"><i class="fas fa-edit"></i></a>';
                        $btn .= '<button class="btn btn-danger btn-sm delete-btn" data-url="' . $deleteUrl . '"><i class="fas fa-trash"></i></button>';
                        return $btn;
                    })
                    ->rawColumns(['logo', 'status', 'action'])
                    ->make(true);
            } catch (\Exception $e) {
                Log::error('DataTables Error for Brands: ' . $e->getMessage());
                return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $activeLanguages = Language::where('active', 1)->get();
        return view('admin.brands.create', compact('activeLanguages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:brands,slug',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:active,inactive',
            'translations' => 'required|array',
            'translations.*.name' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        $brand = Brand::create([
            'slug' => $validated['slug'],
            'status' => $validated['status'],
            'logo_url' => $logoPath,
        ]);

        foreach ($validated['translations'] as $langCode => $data) {
            $brand->translations()->create([
                'language_code' => $langCode,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        $brand->load('translations');
        $activeLanguages = Language::where('active', 1)->get();
        return view('admin.brands.edit', compact('brand', 'activeLanguages'));
    }

    public function update(Request $request, Brand $brand)
    {
        $defaultLang = config('app.locale');
        $validated = $request->validate([
            'translations.' . $defaultLang . '.name' => 'required|string|max:255',
            'translations.*.name' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'logo_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        DB::beginTransaction();
        try {
            $logoPath = $brand->logo_url;
            if ($request->hasFile('logo_url')) {
                if ($logoPath) {
                    Storage::disk('public')->delete($logoPath);
                }
                $logoPath = $request->file('logo_url')->store('brands', 'public');
            }

            $brand->update([
                'logo_url' => $logoPath,
                'status' => $request->status ? 'active' : 'inactive',
            ]);

            foreach ($request->translations as $langCode => $data) {
                if (!empty($data['name'])) {
                    $brand->translations()->updateOrCreate(
                        ['language_code' => $langCode],
                        [
                            'name' => $data['name'],
                            'description' => $data['description'] ?? null,
                        ]
                    );
                } else {
                    $brand->translations()->where('language_code', $langCode)->delete();
                }
            }

            DB::commit();
            return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error updating brand with ID {$brand->id}: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating brand.')->withInput();
        }
    }

    public function destroy(Brand $brand)
    {
        try {
            if ($brand->logo_url) {
                Storage::disk('public')->delete($brand->logo_url);
            }
            $brand->delete(); // Relasi (translations) akan terhapus otomatis oleh database (cascade)
            return response()->json(['success' => true, 'message' => 'Brand deleted successfully.']);
        } catch (\Exception $e) {
            Log::error("Error deleting brand with ID {$brand->id}: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting brand.'], 500);
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            $brand = Brand::findOrFail($request->id);
            $brand->status = $request->status ? 'active' : 'inactive';
            $brand->save();
            return response()->json(['success' => true, 'message' => 'Brand status updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating status.'], 500);
        }
    }
}