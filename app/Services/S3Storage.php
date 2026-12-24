<?php

namespace App\Services;

use Aws\S3\S3Client;

class S3Storage
{
    private function client(): S3Client
    {
        $options = ['region' => config('sparklab.region'), 'version' => 'latest'];

        if (config('sparklab.key')) {
            $options['credentials'] = [
                'key'    => config('sparklab.key'),
                'secret' => config('sparklab.secret'),
            ];
        }

        return new S3Client($options);
    }

    public function upload(string $localPath, string $key): void
    {
        $this->client()->putObject([
            'Bucket'     => config('sparklab.bucket'),
            'Key'        => $key,
            'SourceFile' => $localPath,
        ]);
    }

    public function get(string $key): string
    {
        return (string) $this->client()->getObject([
            'Bucket' => config('sparklab.bucket'),
            'Key'    => $key,
        ])['Body'];
    }
}