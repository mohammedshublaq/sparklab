<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $fillable = ['name', 'format', 'multiline', 'size', 's3_key'];

    protected $casts = ['multiline' => 'boolean'];

    public function runs()
    {
        return $this->hasMany(SparkRun::class);
    }

    public function s3Uri(): string
    {
        return 's3://' . config('sparklab.bucket') . '/' . $this->s3_key;
    }
}