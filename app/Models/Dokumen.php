<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
    ];

    // Format ukuran file (Byte -> KB / MB)
    public function getFormattedSizeAttribute(): string
    {
        if (!$this->file_size) return '0 B';
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Ikon dinamis berdasarkan ekstensi file
    public function getFileIconAttribute(): string
    {
        $ext = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return match ($ext) {
            'pdf' => 'picture_as_pdf',
            'doc', 'docx' => 'description',
            'xls', 'xlsx', 'csv' => 'table_chart',
            'ppt', 'pptx' => 'slideshow',
            'zip', 'rar', '7z' => 'folder_zip',
            'jpg', 'jpeg', 'png', 'svg' => 'image',
            'txt' => 'article',
            default => 'insert_drive_file',
        };
    }
}