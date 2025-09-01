<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'subject', 
        'message',
        'file_name',
        'file_path'
    ];
    
    /**
     * Get the full file URL if file exists
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/uploads/' . $this->file_path);
        }
        return null;
    }
    
    /**
     * Check if post has an attached file
     */
    public function hasFile()
    {
        return !empty($this->file_name) && !empty($this->file_path);
    }
}
