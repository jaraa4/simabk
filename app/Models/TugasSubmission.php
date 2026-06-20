<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasSubmission extends Model
{
    protected $fillable = [
        'tugas_id', 'warga_belajar_id',
        'file_path', 'file_name', 'file_type',
        'catatan', 'nilai', 'feedback', 'status',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function wargaBelajar()
    {
        return $this->belongsTo(WargaBelajar::class, 'warga_belajar_id');
    }

    public function isImage()
    {
        return in_array(strtolower($this->file_type), ['jpg','jpeg','png','gif','webp']);
    }

    public function isPdf()
    {
        return strtolower($this->file_type) === 'pdf';
    }

    public function isZip()
    {
        return in_array(strtolower($this->file_type), ['zip','rar','7z']);
    }

    public function iconClass()
    {
        if ($this->isPdf())   return 'fa-file-pdf text-red-500';
        if ($this->isZip())   return 'fa-file-zipper text-yellow-500';
        if ($this->isImage()) return 'fa-file-image text-blue-500';
        return 'fa-file text-gray-500';
    }
}
