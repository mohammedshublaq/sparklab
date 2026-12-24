<?php

namespace App\Services;

use App\Models\SparkRun;
use Aws\Emr\EmrClient;
use Aws\S3\Exception\S3Exception;

class EmrRunner
{
    public function __construct(private S3Storage $storage) {}

    private function client(): EmrClient
    {
        $options = ['region' => config('sparklab.region'), 'version' => 'latest'];

        if (config('sparklab.key')) {
            $options['credentials'] = [
                'key'    => config('sparklab.key'),
                'secret' => config('sparklab.secret'),
            ];
        }

        return new EmrClient($options);
    }

    public function submit(SparkRun $run): void
    {
        $dataset = $run->dataset;
        $output = 's3://' . config('sparklab.bucket') . '/output/' . $run->id;

        $args = [
            'spark-submit', '--deploy-mode', 'cluster', config('sparklab.script'),
            '--input', $dataset->s3Uri(),
            '--format', $dataset->format,
            '--output', $output,
        ];

        if ($dataset->multiline) {
            $args[] = '--multiline';
        }

        $response = $this->client()->addJobFlowSteps([
            'JobFlowId' => $run->cluster_id,
            'Steps'     => [[
                'Name'            => 'sparklab-' . $run->id,
                'ActionOnFailure' => 'CONTINUE',
                'HadoopJarStep'   => ['Jar' => 'command-runner.jar', 'Args' => $args],
            ]],
        ]);

        $run->update(['step_id' => $response['StepIds'][0]]);
    }

    public function refresh(SparkRun $run): void
    {
        if ($run->isFinished() || ! $run->step_id) {
            return;
        }

        $status = $this->client()->describeStep([
            'ClusterId' => $run->cluster_id,
            'StepId'    => $run->step_id,
        ])['Step']['Status'];

        match ($status['State']) {
            'PENDING' => $run->update(['status' => 'Pending']),
            'RUNNING', 'CANCEL_PENDING' => $run->update(['status' => 'Running']),
            'COMPLETED' => $this->complete($run),
            default => $this->fail($run, $status['FailureDetails']['Message'] ?? null),
        };
    }

    private function complete(SparkRun $run): void
    {
        $key = 'output/' . $run->id . '/result.json';

        try {
            $result = json_decode($this->storage->get($key), true);
        } catch (S3Exception $e) {
            if ($e->getAwsErrorCode() !== 'NoSuchKey') {
                throw $e;
            }
            $result = null;
        }

        if (! is_array($result)) {
            $run->update(['status' => 'Failed', 'error' => 'انتهت المهمة بدون ملف نتيجة.']);

            return;
        }

        $run->update(['status' => 'Completed', 'result' => $result, 'result_key' => $key]);
    }

    private function fail(SparkRun $run, ?string $message): void
    {
        // السكربت بيكتب سبب الفشل في error.json
        try {
            $error = json_decode($this->storage->get('output/' . $run->id . '/error.json'), true);
            $message = $error['error'] ?? $message;
        } catch (S3Exception) {
            // ما في ملف خطأ، بنستخدم رسالة EMR
        }

        $run->update([
            'status' => 'Failed',
            'error'  => mb_substr($message ?: 'فشلت المهمة على EMR.', 0, 500),
        ]);
    }
}