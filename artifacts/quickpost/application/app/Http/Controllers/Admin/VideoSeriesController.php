<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoSeries;
use App\Models\VideoSeriesEpisode;
use Illuminate\Http\Request;

class VideoSeriesController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle  = 'Video Series';
        $seriesList = VideoSeries::with(['user', 'latestEpisode'])
            ->withCount('episodes')
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('username', 'like', '%' . $request->search . '%'))
            )
            ->latest()
            ->paginate(getPaginate());

        return view('Admin::video_series.index', compact('pageTitle', 'seriesList'));
    }

    public function pause($id)
    {
        $series = VideoSeries::findOrFail($id);
        $series->update(['status' => VideoSeries::STATUS_PAUSED]);

        $notify[] = ['success', 'Series paused.'];
        return redirect()->back()->withNotify($notify);
    }

    public function resume($id)
    {
        $series = VideoSeries::findOrFail($id);
        $series->update(['status' => VideoSeries::STATUS_ACTIVE]);

        $notify[] = ['success', 'Series resumed.'];
        return redirect()->back()->withNotify($notify);
    }

    public function destroy($id)
    {
        $series = VideoSeries::findOrFail($id);
        $series->episodes()->delete();
        $series->delete();

        $notify[] = ['success', 'Series deleted.'];
        return redirect()->back()->withNotify($notify);
    }
}
