<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

use App\Models\Officers;
use App\Models\Awards;
use App\Models\Certificates;
use App\Models\Research;
use App\Models\Gallery;
use App\Models\Leadership;
use App\Models\Media;
use App\Models\Logs;
use Exception;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\This;

// use Illuminate\Container\Attributes\DB;

class FeaturedComponent extends Component
{
    use WithFileUploads;

    public $name;
    public $position;
    public $description;
    public $leadership_picture;
    public $year;
    public $award;
    public $event;
    public $venue;
    public $award_picture = [];
    public $certificate_title;
    public $certificate_picture;
    public $research_title;
    public $presenter;
    public $date;
    public $research_description;
    public $research_pictures = [];
    public $gallery_pictures = [];

    // for ui
    public $leaderships = [];
    public $awards = [];
    public $certificates = [];
    public $researches = [];
    public $galleries = [];

    
    // for edit 
    public $editingLeadershipId;
    public $deletingLeadershipId;

    public $editingAwardId = null;
    public $deletingAwardId = null;

    public $editingCertificateId = null;
    public $deletingCertificateId = null;

    public $editingResearchId = null;
    public $deletingResearchId = null;

    public $editingGalleryId = null;
    public $deletingGalleryId = null;

    public $deletingMediaId = null;


    #[Validate([
        'name' => 'required|string|max:200',
        'position' => 'required|string|max:100',
        'description' => 'required|string|max:1000',
        'leadership_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:10240',
        'year' => 'required|string|max:10',
        'award' => 'required|string|max:100',
        'event' => 'required|string|max:100',
        'venue' => 'required|string|max:100',
        'award_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:10240',
        'certificate_title' => 'required|string|max:100',
        'certificate_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:10240',
        'research_title' => 'required|string|max:100',
        'presenter' => 'required|string|max:200',
        'date' => 'required|date',
        'research_description' => 'required|string|1000',
        'research_pictures' => 'nullable|file|mimes:jpeg,png,jpg|max:10240',
        'gallery_pictures' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,bmp,tiff,mp4,avi,mov,wmv,flv,webm,mkv',
    ])]

    public function mount() 
    {
        $this->loadLeadership();
        $this->loadAwards();
        $this->loadCertificates();
        $this->loadResearches();
        $this->loadGalleries();

        logger()->debug('certificates loaded', ['certificates' => $this->certificates]);
        logger()->debug('researches loaded', ['researches' => $this->researches]);
    }

    public function saveLeadership() {
        try {
            DB::beginTransaction();

            $leadership = Leadership::create([
                'name' => $this->name,
                'position' => $this->position,
                'description' => $this->description,
            ]);

            if (is_object($this->leadership_picture) && method_exists($this->leadership_picture, 'store')) {
                    $path = $this->leadership_picture->store('uploads', 'public');
                    $url = Storage::url($path);
    
                    Media::create([
                        'leadership_id' => $leadership['leadership_id'],
                        'file_data' => $path,
                        'type' => $this->getMediaType($this->leadership_picture->extension()),
                    ]);
            }
            DB::commit();

            Logs::create([
                'action' => 'Added Leadership',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'leadership_id' => $leadership['leadership_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadLeadership();
        } catch (Exception $e) {
            logger()->error("Failed to save leadership data: " . $e->getMessage());
        }
    }

    public function editLeadership($id)
    {
        $leader = Leadership::with('media')->findOrFail($id);

        $this->editingLeadershipId = $id;
        $this->name = $leader->name;
        $this->position = $leader->position;
        $this->description = $leader->description;
    }

    public function updateLeadership()
    {
        $leadership = Leadership::findOrFail($this->editingLeadershipId);

        $leadership->update([
            'name' => $this->name,
            'position' => $this->position,
            'description' => $this->description,
        ]);

        if (is_object($this->leadership_picture)) {
            $path = $this->leadership_picture->store('uploads', 'public');
            $media = Media::where('leadership_id', $leadership->leadership_id)->first();

            if ($media) {
                $media->update(['file_data' => $path]);
            } else {
                Media::create([
                    'leadership_id' => $leadership->leadership_id,
                    'file_data' => $path,
                    'type' => $this->getMediaType($this->leadership_picture->extension()),
                ]);
            }
        }

        Logs::create([
            'action' => 'Edited leadership',
            'navigation' => 'featured',
            'user_id' => Auth::id(),
            'leadership_id' => $this->editingLeadershipId ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->reset(['name', 'position', 'description', 'leadership_picture', 'editingLeadershipId']);
        $this->modal('edit-leadership')->close();
        $this->loadLeadership();
    }

    public function confirmDelete($id)
    {
        $this->deletingLeadershipId = $id;
    }

    public function deleteLeadership()
    {
        try {
            Leadership::findOrFail($this->deletingLeadershipId)->delete();
            Media::where('leadership_id', $this->deletingLeadershipId)->delete();
            
            $this->deletingLeadershipId = null;
            $this->loadLeadership();

            
            Logs::create([
                'action' => 'Edited leadership',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'leadership_id' => $this->deletingLeadershipId ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        
            $this->modal('delete-leadership')->close();
        } catch (Exception $e) {
            logger()->debug('Delete Leadership Failed: ' . $e->getMessage());
        }   
    }






    public function loadLeadership()
    {
        try {
            $this->leaderships = Leadership::with('media')->orderByDesc('leadership_id')->get()->map(function ($item) {
                return [
                    'leadership_id' => $item->leadership_id,
                    'name' => $item->name,
                    'position' => $item->position,
                    'description' => $item->description,
                    'file_data' => $item->media->file_data ?? null,
                    'image_url' => $item->media ? Storage::url($item->media->file_data) : null,
                ];
            })->toArray();
        } catch (Exception $e) {
            logger()->error("Failed to load leadership data: " . $e->getMessage());
        }
    }


        
    private function getMediaType($extension)
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'tiff'];
        $videoExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv'];

        if (in_array($extension, $imageExtensions)) {
            return 'image';
        }

        if (in_array($extension, $videoExtensions)) {
            return 'video';
        }

        return 'unknown'; 
    }

    public function loadAwards()
    {
        try {
            $this->awards = Awards::orderByDesc('award_id')->get()->toArray();
        } catch (Exception $e) {
            logger()->error("Failed to load awards: " . $e->getMessage());
        }
    }

    public function saveAward()
    {
        try {
            DB::beginTransaction();

            $awards = Awards::create([
                'year' => $this->year,
                'award' => $this->award,
                'event' => $this->event,
                'venue' => $this->venue,
            ]);

            DB::commit();
            $this->loadAwards();
            $this->reset(['year', 'award', 'event', 'venue']);

            Logs::create([
                'action' => 'Added awards',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'award_id' => $awards->award_id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to save award: " . $e->getMessage());
        }
    }


    public function editAward($id)
    {
        try {
            $award = Awards::findOrFail($id);
            $this->editingAwardId = $id;
            $this->year = $award->year;
            $this->award = $award->award;
            $this->event = $award->event;
            $this->venue = $award->venue;
            
        } catch (Exception $e) {
            logger()->error("Edit Award Failed: " . $e->getMessage());
        }
    }

    public function updateAward()
    {
        try {
            DB::beginTransaction();

            $award = Awards::findOrFail($this->editingAwardId);
            $award->update([
                'year' => $this->year,
                'award' => $this->award,
                'event' => $this->event,
                'venue' => $this->venue,
            ]);

            DB::commit();
            $this->loadAwards();
            $this->reset(['year', 'award', 'event', 'venue', 'editingAwardId']);

            Logs::create([
                'action' => 'Edited awards',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'award_id' => $awards->award_id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->modal('edit-award')->close();
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to update award: " . $e->getMessage());
        }
    }


    public function confirmDeleteAward($id)
    {
        $this->deletingAwardId = $id;
    }

    public function deleteAward()
    {
        try {
            DB::beginTransaction();

            $award = Awards::findOrFail($this->deletingAwardId);
            $award->delete();

            DB::commit();
            $this->loadAwards();
            $this->deletingAwardId = null;
            $this->modal('delete-award')->close();

            Logs::create([
                'action' => 'Deleted awards',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'award_id' => $awards->award_id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Delete Award Failed: " . $e->getMessage());
        }
    }

    // Certificate functions
    public function loadCertificates()
    {
        try {
            $this->certificates = Certificates::with('media')->orderByDesc('certificate_id')->get()->map(function ($item) {
                return [
                    'certificate_id' => $item->certificate_id,
                    'title' => $item->title,
                    'file_data' => $item->media->file_data ?? null,
                    'image_url' => $item->media ? Storage::url($item->media->file_data) : null,
                ];
            })->toArray();
        } catch (Exception $e) {
            logger()->error("Failed to load certificates: " . $e->getMessage());
        }
    }

    public function saveCertificate()
    {
        try {
            DB::beginTransaction();

            $certificate = Certificates::create([
                'title' => $this->certificate_title,
            ]);

            if (is_object($this->certificate_picture) && method_exists($this->certificate_picture, 'store')) {
                $path = $this->certificate_picture->store('uploads', 'public');
                
                Media::create([
                    'certificate_id' => $certificate->certificate_id,
                    'file_data' => $path,
                    'type' => $this->getMediaType($this->certificate_picture->extension()),
                ]);
            }

            DB::commit();

            Logs::create([
                'action' => 'Added certificate',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'certificate_id' => $certificate->certificate_id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadCertificates();
            $this->reset(['certificate_title', 'certificate_picture']);
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to save certificate: " . $e->getMessage());
        }
    }

    public function editCertificate($id)
    {
        try {
            $certificate = Certificates::with('media')->findOrFail($id);
            
            $this->editingCertificateId = $id;
            $this->certificate_title = $certificate->certificate_title;


        } catch (Exception $e) {
            logger()->error("Edit Certificate Failed: " . $e->getMessage());
        }
    }

    public function updateCertificate()
    {
        try {
            DB::beginTransaction();

            $certificate = Certificates::findOrFail($this->editingCertificateId);
            $certificate->update([
                'certificate_title' => $this->certificate_title,
            ]);

            if (is_object($this->certificate_picture)) {
                $path = $this->certificate_picture->store('uploads', 'public');
                $media = Media::where('certificate_id', $certificate->certificate_id)->first();

                if ($media) {
                    $media->update(['file_data' => $path]);
                } else {
                    Media::create([
                        'certificate_id' => $certificate->certificate_id,
                        'file_data' => $path,
                        'type' => $this->getMediaType($this->certificate_picture->extension()),
                    ]);
                }
            }

            DB::commit();
            
            Logs::create([
                'action' => 'Updated certificate',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'certificate_id' => $certificate->certificate_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadCertificates();
            $this->reset(['certificate_title', 'certificate_picture', 'editingCertificateId']);
            $this->modal('edit-certificate')->close();
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to update certificate: " . $e->getMessage());
        }
    }

    public function confirmDeleteCertificate($id)
    {
        $this->deletingCertificateId = $id;
    }

    public function deleteCertificate()
    {
        try {
            DB::beginTransaction();

            $certificate = Certificates::findOrFail($this->deletingCertificateId);
            $certificate->delete();
            
            Media::where('certificate_id', $this->deletingCertificateId)->delete();

            DB::commit();
            
            Logs::create([
                'action' => 'Deleted certificate',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'certificate_id' => $this->deletingCertificateId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadCertificates();
            $this->deletingCertificateId = null;
            $this->modal('delete-certificate')->close();
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Delete Certificate Failed: " . $e->getMessage());
        }
    }

    public function loadResearches()
    {
        try {
            $this->researches = Research::with('media')
                ->orderByDesc('research_id')
                ->get()
                ->map(function ($research) {
                    return [
                        'research_id' => $research->research_id,
                        'title' => $research->title,
                        'presenter' => $research->presenter,
                        'date' => $research->date,
                        'description' => $research->description,
                        'media_files' => $research->media->map(function ($media) {
                            return [
                                'media_id' => $media->media_id,
                                'file_data' => $media->file_data,
                                'type' => $media->type,
                                'image_url' => Storage::url($media->file_data)
                            ];
                        })->toArray()
                    ];
                })->toArray();
        } catch (Exception $e) {
            logger()->error("Failed to load researches: " . $e->getMessage());
            $this->researches = [];
        }
    }

    public function confirmDeleteResearchMedia($mediaId, $researchId)
    {
        $this->deletingMediaId = $mediaId;
        $this->deletingResearchId = $researchId;
        $this->modal('delete-research-media-confirm')->show();
    }

    public function deleteResearchMedia()
    {
        try {
            DB::beginTransaction();
            
            $media = Media::find($this->deletingMediaId);
            
            if (!$media || $media->research_id != $this->deletingResearchId) {
                throw new \Exception("Media not found or doesn't belong to this research");
            }
            
            // Delete the physical file
            Storage::disk('public')->delete($media->file_data);
            
            // Delete the database record
            $media->delete();

            DB::commit();
            
            $this->loadResearches();
            $this->deletingMediaId = null;
            $this->deletingResearchId = null;
            $this->modal('delete-research-media-confirm')->close();
            $this->dispatch('success', message: 'Media deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error("Delete Research Media Failed: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to delete media: ' . $e->getMessage());
        }
    }

    public function saveResearch()
    {
        try {
            DB::beginTransaction();

            $research = Research::create([
                'title' => $this->research_title,
                'presenter' => $this->presenter,
                'date' => $this->date,
                'description' => $this->research_description,
            ]);

            if (!empty($this->research_pictures)) {
                foreach ($this->research_pictures as $picture) {
                    if (is_object($picture) && method_exists($picture, 'store')) {
                        $path = $picture->store('uploads', 'public');
                        
                        Media::create([
                            'research_id' => $research->research_id,
                            'file_data' => $path,
                            'type' => $this->getMediaType($picture->extension()),
                        ]);
                    }
                }
            }

            DB::commit();

            Logs::create([
                'action' => 'Added research',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'research_id' => $research->research_id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadResearches();
            $this->reset(['research_title', 'presenter', 'date', 'research_description', 'research_pictures']);
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to save research: " . $e->getMessage());
        }
    }

    public function editResearch($id)
    {
        try {
            $research = Research::with('media')->findOrFail($id);
            
            $this->editingResearchId = $id;
            $this->research_title = $research->title;
            $this->presenter = $research->presenter;
            $this->date = $research->date;
            $this->research_description = $research->description;
        } catch (Exception $e) {
            logger()->error("Edit Research Failed: " . $e->getMessage());
        }
    }

    public function updateResearch()
    {
        try {
            DB::beginTransaction();

            $research = Research::findOrFail($this->editingResearchId);
            $research->update([
                'title' => $this->research_title,
                'presenter' => $this->presenter,
                'date' => $this->date,
                'description' => $this->research_description,
            ]);

            if (!empty($this->research_pictures)) {
                // Delete existing media first
                Media::where('research_id', $research->research_id)->delete();
                
                // Add new media
                foreach ($this->research_pictures as $picture) {
                    if (is_object($picture) && method_exists($picture, 'store')) {
                        $path = $picture->store('uploads', 'public');
                        
                        Media::create([
                            'research_id' => $research->research_id,
                            'file_data' => $path,
                            'type' => $this->getMediaType($picture->extension()),
                        ]);
                    }
                }
            }

            DB::commit();
            
            Logs::create([
                'action' => 'Updated research',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'research_id' => $research->research_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadResearches();
            $this->reset(['research_title', 'presenter', 'date', 'research_description', 'research_pictures', 'editingResearchId']);
            $this->modal('edit-research')->close();
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to update research: " . $e->getMessage());
        }
    }

    public function confirmDeleteResearch($id)
    {
        $this->deletingResearchId = $id;
    }

    public function deleteResearch()
    {
        try {
            DB::beginTransaction();

            // First create the log entry BEFORE deleting
            Logs::create([
                'action' => 'Deleted research',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'research_id' => $this->deletingResearchId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Then delete the media files
            Media::where('research_id', $this->deletingResearchId)->delete();

            // Finally delete the research record
            Research::findOrFail($this->deletingResearchId)->delete();

            DB::commit();
            
            $this->loadResearches();
            $this->deletingResearchId = null;
            $this->modal('delete-research')->close();
            
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Delete Research Failed: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to delete research: ' . $e->getMessage());
        }
    }


    public function loadGalleries()
    {
        try {
            $this->galleries = Gallery::with(['media' => function($query) {
                $query->orderBy('media_id');
            }])
            ->orderByDesc('gallery_id')
            ->get()
            ->map(function ($gallery) {
                $mediaFiles = $gallery->media->map(function ($media) {
                    return [
                        'media_id' => $media->media_id,
                        'file_data' => $media->file_data,
                        'image_url' => Storage::url($media->file_data), // Use Storage::url
                        'type' => $media->type
                    ];
                });

                return [
                    'gallery_id' => $gallery->gallery_id,
                    'media_files' => $mediaFiles->toArray(),
                    // For backward compatibility
                    'file_data' => $gallery->media->first()->file_data ?? null,
                    'image_url' => $gallery->media->first() ? Storage::url($gallery->media->first()->file_data) : null,
                ];
            })->toArray();

            logger()->debug('Galleries loaded', ['galleries' => $this->galleries]);
        } catch (Exception $e) {
            logger()->error("Failed to load galleries: " . $e->getMessage());
            $this->galleries = [];
        }
    }

    public function saveGallery()
    {
        try {
            DB::beginTransaction();

            $gallery = Gallery::create([]);

            if (!empty($this->gallery_pictures)) {
                foreach ($this->gallery_pictures as $file) {
                    if (is_object($file) && method_exists($file, 'store')) {
                        $path = $file->store('uploads', 'public');
                        $extension = strtolower($file->extension());
                        
                        Media::create([
                            'gallery_id' => $gallery->gallery_id,
                            'file_data' => $path,
                            'type' => $this->getMediaType($extension),
                        ]);
                    }
                }
            }

            DB::commit();

            Logs::create([
                'action' => 'Added gallery media',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'gallery_id' => $gallery->gallery_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadGalleries();
            $this->reset(['gallery_pictures']);
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to save gallery: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to save gallery: ' . $e->getMessage());
        }
    }


    public function editGallery($id)
    {
        try {
            $gallery = Gallery::with('media')->findOrFail($id);
            $this->editingGalleryId = $id;
            
            // You might want to preload the existing pictures
            // This depends on your UI implementation
        } catch (Exception $e) {
            logger()->error("Edit Gallery Failed: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to edit gallery: ' . $e->getMessage());
        }
    }

    public function updateGallery()
    {
        try {
            DB::beginTransaction();

            $gallery = Gallery::findOrFail($this->editingGalleryId);

            if (!empty($this->gallery_pictures)) {
                // Add new pictures without deleting old ones
                foreach ($this->gallery_pictures as $picture) {
                    if (is_object($picture) && method_exists($picture, 'store')) {
                        $path = $picture->store('uploads', 'public');
                        
                        Media::create([
                            'gallery_id' => $gallery->gallery_id,
                            'file_data' => $path,
                            'type' => $this->getMediaType($picture->extension()),
                        ]);
                    }
                }
            }

            DB::commit();
            
            Logs::create([
                'action' => 'Updated gallery',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'gallery_id' => $gallery->gallery_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->loadGalleries();
            $this->reset(['gallery_pictures', 'editingGalleryId']);
            $this->modal('edit-gallery')->close();
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Failed to update gallery: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to update gallery: ' . $e->getMessage());
        }
    }

    public function confirmDeleteMedia($mediaId)
    {
        $this->deletingMediaId = $mediaId;
        $this->modal('delete-media-confirm')->show();
    }

    public function deleteMedia()
    {
        try {
            DB::beginTransaction();
            
            
            \Log::info("Attempting to delete media ID: " . $this->deletingMediaId);

            // Try with explicit primary key specification
            $media = Media::where('media_id', $this->deletingMediaId)->firstOrFail();
            
            // OR if you want to include soft-deleted records:
            // $media = Media::withTrashed()->where('media_id', $this->deletingMediaId)->firstOrFail();
            
            $media->delete();

            Logs::create([
                'action' => 'Deleted gallery image',
                'navigation' => 'featured',
                'user_id' => Auth::id(),
                'media_id' => $this->deletingMediaId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            
            $this->loadGalleries();
            $this->deletingMediaId = null;
            $this->modal('delete-media-confirm')->close();
            $this->dispatch('success', message: 'Image deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            logger()->error("Delete Media Failed: " . $e->getMessage());
            $this->dispatch('error', message: 'Failed to delete image: ' . $e->getMessage());
        }
    }

    public function close_modal($modal)
    {
        $this->modal($modal)->close();
    }

    public function render()
    {
        return view('livewire.featured-component');
    }
}
