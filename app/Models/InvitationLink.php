<?php
// app/Models/InvitationLink.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class InvitationLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'unique_code',
        'guest_name',
        'child_name',
        'parent_names',
        'event_date',
        'event_time',
        'event_location',    // ✅ Pastikan ada
        'event_address',     // ✅ Pastikan ada  
        'maps_link',         // ✅ Pastikan ada
        'event_schedule',    // ✅ Pastikan ada
        'is_used',
        'main_photo_path', 
        'main_photo_caption' 
    ];

    protected $attributes = [
        'child_name' => 'Restya',
        'parent_names' => 'Bapak dan Ibu',
        'event_date' => 'Sabtu, 11 Maret 2026',
        'event_time' => '11:00 - 15:00 WIB',
        'event_location' => 'Pos Ronda Perum haidar',
        'event_address' => 'Jl. Garuda Kel. Sindangpalay Kota Sukabumi',
        'maps_link' => 'https://maps.app.goo.gl/DVVYmpAPdHERaX9J9',
        'event_schedule' => "11:00 - 11:30 : Sambutan dan Doa\n11:30 - 13:00 : Prosesi Khitanan\n13:00 - 15:00 : Ramah Tamah dan Makan Siang",
        'is_used' => false
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->unique_code)) {
                $model->unique_code = Str::random(10);
            }
        });
    }

    public function getInvitationUrlAttribute()
    {
        return url("/invitation/{$this->unique_code}");
    }

    public function getEditUrlAttribute()
    {
        return url("/admin/edit/{$this->unique_code}");
    }

    // ✅ Accessor untuk URL foto utama lengkap
    public function getMainPhotoUrlAttribute()
    {
        if (!$this->main_photo_path) {
            return asset('images/default-child-photo.jpg'); // Fallback image
        }
        
        if (filter_var($this->main_photo_path, FILTER_VALIDATE_URL)) {
            return $this->main_photo_path; // Untuk URL external
        }
        
        return asset('storage/' . $this->main_photo_path);
    }

    // ✅ Cek apakah ada foto utama
    public function getHasMainPhotoAttribute()
    {
        return !empty($this->main_photo_path);
    }

}