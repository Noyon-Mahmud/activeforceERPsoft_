<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'title',
        'category',
        'category_id',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
        'upload_date',
        'status',
    ];

    protected $casts = [
        'upload_date' => 'datetime',
        'status' => 'integer',
        'file_size' => 'integer',
    ];

    /**
     * Get the user who uploaded the document
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the employee that owns the document
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the category of the document
     */
    public function categoryModel()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    /**
     * Get category name (from relationship or fallback to category column)
     */
    public function getCategoryNameAttribute()
    {
        return $this->categoryModel ? $this->categoryModel->name : $this->category;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get file icon based on file type
     */
    public function getFileIconAttribute()
    {
        $type = strtolower($this->file_type ?? '');
        
        if (in_array($type, ['pdf'])) {
            return 'fa-file-pdf';
        } elseif (in_array($type, ['doc', 'docx'])) {
            return 'fa-file-word';
        } elseif (in_array($type, ['xls', 'xlsx'])) {
            return 'fa-file-excel';
        } elseif (in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
            return 'fa-file-image';
        } else {
            return 'fa-file';
        }
    }

    /**
     * Get file URL
     */
    public function getFileUrlAttribute()
    {
        return $this->file_path
            ? Storage::disk('public')->url($this->file_path)
            : null;
    }

    /**
     * Check if file exists
     */
    public function fileExists()
    {
        return $this->file_path
            ? Storage::disk('public')->exists($this->file_path)
            : false;
    }

    /**
     * Scope for active documents
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope for filtering by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}

