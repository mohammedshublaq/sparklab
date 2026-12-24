<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\SparkRun;
use App\Services\EmrRunner;
use Throwable;

class RunController extends Controller
{
    public function index(EmrRunner $emr)
    {
        $runs = SparkRun::with('dataset')->latest()->get();

        foreach ($runs as $run) {
            $this->tryRefresh($emr, $run);
        }

        return view('runs.index', ['runs' => $runs]);
    }

    public function store(Dataset $dataset, EmrRunner $emr)
    {
        if (! config('sparklab.cluster_id')) {
            return back()->withErrors(['run' => 'رقم الكلاستر EMR_CLUSTER_ID غير موجود في .env']);
        }

        $run = SparkRun::create([
            'dataset_id' => $dataset->id,
            'cluster_id' => config('sparklab.cluster_id'),
        ]);

        try {
            $emr->submit($run);
        } catch (Throwable $e) {
            report($e);
            $run->update(['status' => 'Failed', 'error' => 'تعذر إرسال المهمة إلى EMR.']);
        }

        return redirect()->route('runs.show', $run);
    }

    public function show(SparkRun $run, EmrRunner $emr)
    {
        $ok = $this->tryRefresh($emr, $run);

        return view('runs.show', ['run' => $run, 'ok' => $ok]);
    }

    public function download(SparkRun $run)
    {
        abort_unless($run->result, 404);

        return response()->streamDownload(
            fn () => print(json_encode($run->result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)),
            'result-' . $run->id . '.json',
            ['Content-Type' => 'application/json']
        );
    }

    private function tryRefresh(EmrRunner $emr, SparkRun $run): bool
    {
        try {
            $emr->refresh($run);

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}