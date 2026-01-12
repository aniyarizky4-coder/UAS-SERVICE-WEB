<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'siswa_id',
        'activity',
        'details',
        'timestamp',
        'ip_address',
        'user_agent',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
