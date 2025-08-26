<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Events;
use App\Models\General;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Log;

class PerformanceController extends Controller
{
    public function index()
    {
        track_page_view('performances-public');
        Log::info('Loading performances page');

        // Get all published events with performance_type and all their media
        $allEvents = Events::where('spp_status', 'publish')
            ->whereNotNull('performance_type')
            ->with(['media' => function($query) {
                $query->orderByRaw("CASE WHEN type LIKE 'video%' THEN 0 ELSE 1 END");
            }])
            ->orderBy('type', 'desc')
            ->get();

        // Categorize events by performance type
        $eventRelated = $this->filterAndFormatEvents($allEvents, 'event_related');
        $engagement = $this->filterAndFormatEvents($allEvents, 'engagement');
        $outreach = $this->filterAndFormatEvents($allEvents, 'outreach');

        $general_contents = General::latest()->first();

        Log::debug('Final performances data:', [
            'event_related_count' => count($eventRelated),
            'engagement_count' => count($engagement),
            'outreach_count' => count($outreach)
        ]);

        $social_media_list = SocialMedia::get();

        return view('performances', [
            'event_related' => $eventRelated,
            'engagement' => $engagement,
            'outreach' => $outreach,
            'general_contents' => $general_contents,
            'social_medias_list'=> $social_media_list,
        ]);
    }

    /**
     * Filter and format events by performance type
     */
    private function filterAndFormatEvents($events, $performanceType)
    {
        return $events->filter(function ($event) use ($performanceType) {
                return $event->performance_type === $performanceType;
            })
            ->map(function ($event) {
                return $this->formatMediaItem($event, 'event', true); // true = multiple media
            })
            ->values(); // Reset keys
    }

    private function formatMediaItem($item, $type, $multiple = false)
    {
        // Get all media for the event (since you want to display ALL pictures)
        $allMedia = \App\Models\Media::where('event_id', $item->event_id)->get();
        
        // If no media found, return empty array
        if ($allMedia->isEmpty()) {
            return [
                'id' => $item->{$type . '_id'} ?? $item->id,
                'type' => $type,
                'data' => $item->toArray(),
                'media' => []
            ];
        }

        $formattedMedia = $allMedia->map(function ($mediaItem) {
            // Add null check here
            if (!$mediaItem || !$mediaItem->file_data) {
                return null;
            }

            $fileExtension = strtolower(pathinfo($mediaItem->file_data, PATHINFO_EXTENSION));
            $mimeType = $this->getMimeTypeFromExtension($fileExtension);
            $url = asset('storage/uploads/gallery/' . basename($mediaItem->file_data));

            Log::debug('Processing media:', [
                'media_id' => $mediaItem->media_id,
                'file_data' => $mediaItem->file_data,
                'url' => $url
            ]);

            return [
                'id' => $mediaItem->media_id,
                'file_data' => $mediaItem->file_data,
                'type' => $mimeType,
                'original_type' => $mediaItem->type,
                'url' => $url,
                'is_image' => $mediaItem->isImage(),
                'is_video' => $mediaItem->isVideo(),
                'extension' => $fileExtension
            ];
        })->filter(); // Remove null values

        return [
            'id' => $item->{$type . '_id'} ?? $item->id,
            'type' => $type,
            'data' => $item->toArray(),
            'media' => $multiple ? $formattedMedia : $formattedMedia->first()
        ];
    }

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