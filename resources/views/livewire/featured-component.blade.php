@php
    $isMobile = request()->header('User-Agent') && preg_match('/Mobile|Android|iPhone|iPad/', request()->header('User-Agent'));
    // dd($isMobile);
@endphp

<div class="flex h-full w-full flex-col">
    <div class="container mx-auto px-4 py-6">
        <div class="space-y-6">

            <form wire:submit.prevent="saveLeadership" class="bg-white dark:bg-zinc-900 shadow rounded-2xl p-6 border border-zinc-200 dark:border-zinc-700">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('Artistic Leadership') }}</h2>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ __('Save Changes') }}
                    </flux:button>
                </div>
                <div class="leaderships grid grid-cols-1 gap-6 mb-6">
                    @forelse($leaderships as $leader)
                        <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-xl shadow border border-zinc-200 dark:border-zinc-700 grid grid-cols-2">
                            <div>
                                @if ($leader['image_url'])
                                    <img src="{{ asset('storage/uploads/' . basename($leader['file_data'])) }}"  alt="Leadership Image" class="rounded-md h-48 w-full object-cover mb-4">
                                @endif
                            </div>
                            <div class="p-2 flex justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $leader['name'] }}</h3>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $leader['position'] }}</p>
                                    <p class="mt-2 text-zinc-600 dark:text-zinc-300 text-sm">{{ $leader['description'] }}</p>

                                </div>
                                <div>
                                    <flux:modal.trigger name="edit-leadership" wire:click="editLeadership({{ $leader['leadership_id'] }})">
                                        <flux:button variant="primary" class="bg-blue-500 hover:bg-blue-800">
                                            Edit
                                        </flux:button>
                                    </flux:modal.trigger>

                                    <flux:modal.trigger name="delete-leadership" wire:click="confirmDelete({{ $leader['leadership_id'] }})">
                                        <flux:button variant="primary">
                                            Delete
                                        </flux:button>
                                    </flux:modal.trigger>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-zinc-500 dark:text-zinc-400">No leadership records found.</p>
                    @endforelse

                    <flux:modal 
                        name="edit-leadership"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Edit Leadership</flux:heading>

                        <div class="grid gap-4">
                            <x-inputs.filepond wire:model='leadership_picture' />
                            <input type="text" wire:model="name" placeholder="Name" class="input">
                            <input type="text" wire:model="position" placeholder="Position" class="input">
                            <flux:textarea wire:model="description" label="Description" placeholder="Description" />
                        </div>

                        <div class="flex mt-4">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('edit-leadership')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="updateLeadership">Update</flux:button>
                        </div>
                    </flux:modal>

                    <flux:modal 
                        name="delete-leadership"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Delete Leadership</flux:heading>
                        <flux:text class="mb-4">Are you sure you want to delete this leadership entry?</flux:text>

                        <div class="flex">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('delete-leadership')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="deleteLeadership">Delete</flux:button>
                        </div>
                    </flux:modal>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="leadership_picture" class="block">Profile Picture</label>
                        {{-- <x-inputs.filepond wire:model='leadership_picture' /> --}}
                        <x-inputs.filepond wire:model="leadership_picture" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="name">{{ __('Name') }}</label>
                        <input type="text" wire:model="name" name="name" placeholder="Input name here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="position">{{ __('Position') }}</label>
                        <input type="text" wire:model="position" name="position" placeholder="Input position here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        
                        <flux:textarea wire:model="description" label="Description" placeholder="Input description here..."/>
                    </div>
                </div>
            </form>

            <form wire:submit.prevent="saveAward" class="bg-white dark:bg-zinc-900 shadow rounded-2xl p-6 border border-zinc-200 dark:border-zinc-700">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('Awards and Recognitions') }}</h2>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ __('Save Changes') }}
                    </flux:button>
                </div>
                <div class="leaderships grid grid-cols-1 gap-6 mb-6">
                    @forelse($awards as $award)
                        <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-xl shadow border border-zinc-200 dark:border-zinc-700 grid grid-cols-2">
                            <div class="p-2 flex justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $award['award'] }}</h3>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $award['year'] }}</p>
                                    <p class="mt-2 text-zinc-600 dark:text-zinc-300 text-sm">{{ $award['event'] }}</p>
                                    <p class="mt-2 text-zinc-600 dark:text-zinc-300 text-sm">{{ $award['venue'] }}</p>
                                </div>
                                <div>
                                    <flux:modal.trigger name="edit-award" wire:click="editAward({{ $award['award_id'] }})">
                                        <flux:button variant="primary" class="bg-blue-500 hover:bg-blue-800">
                                            Edit
                                        </flux:button>
                                    </flux:modal.trigger>

                                    <flux:modal.trigger name="delete-award" wire:click="confirmDeleteAward({{ $award['award_id'] }})">
                                        <flux:button variant="primary">
                                            Delete
                                        </flux:button>
                                    </flux:modal.trigger>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-zinc-500 dark:text-zinc-400">No award records found.</p>
                    @endforelse

                    <flux:modal 
                        name="edit-award"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Edit Leadership</flux:heading>

                        <div class="grid gap-4">
                            <input type="text" wire:model="year" placeholder="Input year here..." class="input">
                            <input type="text" wire:model="award" placeholder="Input award here..." class="input">
                            <input type="text" wire:model="event" placeholder="Input event here" class="input">
                            <input type="text" wire:model="venue" placeholder="Input venu here..." class="input">
                        </div>

                        <div class="flex mt-4">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('edit-award')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="updateAward">Update</flux:button>
                        </div>
                    </flux:modal>

                    <flux:modal 
                        name="delete-award"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Delete Award</flux:heading>
                        <flux:text class="mb-4">Are you sure you want to delete this award entry?</flux:text>

                        <div class="flex">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('delete-award')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="deleteAward">Delete</flux:button>
                        </div>
                    </flux:modal>
                </div>

                <div class="grid grid-cols-1">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="award">{{ __('Name') }}</label>
                        <input type="text" wire:model="award" name="award" placeholder="Input award here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="year">{{ __('Year') }}</label>
                        <input type="text" wire:model="year" name="year" placeholder="Input year here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="event">{{ __('Event') }}</label>
                        <input type="text" wire:model="event" name="event" placeholder="Input event here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="venue">{{ __('Venue') }}</label>
                        <input type="text" wire:model="venue" name="venue" placeholder="Input venue here..."
                            class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                </div>
            </form>


            <form wire:submit.prevent="saveResearch" class="bg-white dark:bg-zinc-900 shadow rounded-2xl p-6 border border-zinc-200 dark:border-zinc-700 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('Research') }}</h2>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ __('Save Changes') }}
                    </flux:button>
                </div>
                <div class="researches grid grid-cols-1 gap-6 mb-6">
                    @forelse($researches as $research)
                        <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-xl shadow border border-zinc-200 dark:border-zinc-700">
                            <!-- Research Info Section -->
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $research['title'] }}</h3>
                                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Presented by: {{ $research['presenter'] }}</p>
                                <p class="text-sm text-zinc-500 dark:text-zinc-400">Date: {{ $research['date'] }}</p>
                                <p class="mt-2 text-zinc-600 dark:text-zinc-300 text-sm">{{ $research['description'] }}</p>
                            </div>

                            <!-- Media Grid Section -->
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-4">
                                @foreach($research['media_files'] as $media)
                                    <div class="relative group">
                                        @if(Str::startsWith($media['type'], 'image'))
                                            <img src="{{ asset('storage/uploads/' . basename($media['file_data'])) }}" 
                                                alt="Research Image" 
                                                class="rounded-md h-48 w-full object-cover">
                                        @elseif(Str::startsWith($media['type'], 'video'))
                                            <video class="rounded-md h-48 w-full object-cover" controls>
                                                <source src="{{ asset('storage/uploads/' . basename($media['file_data'])) }}" type="{{ $media['type'] }}">
                                                Your browser does not support the video tag.
                                            </video>
                                        @endif
                                        
                                        <!-- Delete button -->
                                        <button wire:click.prevent="confirmDeleteResearchMedia({{ $media['media_id'] ?? 'null' }}, {{ $research['research_id'] }})"
                                                class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-100 transition-opacity"
                                                title="Delete media">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <flux:modal.trigger name="edit-research" wire:click="editResearch({{ $research['research_id'] }})">
                                    <flux:button variant="primary" class="bg-blue-500 hover:bg-blue-800">
                                        Edit
                                    </flux:button>
                                </flux:modal.trigger>

                                <flux:modal.trigger name="delete-research" wire:click="confirmDeleteResearch({{ $research['research_id'] }})">
                                    <flux:button variant="primary">
                                        Delete Research
                                    </flux:button>
                                </flux:modal.trigger>
                            </div>
                        </div>
                    @empty
                        <p class="text-zinc-500 dark:text-zinc-400">No research records found.</p>
                    @endforelse

                    <flux:modal name="delete-research-media-confirm" class="w-full md:w-123">
                        <flux:heading size="lg">Delete Research Media</flux:heading>
                        <flux:text class="mb-4">Are you sure you want to delete this media from the research?</flux:text>
                        <div class="flex">
                            <flux:button variant="filled" class="w-1/2 mx-1" 
                                wire:click="close_modal('delete-research-media-confirm')">
                                Cancel
                            </flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="deleteResearchMedia">
                                Delete
                            </flux:button>
                        </div>
                    </flux:modal>

                    <flux:modal 
                        name="edit-research"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Edit Research</flux:heading>

                        <div class="grid gap-4">
                            <x-inputs.filepond wire:model='research_pictures' multiple />
                            <input type="text" wire:model="research_title" placeholder="Research Title" class="input">
                            <input type="text" wire:model="presenter" placeholder="Presenter" class="input">
                            <input type="date" wire:model="date" placeholder="Date" class="input">
                            <flux:textarea wire:model="research_description" label="Description" placeholder="Research Description" />
                        </div>

                        <div class="flex mt-4">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('edit-research')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="updateResearch">Update</flux:button>
                        </div>
                    </flux:modal>

                    <flux:modal 
                        name="delete-research"
                        class="w-full md:w-123"
                        variant="flyout"
                        position="bottom"
                    >
                        <flux:heading size="lg">Delete Research</flux:heading>
                        <flux:text class="mb-4">Are you sure you want to delete this research entry?</flux:text>

                        <div class="flex">
                            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('delete-research')">Cancel</flux:button>
                            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="deleteResearch">Delete</flux:button>
                        </div>
                    </flux:modal>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="">Research Images</label>
                        <x-inputs.filepond wire:model='research_pictures' multiple />
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="research_title">{{ __('Research Title') }}</label>
                            <input type="text" wire:model="research_title" name="research_title" placeholder="Input research title here..."
                                class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="presenter">{{ __('Presenter') }}</label>
                            <input type="text" wire:model="presenter" name="presenter" placeholder="Input presenter name here..."
                                class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1" for="date">{{ __('Date') }}</label>
                            <input type="date" wire:model="date" name="date"
                                class="my-2 w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        </div>
                        
                        <div>
                            <flux:textarea wire:model="research_description" label="Description" placeholder="Input research description here..."/>
                        </div>
                    </div>
                </div>
            </form>

            {{-- <img src="{{ asset('storage/uploads/' . basename($media['file_data'])) }}"  --}}

            {{-- <!-- Gallery form (only for adding new media) -->
            <form wire:submit.prevent="saveGallery" class="bg-white dark:bg-zinc-900 shadow rounded-2xl p-6 border border-zinc-200 dark:border-zinc-700 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ __('Gallery') }}</h2>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ __('Save Changes') }}
                    </flux:button>
                </div>
                
                <!-- Add new media section -->
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="">Add Gallery Media (Images/Videos)</label>
                        <x-inputs.filepond wire:model='gallery_pictures' multiple 
                            accept="image/*,video/*" />
                    </div>
                </div>
            </form>

            <!-- Media display (outside the form) -->
            <div class="bg-white dark:bg-zinc-900 shadow rounded-2xl p-6 border border-zinc-200 dark:border-zinc-700 mt-6">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @php
                        $allMedia = [];
                        foreach($galleries as $gallery) {
                            $allMedia = array_merge($allMedia, $gallery['media_files'] ?? []);
                        }
                    @endphp
                    
                    @forelse($allMedia as $media)
                        <div class="relative group">
                            @if(Str::startsWith($media['type'], 'image'))
                                <img src="{{ asset('storage/uploads/' . basename($media['file_data'])) }}" 
                                    alt="Gallery Image" 
                                    class="rounded-md h-48 w-full object-cover">
                            @elseif(Str::startsWith($media['type'], 'video'))
                                <video class="rounded-md h-48 w-full object-cover" controls>
                                    <source src="{{ asset('storage/uploads/' . basename($media['file_data'])) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                            
                            <!-- Delete button -->
                            <button wire:click="confirmDeleteMedia({{ $media['media_id'] ?? 'null' }})"
                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 md:group-hover:opacity-100 lg:group-hover:opacity-100 xl:group-hover:opacity-100 sm:opacity-100"
                                    title="Delete media">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    @empty
                        <p class="text-zinc-500 dark:text-zinc-400">No media found in gallery.</p>
                    @endforelse
                </div>
            </div>

            <!-- Delete confirmation modal -->
            <flux:modal name="delete-media-confirm" class="w-full md:w-123">
                <flux:heading size="lg">Delete Media</flux:heading>
                <flux:text class="mb-4">Are you sure you want to delete this media?</flux:text>
                <div class="flex">
                    <flux:button variant="filled" class="w-1/2 mx-1" wire:click="close_modal('delete-media-confirm')">Cancel</flux:button>
                    <flux:button variant="primary" class="w-1/2 mx-1" wire:click="deleteMedia">Delete</flux:button>
                </div>
            </flux:modal> --}}

        </div>
    </div>
</div>