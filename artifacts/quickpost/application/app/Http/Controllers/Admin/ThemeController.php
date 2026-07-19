<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\Theme;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThemeController extends Controller
{
    public function index()
    {
        $pageTitle  = 'Theme Manager';
        $themes     = Theme::latest()->get();
        $activeSlug = activeTemplateName();
        // Pre-compute which themes have a real preset folder so the view can badge them
        $presetReady = $themes->mapWithKeys(fn ($t) => [
            $t->slug => is_dir(resource_path('views/presets/' . $t->slug))
        ]);
        return view('Admin::setting.theme_manager', compact('pageTitle', 'themes', 'activeSlug', 'presetReady'));
    }

    public function create()
    {
        $pageTitle = 'Add Theme';
        return view('Admin::setting.theme_form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:100',
            'slug'               => 'required|regex:/^[a-zA-Z0-9_\-]+$/|max:100|unique:themes,slug',
            'sample_url'         => 'nullable|url|max:500',
            'import_notes'       => 'nullable|string',
            'preview_images'     => 'nullable|array',
            'preview_images.*'   => ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png', 'webp'])],
        ]);

        $theme               = new Theme();
        $theme->name         = $request->name;
        $theme->slug         = $request->slug;
        $theme->sample_url   = $request->sample_url ?: null;
        $theme->import_notes = $request->import_notes ?: null;
        $theme->is_system    = 0;

        $images = [];
        if ($request->hasFile('preview_images')) {
            $basePath = getFilePath('themePreview') . '/' . $theme->slug;
            foreach ($request->file('preview_images') as $file) {
                if ($file && $file->isValid()) {
                    $images[] = fileUploader($file, $basePath);
                }
            }
        }
        $theme->preview_images = $images;
        $theme->save();

        $notify[] = ['success', 'Theme [' . $theme->name . '] added successfully'];
        return redirect()->route('admin.setting.theme.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Theme';
        $theme     = Theme::findOrFail($id);
        return view('Admin::setting.theme_form', compact('pageTitle', 'theme'));
    }

    public function update(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);

        $request->validate([
            'name'               => 'required|string|max:100',
            'sample_url'         => 'nullable|url|max:500',
            'import_notes'       => 'nullable|string',
            'preview_images'     => 'nullable|array',
            'preview_images.*'   => ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png', 'webp'])],
        ]);

        $theme->name         = $request->name;
        $theme->sample_url   = $request->sample_url ?: null;
        $theme->import_notes = $request->import_notes ?: null;

        $images = $theme->previewImages();
        if ($request->hasFile('preview_images')) {
            $basePath = getFilePath('themePreview') . '/' . $theme->slug;
            foreach ($request->file('preview_images') as $file) {
                if ($file && $file->isValid()) {
                    $images[] = fileUploader($file, $basePath);
                }
            }
        }
        $theme->preview_images = $images;
        $theme->save();

        $notify[] = ['success', 'Theme updated successfully'];
        return redirect()->route('admin.setting.theme.index')->withNotify($notify);
    }

    public function activate($id)
    {
        $theme = Theme::findOrFail($id);

        $general                  = GeneralSetting::first();
        $general->active_template = $theme->slug;
        $general->save(); // triggers Cache::forget('GeneralSetting') via model boot

        // Immediately replace the cache entry so activeTemplateName() resolves correctly
        Cache::put('GeneralSetting', $general);

        $presetExists = is_dir(resource_path('views/presets/' . $theme->slug));
        if (!$presetExists) {
            $notify[] = ['warning', $theme->name . ' is now the designated theme. Note: the preset folder for slug [' . $theme->slug . '] does not exist yet, so the public site will display the default theme until it is created.'];
        } else {
            $notify[] = ['success', $theme->name . ' is now the active frontend theme'];
        }
        return redirect()->route('admin.setting.theme.index')->withNotify($notify);
    }

    public function delete($id)
    {
        $theme = Theme::findOrFail($id);

        if ($theme->is_system) {
            $notify[] = ['error', 'System themes cannot be deleted'];
            return redirect()->route('admin.setting.theme.index')->withNotify($notify);
        }

        if (activeTemplateName() === $theme->slug) {
            $notify[] = ['error', 'Cannot delete the currently active theme'];
            return redirect()->route('admin.setting.theme.index')->withNotify($notify);
        }

        foreach ($theme->previewImages() as $filename) {
            $path = $theme->previewDir() . '/' . $filename;
            if (file_exists($path) && is_file($path)) {
                @unlink($path);
            }
        }

        $theme->delete();

        $notify[] = ['success', 'Theme deleted successfully'];
        return redirect()->route('admin.setting.theme.index')->withNotify($notify);
    }

    public function imageDelete(Request $request)
    {
        $request->validate([
            'theme_id' => 'required|integer|exists:themes,id',
            'filename' => 'required|string|max:255',
        ]);

        $theme    = Theme::findOrFail($request->theme_id);
        $filename = basename($request->filename);

        $path = $theme->previewDir() . '/' . $filename;
        if (file_exists($path) && is_file($path)) {
            @unlink($path);
        }

        $images = array_values(array_filter(
            $theme->previewImages(),
            fn($f) => $f !== $filename
        ));
        $theme->preview_images = $images;
        $theme->save();

        return response()->json(['success' => true]);
    }
}
