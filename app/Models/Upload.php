<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'type',
        'original_name',
        'filename',
        'path',
        'mime_type',
        'size',
        'order'
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function getUrl()
    {
        return asset('storage/' . $this->path);
    }

    public function getFormattedSize()
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
