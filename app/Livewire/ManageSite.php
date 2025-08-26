<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\General;
use App\Models\Slides;
use App\Models\Media;
use App\Models\Objectives;
// use App\Models\CoreValues;
use App\Models\Logs;

use App\Models\SocialMedia;

class ManageSite extends Component
{
    use WithFileUploads;

    protected $listeners = ['postUploaded' => '$refresh', 'file-uploaded' => 'handleFileUpload'];

    #[Validate([
        'official_name' => 'required|string|max:255',
        'date_of_establishment' => 'required|string|max:255',
        'registering_body' => 'required|string|max:255',
        'registration_number' => 'required|string|max:255',
        'about_us' => 'required|string|max:1000',
        'membership' => 'required|string|max:1000',
        'contact_email' => 'required|email|max:255',
        'contact_number' => 'required|string|max:15',
        'address' => 'required|string|max:255',
        'logo_path' => 'nullable|image|max:1024', // 1MB Max
        'title' => 'nullable|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'file_path' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi,wmv|max:10240',
        'mission' => 'required|string|max:1000',
        'vision' => 'required|string|max:1000',
        'core_value_title' => 'nullable|string|max:255',
        'core_value_description' => 'nullable|string|max:1000',
        'emoji' => 'nullable|string|max:10',
    ])]

    public $official_name = 'Jambangan';
    public $date_of_establishment = '2008-06-13';
    public $registering_body = 'Securities and Exchange Commision';
    public $registration_number = 'CN200827672';

    public $editObjectives = [];
    public $editSocialMedias = [];
    public $coverEditValues = [];
    
    public $general_contents;
    public $social_medias;
    public $social_medias_list = [];


    public $site_title;
    public $about_us = "The Jambangan Cultural Dance Company, Inc. was founded by individuals passionate about preserving Philippine traditional dances. “Jambangan,” meaning “land of flowers,” symbolizes a space where these diverse expressions can thrive.

From its humble beginnings, the group has grown into a respected institution, known for authentic and creative performances. It was founded by the late Prof. Alicia Lourdes M. Soriano, with leadership now shared by Co-Founder Dr. Ma. Blancaflor R. Jimeno.

Jambangan has performed across the Philippines and abroad, training youth in traditional and modern styles.

As the official Dance Ambassador of the Western Mindanao State University United General Alumni Association, all former members of the university's dance troupe are now part of the company—carrying forward its values and mission to protect and promote Philippine dance traditions.";
    public $membership = "All members of the Jambangan Cultural Dance Troupe of Western Mindanao State University will automatically become members of the Jambangan Cultural Dance Company, Inc. No membership fee will be collected. The Jambangan Cultural Dance Company, Inc. may accept new members through an audition process, which takes place every July 1 during the yearly Ganeral Assembly. All applicants will undergo an evaluation, and final approval will be made by the Artistic Director and the Board of Trustees.";
    public $contact_email = "jcdci@gmail.com";
    public $contact_number = "0927 635 1229";
    public $address = 'College of Sports Science and Physical Education, Western Mindanao State University, Normal Road, Baliwasan, Zamboanga City';
    public $logo_path;
    public $vision = "The Jambangan Cultural Dance Company, Inc. is a leading advocate in promoting and preserving Filipino dances by actively training artists, connecting communities, and sharing the beauty of Philippine cultural heritage across generations and global audiences, earning recognition both locally and internationally.";
    public $mission = "The Jambangan Cultural Dance Company, Inc. propagates and promotes Filipino culture through performances, workshops, cultural research, teaching, and international engagements to share and build a strong global connection.";
    // public $objectives;
    public $title;
    public $subtitle;
    public $file_path;
    public $core_value_title;
    public $core_value_description;
    public $emoji;

    public $objectives = [];
    public $description;

    public $cover_medias = [];
    public $showEditModal = false;
    public $editingMedia = null;
    public $editingTitle = '';
    public $editingSubtitle = '';
    public $showDeleteModal = false;

    public $platform;
    public $page_name;
    public $link;



    public function mount()
    {
        $this->generalContents();
        $this->coverMedias();
        $this->getObjectives();
        $this->getSocialMedias();

        if($this->general_contents){
            $this->site_title = $this->general_contents->site_title;
            $this->about_us = $this->general_contents->about_us;
            $this->contact_email = $this->general_contents->contact_email ?? $this->contact_email;
            $this->contact_number = $this->general_contents->contact_number ?? $this->contact_number;
            $this->mission = $this->general_contents->mission ?? $this->mission;
            $this->vision = $this->general_contents->vision ?? $this->vision;
        }

        if($this->social_medias){
            $this->platform = $this->social_medias->platform;
            $this->page_name= $this->social_medias->page_name;
            $this->link = $this->social_medias->link;
        }

        // Initialize coverEditValues for all media items
        foreach ($this->cover_medias as $media) {
            $this->coverEditValues[$media->media_id] = [
                'title' => $media->title,
                'subtitle' => $media->subtitle,
                'file_path' => $media->file_data,
            ];
        }
    }

    public function socialMedia(){
        $this->social_medias = SocialMedia::latest()->first();
    }

    public function saveOurStory()
    {
        try {
            DB::beginTransaction();
            
            $general = General::updateOrCreate(
                ['id' => $this->social_medias->id ?? null],
                [
                    'about_us' => $this->about_us,
                    'membership' => $this->membership,
                ]
            );
            
            DB::commit();

            Logs::create([
                'action' => 'Updated site identity',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->generalContents();
            session()->flash('message', 'Site identity updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save site identity failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update site identity: ' . $e->getMessage());
        }
    }

    public function saveLegalExistence()
    {
        try {
            DB::beginTransaction();
            
            $general = General::updateOrCreate(
                ['id' => $this->general_contents->id ?? null],
                [
                    'official_name' => $this->official_name,
                    'registering_body' => $this->registering_body,
                    'date_of_establishment' => $this->date_of_establishment,
                    'registration_number' => $this->registration_number,
                    'address' => $this->address,
                ]
            );
            
            DB::commit();

            Logs::create([
                'action' => 'Updated site identity',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->generalContents();
            session()->flash('message', 'Site identity updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save site identity failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update site identity: ' . $e->getMessage());
        }
    }

    public function coverMedias (){
        $this->cover_medias = Slides::select('slides.*', 'media.*')
            ->join('media', 'slides.slide_id', '=', 'media.slide_id')
            ->get();

        foreach ($this->cover_medias as $media) {
            $this->coverEditValues[$media->media_id] = [
                'title' => $media->title,
                'subtitle' => $media->subtitle,
                'file_path' => $media->file_data,
            ];
        }
    }

    public function getObjectives(){
        $this->objectives = Objectives::all();
        foreach ($this->objectives as $core) {
            $this->editObjectives[$core->id] = [
                // 'title' => $core->core_value_title,
                'description' => $core->description,
                // 'emoji' => $core->emoji,
            ];
        }
    }

    public function getSocialMedias(){
        $this->social_medias_list = SocialMedia::all();
        foreach ($this->social_medias_list as $core) {
            $this->editSocialMedias[$core->id] = [
                'platform' => $core->platform,
                'page_name' => $core->page_name,
                'link' => $core->link,
                // 'emoji' => $core->emoji,
            ];
        }
    }

    public function generalContents(){
        $this->general_contents = General::latest()->first();
    }

    public function handleFileUpload($data)
    {
        if (isset($data['filename'])) {
            $tempPath = 'livewire-tmp/' . $data['filename'];

            if (Storage::disk('local')->exists($tempPath)) {
                $file = new \Illuminate\Http\UploadedFile(
                    Storage::disk('local')->path($tempPath),
                    $data['filename']
                );

                $validator = validator()->make(
                    ['file' => $file],
                    [
                        'file' => [
                            'required',
                            'file',
                            'mimes:jpg,jpeg,png,gif,webp,bmp,tiff,mp4,avi,mov,wmv,flv,webm,mkv',
                            'max:51200'
                        ]
                    ]
                );

                if ($validator->fails()) {
                    $this->addError('uploadedFiles', $validator->errors()->first('file'));
                } else {
                    $this->file_path = $file;
                }
            }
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

        return 'unknown'; // Fallback, although ideally should never be used
    }


    // public function save()
    // {
    //     Log::debug('Starting manage-site save process');
    //     Log::debug('Site Title: ' . $this->site_title);
    //     Log::debug('About Us: ' . $this->about_us);
    //     Log::debug('Contact Email: ' . $this->contact_email);
    //     Log::debug('Contact Number: ' . $this->contact_number);
    //     Log::debug('File Path: ' . $this->file_path);
    //     Log::debug('Mission: ' . $this->mission);
    //     Log::debug('Vision: ' . $this->vision);
    //     Log::debug('Cover Title: ' . $this->title);
    //     Log::debug('Cover Sub-title: ' . $this->subtitle);
    //     Log::debug('Core Value Title: ' . $this->core_value_title);
    //     Log::debug('Core Value Description: ' . $this->core_value_description); 
    //     Log::debug('Address: ' . $this->address);
    //     try {
    //         DB::beginTransaction();

    //         if ($this->logo_path) {
    //             // Store the file and get the path (relative to disk root)
    //             $logoPath = $this->logo_path->store('logos', 's3');
                
    //             // Get the public URL if needed
    //             $logoUrl = config('filesystems.disks.s3.url') . '/' . $logoPath;
    //         }

    //         if ($this->core_value_title && $this->core_value_description) {
    //             CoreValues::create([
    //                 'core_value_title' => $this->core_value_title,
    //                 'core_value_description' => $this->core_value_description,
    //                 'emoji' => $this->emoji,
    //             ]);
    //         }

    
    //         // Save general settings
    //         $general = General::updateOrCreate(
    //             ['id' => $this->general_contents->id ?? null],
    //             [
    //                 'site_title' => $this->site_title,
    //                 'about_us' => $this->about_us,
    //                 'contact_email' => $this->contact_email,
    //                 'contact_number' => $this->contact_number,
    //                 'logo_path' => $logoUrl ?? '',
    //                 'mission' => $this->mission,
    //                 'vision' => $this->vision,
    //                 'address' => $this->address,
    //             ]
    //         );
    
    //         // Only create new slide if we have file data
    //         if (!empty($this->file_path)) {
    //             $slides = Slides::create([
    //                 'title' => $this->title,
    //                 'subtitle' => $this->subtitle,
    //             ]);
                
    //             if (!$slides) {
    //                 throw new \Exception('Failed to create slide');
    //             }
    
    //             if (is_object($this->file_path) && method_exists($this->file_path, 'store')) {
    //                 $path = $this->file_path->store('uploads', 'public');
    //                 $url = Storage::url($path);
    
    //                 Media::create([
    //                     'slide_id' => $slides['slide_id'],
    //                     'file_data' => $path,
    //                     'type' => $this->getMediaType($this->file_path->extension()),
    //                 ]);
    //             }
    //         }
    
    //         DB::commit();

    //         Logs::create([
    //             'action' => 'Updated site settings',
    //             'navigation' => 'manage-site',
    //             'user_id' => Auth::id(),
    //             'general_id' => $this->general_contents->id ?? null,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         Log::debug('Saved successfully' . $this->general_contents);   
    
    //         // Refresh data without resetting
    //         $this->coreValues();
    //         $this->generalContents();
    //         if (!empty($this->file_path)) {
    //             $this->coverMedias();
    //         }
            
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Creation failed: ' . $e->getMessage());
    //         $this->addError('save', 'Failed to create post: ' . $e->getMessage());
    //     }
    // }

    public function deleteSocialMedia($id)
    {
        try {
            DB::beginTransaction();
            
            $social_media = SocialMedia::findOrFail($id);
            $social_media->delete();
            
            DB::commit();
            
            // Close modal and refresh data
            // $this->dispatch('close-modal', ['name' => 'delete-core-value-' . $id]);
            // $this->coreValues();
            // $this->modal('edit-core-value-' . $id)->close();

            $this->modal('delete-social-media-' . $id)->close();
            $this->getSocialMedias();

            Logs::create([
                'action' => 'Deleted an objective',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $social_media->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            session()->flash('message', 'Core value deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete core value failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to delete core value: ' . $e->getMessage());
        }
    }

    public function deleteObjective($id)
    {
        try {
            DB::beginTransaction();
            
            $objective = Objectives::findOrFail($id);
            $objective->delete();
            
            DB::commit();
            
            // Close modal and refresh data
            // $this->dispatch('close-modal', ['name' => 'delete-core-value-' . $id]);
            // $this->coreValues();
            // $this->modal('edit-core-value-' . $id)->close();

            $this->modal('delete-core-value-' . $id)->close();
            $this->getObjectives();

            Logs::create([
                'action' => 'Deleted an objective',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            session()->flash('message', 'Core value deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete core value failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to delete core value: ' . $e->getMessage());
        }
    }

    public function updateSocialMedia($id)
    {
        $platform = $this->editSocialMedias[$id]['platform'] ?? null;
        $page_name = $this->editSocialMedias[$id]['page_name'] ?? null;
        $link = $this->editSocialMedias[$id]['link'] ?? null;
    
        if ($platform && $page_name && $link) {
            $social_media = SocialMedia::findOrFail($id);
            $social_media->platform = $platform;
            $social_media->page_name = $page_name;
            $social_media->link = $link;
            // $coreValue->core_value_description = $description;
            // $coreValue->emoji = $emoji;
            $social_media->save();

            Logs::create([
                'action' => 'Updated an Social Media.',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $social_media->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->modal('edit-social-media-' . $id)->close();
            $this->getSocialMedias(); // refresh the list
        } else {
            Log::error("empty description");
        }
    }
    
    public function updateObjective($id)
    {
        // $title = $this->editValues[$id]['title'] ?? null;
        $description = $this->editObjectives[$id]['description'] ?? null;
        // $emoji = $this->editValues[$id]['emoji'] ?? null;
    
        if ($description) {
            $objective = Objectives::findOrFail($id);
            $objective->description = $description;
            // $coreValue->core_value_description = $description;
            // $coreValue->emoji = $emoji;
            $objective->save();

            Logs::create([
                'action' => 'Updated an Objective.',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->modal('edit-core-value-' . $id)->close();
            $this->getObjectives(); // refresh the list
        } else {
            Log::error("empty description");
        }
    }

    public function editMedia($mediaId)
    {
        $this->editingMedia = Media::where('media_id', $mediaId)->first();
        if ($this->editingMedia) {
            $slide = Slides::findOrFail($this->editingMedia->slide_id);
            $this->editingTitle = $slide->title;
            $this->editingSubtitle = $slide->subtitle;
            $this->showEditModal = true;
        }
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingMedia = null;
        $this->editingTitle = '';
        $this->editingSubtitle = '';
        $this->file_path = null;
    }

    public function updateCoverMedia()
    {
        try {
            DB::beginTransaction();
            
            if (!$this->editingMedia) {
                throw new \Exception('Media not found');
            }
            
            // Find and update the related slide
            $slide = Slides::findOrFail($this->editingMedia->slide_id);
            $slide->update([
                'title' => $this->editingTitle,
                'subtitle' => $this->editingSubtitle
            ]);
    
            if ($this->file_path) {
                if (Storage::disk('public')->exists($this->editingMedia->file_data)) {
                    Storage::disk('public')->delete($this->editingMedia->file_data);
                }
                
                $path = $this->file_path->store('uploads', 'public');
                
                // Update media record
                $this->editingMedia->update([
                    'file_data' => $path,
                    'type' => $this->getMediaType($this->file_path->extension())
                ]);

                // Reset file_path after successful upload
                $this->file_path = null;
            }
    
            DB::commit();

            Logs::create([
                'action' => 'Updated cover media',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'slide_id' => $this->editingMedia->slide_id,
                'media_id' => $this->editingMedia->media_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Refresh the data
            $this->coverMedias();
            
            // Close the modal
            $this->closeEditModal();
            
            // Show success message
            session()->flash('message', 'Cover media updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update cover media failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update cover media: ' . $e->getMessage());
        }
    }
    
    public function confirmDelete($mediaId)
    {
        $this->editingMedia = Media::where('media_id', $mediaId)->first();
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->editingMedia = null;
    }

    public function deleteCoverMedia()
    {
        try {
            DB::beginTransaction();
            
            if (!$this->editingMedia) {
                throw new \Exception('Media not found');
            }
            
            // Delete the media file from storage
            if (Storage::disk('public')->exists($this->editingMedia->file_data)) {
                Storage::disk('public')->delete($this->editingMedia->file_data);
            }
            
            // Delete the media record
            $this->editingMedia->delete();
            
            // Delete the related slide
            Slides::where('slide_id', $this->editingMedia->slide_id)->delete();
            
            DB::commit();

            Logs::create([
                'action' => 'Deleted cover media',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'slide_id' => $this->editingMedia->slide_id,
                'media_id' => $this->editingMedia->media_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Close the modal and refresh the data
            $this->closeDeleteModal();
            $this->coverMedias();
            
            session()->flash('message', 'Cover media deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete cover media failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to delete cover media: ' . $e->getMessage());
        }
    }

    public function saveSiteIdentity()
    {
        try {
            DB::beginTransaction();
            
            $general = General::updateOrCreate(
                ['id' => $this->general_contents->id ?? null],
                [
                    'site_title' => $this->site_title,
                    'about_us' => $this->about_us,
                ]
            );
            
            DB::commit();

            Logs::create([
                'action' => 'Updated site identity',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->generalContents();
            session()->flash('message', 'Site identity updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save site identity failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update site identity: ' . $e->getMessage());
        }
    }

    public function saveMissionVision()
    {
        try {
            DB::beginTransaction();
            
            $general = General::updateOrCreate(
                ['id' => $this->general_contents->id ?? null],
                [
                    'mission' => $this->mission,
                    'vision' => $this->vision,
                ]
            );

            Logs::create([
                'action' => 'Updated mission and vision',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            $this->generalContents();
            session()->flash('message', 'Mission and Vision updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save mission and vision failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update mission and vision: ' . $e->getMessage());
        }
    }

    public function saveObjectives()
    {
        try {
            DB::beginTransaction();
            
            if ($this->description) {
                Objectives::create([
                    'description' => $this->description,
                    // 'core_value_description' => $this->core_value_description,
                    // 'emoji' => $this->emoji,
                ]);
            }
            
            DB::commit();

            Logs::create([
                'action' => 'Added a core value',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->getObjectives();
            $this->description = '';
            // $this->core_value_description = '';
            // $this->emoji = '';
            session()->flash('message', 'Core value added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save core value failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to add core value: ' . $e->getMessage());
        }
    }

    public function saveSocialMedias()
    {
        try {
            DB::beginTransaction();
            
            $social_media = SocialMedia::updateOrCreate(
                ['id' => $this->social_medias->id ?? null],
                [
                    'platform' => $this->platform,
                    'page_name' => $this->page_name,
                    'link' => $this->link,
                    // 'address' => $this->address,
                ]
            );
            
            DB::commit();

            Logs::create([
                'action' => 'Updated social media',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->social_medias->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->getSocialMedias();
            session()->flash('message', 'Contact details updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save contact details failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update contact details: ' . $e->getMessage());
        }
    }

    public function saveContactDetails()
    {
        try {
            DB::beginTransaction();
            
            $general = General::updateOrCreate(
                ['id' => $this->general_contents->id ?? null],
                [
                    'contact_email' => $this->contact_email,
                    'contact_number' => $this->contact_number,
                    // 'address' => $this->address,
                ]
            );
            
            DB::commit();

            Logs::create([
                'action' => 'Updated contact details',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->generalContents();
            session()->flash('message', 'Contact details updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save contact details failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update contact details: ' . $e->getMessage());
        }
    }

    public function saveCoverMedia()
    {
        try {
            DB::beginTransaction();
            
            if (!empty($this->file_path)) {
                $slides = Slides::create([
                    'title' => $this->title,
                    'subtitle' => $this->subtitle,
                ]);
                
                if (!$slides) {
                    throw new \Exception('Failed to create slide');
                }
    
                if (is_object($this->file_path) && method_exists($this->file_path, 'store')) {
                    $path = $this->file_path->store('uploads', 'public');
                    $url = Storage::url($path);
    
                    Media::create([
                        'slide_id' => $slides['slide_id'],
                        'file_data' => $path,
                        'type' => $this->getMediaType($this->file_path->extension()),
                    ]);
                }
                Log::debug("This is the slide variable: " . $slides);
            }
            
            DB::commit();

            // Log::debug("This is the slide variable: " . $slides);

            Logs::create([
                'action' => 'Added cover media',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'slide_id' => $slides['slide_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->coverMedias();
            $this->title = '';
            $this->subtitle = '';
            $this->file_path = null;
            session()->flash('message', 'Cover media added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save cover media failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to add cover media: ' . $e->getMessage());
        }
    }

    public function saveLogo()
    {
        try {
            DB::beginTransaction();
            
            if ($this->logo_path) {
                // Store in public/uploads
                $logoPath = $this->logo_path->store('uploads', 'public');

                $general = General::updateOrCreate(
                    ['id' => $this->general_contents->id ?? null],
                    ['logo_path' => $logoPath]
                );
            }

            Logs::create([
                'action' => 'Updated logo',
                'navigation' => 'manage-site',
                'user_id' => Auth::id(),
                'general_id' => $this->general_contents->id ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            $this->generalContents();
            $this->logo_path = null;
            session()->flash('message', 'Logo updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save logo failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to update logo: ' . $e->getMessage());
        }
    }


    

    public function render()
    {
        return view('livewire.manage-site',);
    }
}
