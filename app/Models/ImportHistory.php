<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportHistory extends Model
{
    protected $fillable = [
        'file_name',
        'status',
        'total_rows',
        'processed_rows',
        'progress_percent',
        'rows_analyzed',
        'alerts_generated',
        'error_message',
    ];

    protected $casts = [
        'progress_percent' => 'integer',
        'processed_rows'   => 'integer',
        'total_rows'       => 'integer',
        'rows_analyzed'    => 'integer',
        'alerts_generated' => 'integer',
    ];
}