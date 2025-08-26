<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\General;
use App\Models\Events;
use App\Models\Performances;
use App\Models\Media;
use App\Models\Posts;
use App\Models\Slides;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Log;

class LandingPage extends Controller
{
    public function __invoke()
    {
        // Call the page view tracker
        track_page_view('home-public');
        
        $performances = Performances::with('media')
            ->where('spp_status', 'publish')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $general_contents = General::latest()->first();
        
        // Get events with ALL their media for each performance type
        $engagementEvent = Events::with(['media' => function($query) {
                $query->orderByRaw("CASE WHEN type LIKE 'video%' THEN 0 ELSE 1 END");
            }])
            ->where('spp_status', 'publish')
            ->where('performance_type', 'engagement')
            ->orderBy('event_id', 'desc')
            ->first();
            
        $outreachEvent = Events::with(['media' => function($query) {
                $query->orderByRaw("CASE WHEN type LIKE 'video%' THEN 0 ELSE 1 END");
            }])
            ->where('spp_status', 'publish')
            ->where('performance_type', 'outreach')
            ->orderBy('event_id', 'desc')
            ->first();
            
        $eventRelated = Events::with(['media' => function($query) {
                $query->orderByRaw("CASE WHEN type LIKE 'video%' THEN 0 ELSE 1 END");
            }])
            ->where('spp_status', 'publish')
            ->where('performance_type', 'event_related')
            ->orderBy('event_id', 'desc')
            ->first();
        
        // Format events with all their media
        $events = collect();
        
        if ($engagementEvent) {
            $events->push([
                'event' => $engagementEvent,
                'type' => 'engagement',
                'type_label' => 'Community Engagement',
                'all_media' => $this->getAllEventMedia($engagementEvent->event_id)
            ]);
        }
        
        if ($outreachEvent) {
            $events->push([
                'event' => $outreachEvent,
                'type' => 'outreach', 
                'type_label' => 'Cultural Outreach',
                'all_media' => $this->getAllEventMedia($outreachEvent->event_id)
            ]);
        }
        
        if ($eventRelated) {
            $events->push([
                'event' => $eventRelated,
                'type' => 'event_related',
                'type_label' => 'Event Related',
                'all_media' => $this->getAllEventMedia($eventRelated->event_id)
            ]);
        }
        
        $posts = Posts::with('media')
            ->where('spp_status', 'publish')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $cover_medias = Slides::join('media', 'slides.slide_id', '=', 'media.slide_id')
            ->select('slides.title', 'slides.subtitle', 'media.file_data')
            ->get();
            
        $social_media_list = SocialMedia::get();
        
        Log::debug('Cover Medias: ' . $cover_medias);
        Log::debug('events: ' . $events);
        
        return view('landing', [
            'performances' => $performances,
            'posts' => $posts,
            'events' => $events,
            'general_contents' => $general_contents,
            'cover_medias' => $cover_medias,
            'social_medias_list'=> $social_media_list,
        ]);
    }
    
    /**
     * Get all media for a specific event
     */
    private function getAllEventMedia($eventId)
    {
        return Media::where('event_id', $eventId)
            ->orderByRaw("CASE WHEN type LIKE 'video%' THEN 0 ELSE 1 END")
            ->get()
            ->map(function($media) {
                return [
                    'id' => $media->media_id,
                    'file_data' => $media->file_data,
                    'type' => $media->type,
                    'url' => asset('storage/uploads/gallery/' . basename($media->file_data)),
                    'is_image' => $media->isImage(),
                    'is_video' => $media->isVideo(),
                ];
            });
    }
}