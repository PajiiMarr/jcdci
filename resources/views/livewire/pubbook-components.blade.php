@php
    $isMobile = request()->header('User-Agent') && preg_match('/Mobile|Android|iPhone|iPad/', request()->header('User-Agent'));
    // use Illuminate\Support\Str;
    $bookedRanges = \App\Models\Bookings::where('request_status', 'accepted')->get()->map(function($b) {
        return [
            'start' => $b->event_start_date,
            'end'   => $b->event_end_date
        ];
    });
    // Pass it to JS
    echo "<script>window.bookedRanges = " . json_encode($bookedRanges) . ";</script>";
@endphp

<div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 border">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 ">
            
            <!-- Debug Info (remove in production) -->
            @if(config('app.debug'))
            <div class="lg:col-span-12 mb-4 p-4 bg-gray-800 text-white text-xs">
                <strong>Debug Info:</strong><br>
                Show Modal: {{ $showModal ? 'true' : 'false' }}<br>
                Name: {{ $name }}<br>
                Email: {{ $email }}<br>
                Phone: {{ $phone }}<br>
                Event Type: {{ $event_type }}<br>
                Start Date: {{ $event_start_date }}<br>
                End Date: {{ $event_end_date }}<br>
                Message: {{ $message }}<br>
            </div>
            @endif
            
            <flux:modal
                name="booking"
                class="w-full md:w-123"
                :variant="$isMobile ? 'flyout' : null"
                :position="$isMobile ? 'bottom' : null"
            >
                <div class="overflow-y-auto">
                    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <!-- Background overlay -->
                        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
                        
                        <!-- Modal content -->
                        <div class="inline-block align-bottom bg-[#121212] rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-red-900/30 relative z-50">
                            <div class="p-6 sm:p-8">
                                <!-- Close button -->
                                <button type="button" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors z-10" wire:click="closeModal">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                
                                <h2 class="text-xl sm:text-2xl text-white font-extrabold mb-6 relative pl-6 ml-4 sm:ml-10 before:content-['|'] before:absolute before:left-0 before:text-[#EAB308] before:text-2xl sm:before:text-3xl">
                                    BOOK A PERFORMANCE
                                </h2>
                                
                                <!-- Test Button for debugging -->
                                @if(config('app.debug'))
                                <button type="button" wire:click="saveBooking" class="mb-4 px-4 py-2 bg-red-600 text-white text-sm">
                                    Test Save (Debug Only)
                                </button>
                                @endif
                                
                                <!-- Livewire Form -->
                                <form wire:submit.prevent="saveBooking">
                                    <div class="space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label for="name" class="block text-yellow-400 dark:text-yellow-300 mb-1">Name</label>
                                                <input 
                                                    type="text"
                                                    id="name" 
                                                    wire:model="name" 
                                                    placeholder="Full name"
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none"
                                                />
                                                @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="email" class="block text-yellow-400 dark:text-yellow-300 mb-1">Email</label>
                                                <input 
                                                    type="email"
                                                    id="email" 
                                                    wire:model="email" 
                                                    placeholder="example@example.com"
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none"
                                                />
                                                @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="phone" class="block text-yellow-400 dark:text-yellow-300 mb-1">Phone</label>
                                                <input 
                                                    type="tel"
                                                    id="phone" 
                                                    wire:model="phone" 
                                                    placeholder="Phone number"
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none"
                                                />
                                                @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="event_type" class="block text-yellow-400 dark:text-yellow-300 mb-1">Event Type</label>
                                                <input 
                                                    type="text"
                                                    id="event_type" 
                                                    wire:model="event_type" 
                                                    placeholder="Type of event"
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none"
                                                />
                                                @error('event_type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="event_start_date" class="block text-yellow-400 dark:text-yellow-300 mb-1">Start Date</label>
                                                <input 
                                                    type="date" 
                                                    id="event_start_date" 
                                                    wire:model="event_start_date" 
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none [&::-webkit-calendar-picker-indicator]:invert [&::-webkit-calendar-picker-indicator]:brightness-0 [&::-webkit-calendar-picker-indicator]:opacity-50"
                                                />
                                                @error('event_start_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="event_end_date" class="block text-yellow-400 dark:text-yellow-300 mb-1">End Date</label>
                                                <input 
                                                    type="date" 
                                                    id="event_end_date" 
                                                    wire:model="event_end_date" 
                                                    class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none [&::-webkit-calendar-picker-indicator]:invert [&::-webkit-calendar-picker-indicator]:brightness-0 [&::-webkit-calendar-picker-indicator]:opacity-50"
                                                />
                                                @error('event_end_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="message" class="block text-yellow-400 dark:text-yellow-300 mb-1">Additional Details</label>
                                            <textarea 
                                                id="message" 
                                                wire:model="message" 
                                                placeholder="Any specific requirements or details about your event"
                                                rows="4"
                                                class="w-full px-3 py-2 bg-[#1a1a1a] border border-red-900/30 text-white placeholder-gray-500 rounded-md focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none resize-vertical"
                                            ></textarea>
                                            @error('message') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                        </div>
                                        
                                        @if(session()->has('error'))
                                            <div class="text-red-400 text-sm">{{ session('error') }}</div>
                                        @endif
                                        
                                        @error('general') 
                                            <div class="text-red-400 text-sm">{{ $message }}</div> 
                                        @enderror
                                        
                                        <div class="flex justify-end w-full pt-4">
                                            <button 
                                                type="submit"
                                                class="w-full px-6 py-3 bg-yellow-600 hover:bg-yellow-500 text-black font-semibold rounded-md transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 focus:ring-offset-[#121212] disabled:opacity-50 disabled:cursor-not-allowed"
                                                wire:loading.attr="disabled"
                                            >
                                                <span wire:loading.remove>Submit Booking</span>
                                                <span wire:loading>Submitting...</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </flux:modal>
            
            <!-- Test button to open modal (for debugging) -->
            @if(config('app.debug'))
            <div class="lg:col-span-5">
                <button wire:click="openModal" class="mb-4 px-4 py-2 bg-blue-600 text-white">
                    Test Open Modal
                </button>
            </div>
            @endif
            
            <!-- Right Column: Calendar -->
            <div class="lg:col-span-7 w-full flex justify-center">
                <div class="bg-[#121212] p-6 sm:p-8 rounded-xl shadow-xl border border-red-900/30 w-full max-w-4xl">
                    <h2 class="text-xl sm:text-2xl text-white font-extrabold mb-6 relative pl-6 ml-4 sm:ml-10 before:content-['|'] before:absolute before:left-0 before:text-[#EAB308] before:text-2xl sm:before:text-3xl">
                        AVAILABLE DATES
                    </h2>
                    <div id="public-bookings-calendar" class="mt-4 w-full mx-auto"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success Message Toast -->
    @if(session()->has('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-md shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif
    
    @push('scripts')
        @vite('resources/js/fullcalendar.js')
    @endpush
</div>