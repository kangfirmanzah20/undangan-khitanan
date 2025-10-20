<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guestbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'attendance',
        'message',
        'invitation_code',
        'is_approved'
    ];

    protected $casts = [
        'is_approved' => 'boolean'
    ];

    // Scope untuk yang approved
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    // Scope untuk diurutkan terbaru
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Accessor untuk status kehadiran
    public function getAttendanceStatusAttribute()
    {
        return $this->attendance === 'hadir' ? 'Hadir' : 'Tidak Hadir';
    }

    // Accessor untuk badge color
    public function getAttendanceColorAttribute()
    {
        return $this->attendance === 'hadir' ? 'green' : 'red';
    }
}