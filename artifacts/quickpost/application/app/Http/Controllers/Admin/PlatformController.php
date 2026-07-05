<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Platform';
        $items = Platform::latest()->searchable(['name'])->paginate(getPaginate());
        return view('Admin::platform.index', compact('items', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg','jpeg','png'])],
        ]);

        $platform = Platform::findOrFail($id);
        $path = getFilePath('platform');
            if ($request->hasFile('image')) {
                try {
                    $platform->image = fileUploader($request->image,$path, getFileSize('platform'));
                } catch (\Exception $exp) {
                    $notify[] = ['error', 'Couldn\'t upload the logo'];
                    return back()->withNotify($notify);
                }
            }
        $platform->save();

        $notify[] = ['success', 'Platform updated successfully'];
        return to_route('admin.platform.index')->withNotify($notify);
    }


    public function status($id)
    {
        $platform = Platform::findOrFail($id);
        $platform->status = $platform->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $platform->save();

        $notify[] = ['success', 'Platform status updated successfully'];
        return to_route('admin.platform.index')->withNotify($notify);
    }

}
