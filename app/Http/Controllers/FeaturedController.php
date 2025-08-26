<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leadership;
use App\Models\Awards;
use App\Models\Certificates;
use App\Models\Research;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\General;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Storage;

class FeaturedController extends Controller
{
    public function index()
    {
        track_page_view('featured-public');

        $social_media_list = SocialMedia::get();

        // Load all data with their media relationships
        $leaderships = Leadership::with('media')->get()->map(function($leader) {
            return $this->formatMediaItem($leader, 'leadership');
        });
        
        $awards = Awards::all()->map(function($award) {
            return $this->formatItem($award, 'award');
        });
        
        $certificates = Certificates::with('media')->get()->map(function($cert) {
            return $this->formatMediaItem($cert, 'certificate');
        });
        
        $researches = Research::with('media')->get()->map(function($research) {
            return $this->formatMediaItem($research, 'research', true); // true for multiple media
        });
        
        $galleries = Gallery::with('media')->get()->map(function($gallery) {
            return $this->formatMediaItem($gallery, 'gallery', true); // true for multiple media
        });

        $general_contents = General::latest()->first();

        return view('featured-public', [
            'leaderships' => $leaderships,
            'awards' => $awards,
            'certificates' => $certificates,
            'researches' => $researches,
            'galleries' => $galleries,
            'general_contents' => $general_contents,
            'social_medias_list'=> $social_media_list,
        ]);
    }

    private function formatItem($item, $type)
    {
        return [
            'id' => $item->{$type.'_id'},
            'type' => $type,
            'data' => $item->toArray(),
            'media' => null
        ];
    }

    private function formatMediaItem($item, $type, $multiple = false)
    {
        $media = $multiple ? $item->media : ($item->media ? [$item->media] : []);
        
        $formattedMedia = collect($media)->map(function($mediaItem) {
            $fileExtension = strtolower(pathinfo($mediaItem->file_data, PATHINFO_EXTENSION));
            $mimeType = $this->getMimeTypeFromExtension($fileExtension);
            
            return [
                'id' => $mediaItem->media_id,
                'file_data' => $mediaItem->file_data,
                'type' => $mimeType, // Use proper MIME type
                'original_type' => $mediaItem->type, // Keep original for reference
                'url' => asset('storage/uploads/' . basename($mediaItem->file_data)),
                'is_image' => $mediaItem->isImage(),
                'is_video' => $mediaItem->isVideo(),
                'extension' => $fileExtension
            ];
        });

        return [
            'id' => $item->{$type.'_id'},
            'type' => $type,
            'data' => $item->toArray(),
            'media' => $multiple ? $formattedMedia : $formattedMedia->first()
        ];
    }

    /**
     * Get proper MIME type based on file extension
     */
    private function getMimeTypeFromExtension($extension)
    {
        $mimeTypes = [
            // Video formats
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'ogv' => 'video/ogg',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'mkv' => 'video/x-matroska',
            'm4v' => 'video/x-m4v',
            '3gp' => 'video/3gpp',
            
            // Image formats
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'bmp' => 'image/bmp',
            'tiff' => 'image/tiff',
            'ico' => 'image/x-icon',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }
}