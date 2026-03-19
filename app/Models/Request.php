<?php

namespace App\Models;

use App\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'clientName',
        'phone',
        'address',
        'problemText',
        'status',
        'assignedTo',
    ];

    public function assignedMaster()
    {
        return $this->belongsTo(User::class, 'assignedTo')
            ->where('role', UserRole::Master->value);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
