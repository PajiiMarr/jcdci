@php
    $isMobile = request()->header('User-Agent') && preg_match('/Mobile|Android|iPhone|iPad/', request()->header('User-Agent'));
    use Illuminate\Support\Str;
@endphp
<div class="w-full h-full mt-2">
    <script>
        window.events = @json($events);
    </script>
    <div class="bg-white dark:bg-red-900/20 rounded-xl shadow-sm border border-gray-200 dark:border-red-800/30 p-4 mb-6">
        <div class="w-full flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="w-full md:w-[25%] flex-1">
                <div class="w-full relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="Search performances..." 
                        class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 dark:border-red-800/30 bg-white dark:bg-red-900/10 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:border-red-800/50 focus:ring-1 focus:ring-red-800/30"
                    >
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="w-full md:w-[25%] relative">
                <select 
                    wire:model.live="tab" 
                    class="w-full appearance-none rounded-lg border border-gray-200 dark:border-red-800/30 bg-white dark:bg-red-900/10 text-gray-900 dark:text-gray-100 pl-4 pr-10 py-2 focus:border-red-800/50 focus:ring-1 focus:ring-red-800/30 cursor-pointer hover:bg-gray-50 dark:hover:bg-red-900/20 transition-colors duration-200"
                >
                    <option value="">All</option>
                    <option value="Completed">Completed</option>
                    <option value="Ongoing">Ongoing</option>
                    <option value="Upcoming">Upcoming</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>

            <!-- Sort -->
            <div class="w-full md:w-[25%] flex gap-3">
                <div class="w-1/2 relative">
                    <select 
                        wire:model.live="sortBy" 
                        class="w-full appearance-none rounded-lg border border-gray-200 dark:border-red-800/30 bg-white dark:bg-red-900/10 text-gray-900 dark:text-gray-100 pl-4 pr-10 py-2 focus:border-red-800/50 focus:ring-1 focus:ring-red-800/30 cursor-pointer hover:bg-gray-50 dark:hover:bg-red-900/20 transition-colors duration-200"
                    >
                        <option value="start_date">Start Date</option>
                        <option value="title">Title</option>
                        <option value="end_date">End Date</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <div class="w-1/2 relative">
                    <select 
                        wire:model.live="sortSppStatus" 
                        class="w-full appearance-none rounded-lg border border-gray-200 dark:border-red-800/30 bg-white dark:bg-red-900/10 text-gray-900 dark:text-gray-100 pl-4 pr-10 py-2 focus:border-red-800/50 focus:ring-1 focus:ring-red-800/30 cursor-pointer hover:bg-gray-50 dark:hover:bg-red-900/20 transition-colors duration-200"
                    >
                        <option value="preview">Preview</option>
                        <option value="publish">Publish</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="w-full md:w-[25%] flex gap-3">
                <div class="w-full relative">
                    <select 
                        wire:model.live="perPage" 
                        class="w-full appearance-none rounded-lg border border-gray-200 dark:border-red-800/30 bg-white dark:bg-red-900/10 text-gray-900 dark:text-gray-100 pl-4 pr-10 py-2 focus:border-red-800/50 focus:ring-1 focus:ring-red-800/30 cursor-pointer hover:bg-gray-50 dark:hover:bg-red-900/20 transition-colors duration-200"
                    >
                        <option value="10">10 per page</option>
                        <option value="20">20 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="w-full">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            @foreach ($statusCounts as $status => $count)
                <div class="
                    bg-white dark:bg-red-900/20
                    rounded-xl 
                    shadow-sm 
                    p-4 
                    border border-gray-200 dark:border-red-800/30
                    dark:bg-{{ $status === 'Upcoming' ? 'blue-900/20' : ($status === 'Ongoing' ? 'emerald-900/20' : 'zinc-900/20') }} 
                    dark:border-{{ $status === 'Upcoming' ? 'blue-800/30' : ($status === 'Ongoing' ? 'emerald-800/30' : 'zinc-700/30') }}
                ">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $status }} Events</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $count }}</p>
                        </div>
                        <div class="p-3 rounded-lg
                            {{ $status === 'Upcoming' ? 'bg-blue-100 dark:bg-blue-900/30' : 
                                ($status === 'Ongoing' ? 'bg-emerald-100 dark:bg-emerald-900/30' : 
                                'bg-gray-100 dark:bg-zinc-900/30') }}">
                            @if ($status === 'Upcoming')
                                <svg class="w-6 h-6 text-blue-500 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @elseif ($status === 'Ongoing')
                                <svg class="w-6 h-6 text-emerald-500 dark:text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                                </svg>
                            @elseif ($status === 'Completed')
                                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>


    <div class="w-full flex flex-col-reverse md:flex-row">
        <div class="w-full h-full p-2 md:w-1/2">
            <div class="mt-2 grid grid-cols-2 gap-4 md:max-h-[80vh] overflow-scroll">
                @if ($sortedEvents->isEmpty())
                    <div class="col-span-2 bg-gray-100 dark:bg-transparent h-[40vh] rounded-lg flex items-center justify-center">
                        <span class="text-gray-500">No Events Available</span>
                    </div>
                @endif

                @foreach ($sortedEvents as $event)
                    <div 
                        class="col-span-2 border p-3 rounded-lg shadow-sm bg-white dark:bg-zinc-800 dark:border-neutral-700 cursor-pointer"
                        data-event-card
                        data-title="{{ $event['title'] }}"
                        data-location="{{ $event['location'] }}"
                        data-description="{{ $event['description'] }}"
                        data-start="{{ \Carbon\Carbon::parse($event['start'])->format('Y-m-d') }}"
                        data-end="{{ \Carbon\Carbon::parse($event['end'])->format('Y-m-d') }}"
                        data-status="{{ $event['status'] }}"
                        data-image="{{ $event['file_data'] ? asset('storage/uploads/' . basename($event['file_data'])) : '' }}"
                        data-spp_status="{{ $event['spp_status'] }}"
                        data-id="{{ $event['event_id'] }}"
                    >
                        <flux:modal.trigger name="view-event">
                            {{-- <div class="w-full h-40 bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                                @if (!empty($event['file_data']))
                                    <img 
                                        src="{{ asset('storage/uploads/' . basename($event['file_data'])) }}" 
                                        alt="Event Cover" 
                                        class="w-full h-full object-cover"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default-event.jpg') }}'"
                                    >
                                @else
                                    <div class="flex flex-col items-center justify-center text-gray-500">
                                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>No Image</span>
                                    </div>
                                @endif
                            </div> --}}
                            <!-- Event Details -->
                            <div class="mt-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">{{ Str::limit($event['title'], 20)}}</h3>
                                    <span class="text-sm px-3 py-1 rounded-full font-medium
                                        {{ $event['status'] === 'Upcoming' ? 'bg-yellow-100 text-yellow-800' : 
                                        ($event['status'] === 'Ongoing' ? 'bg-green-100 text-green-800' : 
                                        'bg-gray-100 text-gray-800') }}">
                                        {{ $event['status'] }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-2 dark:text-white"> Location: {{ $event['location'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-white"> Start: {{ \Carbon\Carbon::parse($event['start'])->format('F j, Y') }}</p>
                                <p class="text-sm text-gray-500 dark:text-white"> End: {{ \Carbon\Carbon::parse($event['end'])->format('F j, Y') }}</p>
                            </div>
                        </flux:modal.trigger>
                    </div>
                @endforeach
                    
                    
                    {{ $sortedEvents->links() }} <!-- Livewire will render pagination links -->
                </div>
            </div>
            
            <div class="md:w-1/2 w-full h-3/4 bg-white dark:bg-red-900/20 rounded-xl shadow-sm border border-gray-200 dark:border-red-800/30 p-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Calendar</h2>
                <div id="calendar" class="dark:text-black p-2 h-3/4" wire:ignore></div>
            </div>
        </div>

    <flux:modal 
        name="spp-confirmation"
        class="w-full md:w-123"
        variant="flyout"
        position="bottom"
    >
        <flux:heading size="lg">Event Review</flux:heading>
        
        <flux:text class="mb-4">
            Your event is saved. Keep it in preview or publish it now?
        </flux:text>
        
        <div class="flex">
            <flux:button variant="filled" class="w-1/2 mx-1" wire:click="modal_close('spp-confirmation')">Keep in Preview</flux:button>
            <flux:button variant="primary" class="w-1/2 mx-1" wire:click="spp_status_save">Publish immediately</flux:button>
        </div>
    </flux:modal>


    {{-- Event Modal --}}
    <flux:modal.trigger id="event-modal-trigger" name="add-event" style="display: none;">
        <flux:button>Add Event</flux:button>
    </flux:modal.trigger>
    
    <flux:modal 
        id="add-event" 
        name="add-event" 
        class="modal-center md:w-150" 
        variant="flyout"
        position="bottom"
        :close-on-click-outside="true"
        :close-on-escape="true"
    >
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Add New Event</flux:heading>
                <flux:text class="mt-2">Enter details for your new calendar event.</flux:text>
            </div>

            <flux:input id="event_name" label="Event Title" placeholder="Enter event title" />
            <flux:input id="location" label="Venue" placeholder="Enter venue" />
            <flux:textarea id="description" label="Description" placeholder="Enter description" />
            <flux:input id="startStr" label="Start Date" value="" />
            <flux:input id="endStr" label="End Date" value="" />

            {{-- Replace Flux radio group with a normal dropdown --}}
            <div>
                <label for="performance_type" class="block text-sm font-medium">Performance Type</label>
                <select id="performance_type" name="performance_type" class="p-3 mt-1 bg-gray-700 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="engagement">Community Engagement</option>
                    <option value="outreach">Cultural Outreach</option>
                    <option value="event_related">Event Related</option>
                </select>
            </div>

            <div class="flex">
                <flux:spacer />
                <flux:button variant="filled" class="w-1/2 mx-1" wire:click="modal_close('add-event')">Close</flux:button>
                <flux:button class="w-1/2 mx-1" id="save-event" variant="primary">Save Event</flux:button>
            </div>
        </div>
    </flux:modal>


    <flux:modal.trigger id="view-event-modal-trigger" name="view-event" style="display: none;">
        <flux:button>View Event</flux:button>
    </flux:modal.trigger>

    <flux:modal id="view-event" name="view-event" variant="flyout" position="bottom" class="h-160 border modal-center w-full">
        <div class="space-y-6 overflow-y-hidden h-full">
            <div class="relative">
                <flux:heading size="lg">Event Details</flux:heading>
                <flux:text class="mt-2">View the details of the selected event.</flux:text>
                <div class="absolute top-0 right-4 sm:right-1" x-data="{ open: false }">
    <!-- Trigger Button -->
    <button 
        @click="open = !open"
        class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700"
    >
        <!-- Dots icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" 
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 6h.01M12 12h.01M12 18h.01" />
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div 
        x-show="open"
        @click.outside="open = false"
        class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 border border-gray-200 
               dark:border-gray-700 rounded-lg shadow-lg z-50"
    >
        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
            <!-- Publish -->
            <li>
                <button 
                    id="publish-menu-item"
                    wire:click="confirmPublish({{ $selectedEventDataId ?? 'null' }})"
                    class="w-full flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                 Publish
                </button>
            </li>

            <!-- Edit -->
            <li>
                <button 
                    class="w-full flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700"
data-edit-event
                >
                 Edit
                </button>
            </li>

            <!-- Delete -->
            <li>
                <button 
                    class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-100 
                           dark:hover:bg-red-700 dark:text-red-400"
data-delete-event
                >
                 Delete
                </button>
            </li>
        </ul>
    </div>
</div>
            </div>
            <section class=" flex flex-col overflow-scroll md:flex md:flex-row  w-full justify-between  h-100 md:overflow-visible">
                <div class="w-full md:w-1/2 mx-2">
                    <flux:input id="view_event_name" label="Event Title" value="" disabled />
                    <flux:input id="view_location" label="Venue" value="" disabled />
                    <flux:textarea id="view_description" label="Description" value="" disabled />
                    <flux:input id="view_startStr" label="Start Date" value="" disabled />
                    <flux:input id="view_endStr" label="End Date" value="" disabled />
                    <flux:input id="view_status" label="Status" value="" disabled />
                </div>
                <div class="w-full md:w-1/2 h-full mx-2 overflow-scroll">
                    <h2 class="text-lg font-semibold mb-2">Album</h2>
                    <div class="mb-4">
                        <x-inputs.filepond 
                            wire:model="album" 
                            multiple 
                            allowImagePreview 
                            allowVideoPreview
                            acceptedFileTypes="['image/*', 'video/*']"
                        />
                        {{-- <p>hello: {{ $selectedEventDataId }}</p> --}}
                        <flux:button 
                            wire:click="uploadAlbum({{ $selectedEventDataId ?? 'null' }})" 
                            class="mt-2 w-full"
                            :disabled="!count($album)"
                        >
                            Upload Media
                        </flux:button>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 overflow-y-auto max-h-[300px]">
                        @foreach($eventMedia as $media)
                            <div class="relative group">
                                @if(Str::startsWith($media['type'], 'image'))
                                    <img 
                                        src="{{ asset('storage/uploads/gallery/' . basename($media['file_data'])) }}" 
                                        alt="Event media" 
                                        class="w-full h-full object-cover rounded"
                                    >
                                @elseif(Str::startsWith($media['type'], 'video'))
                                    <video 
                                        src="{{ asset('storage/uploads/gallery/' . basename($media['file_data'])) }}" 
                                        class="w-full h-full object-cover rounded"
                                        controls
                                    ></video>
                                @endif
                                
                                <!-- Delete button - visible on hover (desktop) and always on mobile -->
                                <flux:modal.trigger
                                    id="delete-media-confirm" 
                                    name="delete-media-confirm" 
                                >
                                    <button 
                                    wire:click="confirmDeleteMedia({{ $media['media_id'] }})"
                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 md:group-hover:opacity-100 lg:group-hover:opacity-100 xl:group-hover:opacity-100 sm:opacity-100"
                                    title="Delete media"
                                    >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </flux:modal.trigger>
                            </div>
                        @endforeach
                    </div>

                    <!-- Delete Confirmation Modal -->
                    <flux:modal 
                        id="delete-media-confirm" 
                        name="delete-media-confirm" 
                        class="modal-center md:w-150"
                        variant="flyout"
                        position="bottom"
                    >
                        <div class="space-y-6">
                            <div>
                                <flux:heading size="lg">Delete Media</flux:heading>
                                <flux:text class="mt-2">Are you sure you want to delete this media?</flux:text>
                            </div>
                            <div class="flex">
                                <flux:spacer />
                                <div class="flex justify-between w-full">
                                    <flux:button wire:click="modal_close('delete-media-confirm')" class="w-1/2 mx-1" variant="filled">Cancel</flux:button>
                                    <flux:button wire:click="deleteMediaConfirmed" class="w-1/2 mx-1" variant="primary">Delete</flux:button>
                                </div>
                            </div>
                        </div>
                    </flux:modal>
                </div>
            </section>

            {{-- <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                <img id="view_event_image" src="" alt="Event Cover" class="w-full h-full object-cover">
            </div> --}}
        </div>
    </flux:modal>


    {{-- Edit Event Modal --}}
    <flux:modal.trigger 
        id="edit-event-modal-trigger" 
        name="edit-event" 
        style="display: none;"
    >
        <flux:button>Edit Event</flux:button>
    </flux:modal.trigger>

    <flux:modal 
        id="edit-event" 
        name="edit-event" 
        data-modal-name="edit-event"
        class="modal-center md:w-150"
        variant="flyout"
        position="bottom"
    >
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Edit Event</flux:heading>
                <flux:text class="mt-2">Modify details for your event.</flux:text>
            </div>
            {{-- <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                <img id="edit_event_image" src="" alt="Event Cover" class="w-full h-full object-cover">
            </div> --}}
            <flux:input id="edit_event_name" label="Event Title" placeholder="Enter event title" />
            <flux:input id="edit_location" label="Venue" placeholder="Enter venue" />
            <flux:textarea id="edit_description" label="Description" placeholder="Enter description" />
            <flux:input id="edit_startStr" label="Start Date" value="" disabled />
            <flux:input id="edit_endStr" label="End Date" value="" disabled />
            <flux:input id="edit_status" label="Status" value="" disabled />
            
            <div class="flex">
                <flux:spacer />
                <div class="flex justif-between w-full">
                    <flux:button wire:click="modal_close('edit-event')" class="w-1/2 mx-1" variant="filled">Cancel</flux:button>
                    <flux:button id="save-edit-event" class="w-1/2 mx-1" variant="primary">Save Changes</flux:button>
                </div>
            </div>
        </div>
    </flux:modal>

    <flux:modal.trigger id="delete-event-modal-trigger" name="delete-event" style="display: none;">
        <flux:button>Delete Event</flux:button>
    </flux:modal.trigger>

    <flux:modal 
        id="delete-event" 
        name="delete-event" 
        data-modal-name="delete-event"
        class="modal-center md:w-150"
        variant="flyout"
        position="bottom"
    >
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete Event</flux:heading>
                <flux:text class="mt-2">Are you sure you want to delete this event?</flux:text>
            </div>
            <div class="flex">
                <flux:spacer />
                <div class="flex justify-between w-full">
                    <flux:button wire:click="modal_close('delete-event')" class="w-1/2 mx-1" variant="filled">Cancel</flux:button>
                    <flux:button id="save-delete-event" class="w-1/2 mx-1" variant="primary">Delete</flux:button>
                </div>
            </div>
        </div>
    </flux:modal>

    {{-- Publish Event Modal --}}
    <flux:modal.trigger id="publish-event-modal-trigger" name="publish-event" style="display: none;">
        <flux:button>Publish Event</flux:button>
    </flux:modal.trigger>

    <flux:modal 
        id="publish-event" 
        name="publish-event" 
        class="modal-center md:w-150"
        variant="flyout"
        position="bottom"
    >
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Publish Event</flux:heading>
                <flux:text class="mt-2">Are you sure you want to publish this event?</flux:text>
            </div>
            <flux:input wire:model="selectedEventName" label="Event Title" value="" disabled />
            <flux:input id="publish_event_id" type="hidden" />
            <div class="flex">
                <flux:spacer />
                <div class="flex justify-between w-full">
                    <flux:button wire:click="modal_close('publish-event')" class="w-1/2 mx-1" variant="filled">Cancel</flux:button>
                    <flux:button wire:click="publishEvent" class="w-1/2 mx-1" variant="primary">Confirm Publish</flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</div>