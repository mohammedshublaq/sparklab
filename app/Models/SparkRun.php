<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SparkRun extends Model
{
    use HasUuids;

    protected $fillable = [
        'dataset_id', 'operation', 'status', 'cluster_id',
        'step_id', 'result_key', 'result', 'error',
    ];

    protected $casts = ['result' => 'array'];

    public function dataset()
    {
        return $this->belongsTo(Dataset::class);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['Completed', 'Failed'], true);
    }
}