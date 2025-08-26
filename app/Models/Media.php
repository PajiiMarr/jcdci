<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Media extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'media_id';
    public $timestamps = false; // Disable automatic timestamps
    
    protected $fillable = [
        'file_data',    
        'type',         
        'post_id',      
        'uploaded_at',
        'performance_id',
        'event_id',     
        'officer_id',
        'slide_id', 
        'certificate_id',
        'gallery_id',
        'leadership_id',
        'research_id',
        'file_path',
        'file_url',
        'thumbnail_url'
    ];

    protected $casts = [
        'uploaded_at' => 'datetime' // Cast uploaded_at to datetime
    ];

// Automatically append the file_url attributel
    protected $appends = ['file_url'];

    /**
     * Define relationship with the Posts model.
     */

    public function performance(): BelongsTo
    {
        return $this->belongsTo(Performances::class, 'performance_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Posts::class, 'post_id');
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificates::class, 'certificate_id');
    }

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }
    
    public function leadership(): BelongsTo
    {
        return $this->belongsTo(Gallery::class, 'leadership_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Events::class, 'event_id');
    }
    
    public function officer(): BelongsTo
    {
        return $this->belongsTo(Officers::class, 'officer_id');
    }

    public function slides(): BelongsTo
    {
        return $this->belongsTo(Slides::class, 'slide_id');
    }

    // In Media model
    public function research(): BelongsTo
    {
        return $this->belongsTo(Research::class, 'research_id');
    }

    public function general(): BelongsTo
    {
        return $this->belongsTo(General::class, 'general_id');
    }

    /**
     * Scope to filter only images.
     */
    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    /**
     * Scope to filter only videos.
     */
    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }


    public function getFileUrlAttribute()
    {
        return Storage::disk('public')->url($this->file_data);
    }


    /**
     * Check if the file is an image.
     */
    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    /**
     * Check if the file is a video.
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }
}
