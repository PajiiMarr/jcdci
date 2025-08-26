import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction'; 
import multiMonthPlugin from '@fullcalendar/multimonth'
import Swiper from 'swiper';

import '@fullcalendar/daygrid/index.cjs';
import 'swiper/css';
import 'swiper/css/pagination';

document.addEventListener('livewire:navigated', () => {
    initSwiper();

    var calendarEl = document.getElementById('calendar');
    var calendar = new Calendar(calendarEl, {
        plugins: [multiMonthPlugin, interactionPlugin],
        initialView: 'multiMonthYear',
        selectMirror: true, // Add this for better mobile feedback
        longPressDelay: 50, // Reduce long press delay for mobile
        selectable: true,
        events: (window.events || []).map(event => ({
            ...event,
            allDay: true,
            // display: "background",
        })),
        select: function (info) {
            window.selectedEventRange = info;

            document.getElementById('event_name').value = '';
            document.getElementById('location').value = '';
            document.getElementById('description').value = '';
            document.getElementById('startStr').value = info.startStr;
            document.getElementById('endStr').value = info.endStr;

            document.getElementById('startStr').setAttribute('disabled', 'disabled');
            document.getElementById('endStr').setAttribute('disabled', 'disabled');

            document.getElementById('event-modal-trigger').click();
        },
        eventClick: function (info) {
            window.selectedEventData = info.event;
            window.selectedEventDataId = info.event.id;
            window.selectedEventSppStatus = info.event.extendedProps.spp_status || 'preview';
            window.selectedCommunityEngagement = info.event.extendedProps.community_engagement || 'false';

            console.log("windowclicked" + window.selectedEventSppStatus)
            
            
            document.getElementById('view-event-modal-trigger').click();
            document.getElementById('view_event_name').value = info.event.title;
            document.getElementById('view_location').value = info.event.extendedProps.location || 'N/A';
            document.getElementById('view_description').value = info.event.extendedProps.description || 'N/A';
            document.getElementById('view_startStr').value = info.event.startStr.split('T')[0];
            document.getElementById('view_endStr').value = info.event.endStr.split('T')[0];
            document.getElementById('view_status').value = info.event.extendedProps.status || 'Upcoming';

            console.log(window.selectedEventSppStatus)

            const eventImage = document.getElementById('view_event_image');
            const imageUrl = info.event.extendedProps.file_data;

            if (imageUrl) {
                eventImage.src = imageUrl;
                eventImage.style.display = 'block';
            } else {
                eventImage.style.display = 'none';
            }

            // Update publish menu item visibility immediately
            updatePublishMenuVisibility();
        },
        eventContent: function(info) {
            let bgColor;
            if (info.event.extendedProps.status === 'Upcoming') {
                bgColor = 'bg-yellow-500';
            } else if (info.event.extendedProps.status === 'Completed') {
                bgColor = 'bg-gray-500';
            } else if (info.event.extendedProps.status === 'Ongoing') {
                bgColor = 'bg-green-500';
            }

            return {
                html: `<div class="text-white rounded ${bgColor}">${info.event.title.length > 8 ? info.event.title.substring(0, 5) + '...' : info.event.title}</div>`
            };
        }
    });

    calendar.render();


    Livewire.on('eventsLoaded', (data) => {
        console.log('Events loaded:', data);
        
        // Handle different parameter formats
        let events;
        if (Array.isArray(data)) {
            events = data;
        } else if (data && Array.isArray(data.events)) {
            events = data.events;
        } else if (data && data[0] && Array.isArray(data[0])) {
            events = data[0]; // Handle when events are passed as first parameter
        } else {
            console.warn('Invalid events format received:', data);
            events = [];
        }

        const allDayEvents = events.map(event => ({
            ...event,
            allDay: true
        }));

        calendar.removeAllEvents();
        calendar.addEventSource(allDayEvents);
        calendar.refetchEvents();
    });
    
    Livewire.on('modalClosed', (modalName) => {
        if (modalName === 'view-event') {
            // Reset the modal content
            const eventImage = document.getElementById('view_event_image');
            eventImage.src = '';
            eventImage.style.display = 'none';
            
            // Clear all form fields
            document.getElementById('view_event_name').value = '';
            document.getElementById('view_location').value = '';
            document.getElementById('view_startStr').value = '';
            document.getElementById('view_endStr').value = '';
            document.getElementById('view_status').value = '';
            
            // Clear stored event data
            window.selectedEventData = null;
            window.selectedEventDataId = null;
            window.selectedEventSppStatus = null;
        }
    });

    Livewire.on('eventUpdated', (updatedEvent) => {
        if (window.selectedEventDataId === updatedEvent.id) {
            document.getElementById('view_event_name').value = updatedEvent.title;
            document.getElementById('view_location').value = updatedEvent.location || 'N/A';
            document.getElementById('view_startStr').value = updatedEvent.start.split('T')[0];
            document.getElementById('view_endStr').value = updatedEvent.end.split('T')[0];
            document.getElementById('view_status').value = updatedEvent.status || 'Upcoming';

            document.getElementById('view-event-modal-trigger').click();
        }
    });

    FilePond.parse(document.body);

    document.getElementById('save-event').addEventListener('click', function() {
        var title = document.getElementById('event_name').value;
        var location = document.getElementById('location').value;
        var description = document.getElementById('description').value;
        var performance_type = document.getElementById('performance_type').value;
        
        if (title) {
            Livewire.dispatch("addEvent", {
                data: {  // Wrap all parameters in a 'data' object
                    title: title,
                    location: location,
                    description: description,
                    performance_type: performance_type,
                    start: window.selectedEventRange.startStr,
                    end: window.selectedEventRange.endStr
                }
            });
        }
    });

    document.addEventListener('click', function (event) {
        if (event.target.closest('[data-edit-event]')) {
            const eventData = window.selectedEventData;
            console.log('Selected event data:', eventData);
    
            // document.getElementById('edit_event_image').src = eventData.extendedProps.file_data || '';
            document.getElementById('edit_event_name').value = eventData.title;
            document.getElementById('edit_location').value = eventData.extendedProps.location || 'N/A';
            document.getElementById('edit_description').value = eventData.extendedProps.description || 'N/A';
            document.getElementById('edit_startStr').value = eventData.startStr.split('T')[0];
            document.getElementById('edit_endStr').value = eventData.endStr.split('T')[0];
            document.getElementById('edit_status').value = eventData.extendedProps.status || 'Upcoming';
    
            // Store the event ID for later use
            window.selectedEventDataId = eventData.id;
    
            document.getElementById('edit-event-modal-trigger').click();
        }

        if (event.target.closest('[data-delete-event]')) {
            const eventData = window.selectedEventData;

            document.getElementById('delete-event-modal-trigger').click();
        }

        if (event.target.closest('[data-publish-event]')) {
            const eventData = window.selectedEventData;
            
            document.getElementById('publish_event_name').value = eventData.title;
            document.getElementById('publish_event_id').value = eventData.id;

            document.getElementById('publish-event-modal-trigger').click();
        }

        // Update publish menu visibility when dropdown is opened
        if (event.target.closest('[aria-label="Dropdown toggle"]')) {
            // Use setTimeout to ensure the dropdown is rendered before updating visibility
            setTimeout(() => {
                updatePublishMenuVisibility();
            }, 10);
        }
    });

    document.getElementById('save-edit-event').addEventListener('click', function () {
        var updatedTitle = document.getElementById('edit_event_name').value;
        var updatedLocation = document.getElementById('edit_location').value;
        var updatedDescription = document.getElementById('edit_description').value;
    
        if (updatedTitle) {
            Livewire.dispatch("updateEvent", {
                data: {
                    id: window.selectedEventDataId,
                    title: updatedTitle,
                    location: updatedLocation,
                    description: updatedDescription,
                    start: window.selectedEventData.startStr,
                    end: window.selectedEventData.endStr,
                }
            });
        }
    });
    

    document.getElementById('save-delete-event').addEventListener('click', function () {
        Livewire.dispatch("deleteEvent", {
            data: {
                id: window.selectedEventDataId,
            }
        });
    });

    document.getElementById('save-label-event').addEventListener('click', function () {
        Livewire.on("labelEvent", {
            data: {
                id: window.selectedEventDataId,
            }
        });
    });

    document.addEventListener('click', function(event) {
        if (event.target.id === 'confirm-publish-event' || event.target.closest('#confirm-publish-event')) {
            var eventId = document.getElementById('publish_event_id').value;
            console.log("Confirm Publish clicked, ID: " + eventId);
            
            if (eventId) {
                // Pass ID directly instead of as an object
                Livewire.dispatch("publishEvent", eventId);
            }
        }
    });



    document.getElementById('close-view-modal').addEventListener('click', function() {
        Livewire.dispatch('close-flux-modal', { name: 'view-event' });
    });

    window.addEventListener('error', (event) => {
        console.error('Global error caught:', event.error);
    });
});

document.addEventListener('click', function (e) {
    const card = e.target.closest('[data-event-card]');
    if (card) {
        openEventModal(card);
    }
});

Livewire.on('album-uploaded', () => {
    // Refresh the event data to show new media
    const eventId = window.selectedEventDataId;
    if (eventId) {
        Livewire.dispatch('loadEvents');
    }
});

function openEventModal(el) {
    const eventData = {
        id: el.getAttribute('data-id'),
        title: el.getAttribute('data-title'),
        startStr: el.getAttribute('data-start'),
        endStr: el.getAttribute('data-end'),
        sppStatus: el.getAttribute('data-spp_status'),
        extendedProps: {
            location: el.getAttribute('data-location'),
            description: el.getAttribute('data-description'),
            status: el.getAttribute('data-status'),
            file_data: el.getAttribute('data-image'),
            spp_status: el.getAttribute('data-spp_status'),
        }
    };

    // Store for other handlers
    window.selectedEventData = eventData;
    window.selectedEventDataId = eventData.id;
    console.log("spp status " + eventData.sppStatus)
    const publishMenuItem = document.getElementById('publish-menu-item');
        if (eventData.sppStatus === 'preview') {
            publishMenuItem.style.display = 'block';
        } else {
            publishMenuItem.style.display = 'none';
        }


    console.log("Selected event data:", window.selectedEventData);

    // Set the view modal values
    document.getElementById('view_event_name').value = eventData.title;
    document.getElementById('view_location').value = eventData.extendedProps.location || '';
    document.getElementById('view_description').value = eventData.extendedProps.description || '';
    document.getElementById('view_startStr').value = eventData.startStr || '';
    document.getElementById('view_endStr').value = eventData.endStr || '';
    document.getElementById('view_status').value = eventData.extendedProps.status || '';

    // Dispatch Livewire event
    Livewire.dispatch('setEventIdForAlbum', { eventId: eventData.id });

    // Open the view modal
    document.getElementById('view-event-modal-trigger').click();

    setTimeout(() => {
        updatePublishMenuVisibility();
    }, 100);
}


// Store the media ID to be deleted
let mediaToDelete = null;

function confirmDeleteMedia(mediaId) {
    mediaToDelete = mediaId;
    console.log("media to delete" + mediaToDelete);
}

// Function to update publish menu item visibility (moved outside for global access)
function updatePublishMenuVisibility() {
    // Add debug logs
    console.log('Updating publish menu visibility. Current status:', window.selectedEventSppStatus);
    
    // More robust selector
    const publishMenuItem = document.querySelector('flux:menu.item[data-publish-event]');
    const publishMenuSeparator = publishMenuItem?.closest('flux:menu')?.querySelector('flux:menu.separator');
    
    if (publishMenuItem) {
        console.log('Publish menu item found');
        
        if (window.selectedEventSppStatus === 'preview') {
            console.log('Setting publish menu to visible');
            publishMenuItem.style.display = 'block';
            publishMenuItem.removeAttribute('hidden');
            if (publishMenuSeparator) {
                publishMenuSeparator.style.display = 'block';
                publishMenuSeparator.removeAttribute('hidden');
            }
        } else {
            console.log('Hiding publish menu');
            publishMenuItem.style.display = 'none';
            publishMenuItem.setAttribute('hidden', 'true');
            if (publishMenuSeparator) {
                publishMenuSeparator.style.display = 'none';
                publishMenuSeparator.setAttribute('hidden', 'true');
            }
        }
    } else {
        console.warn('Publish menu item not found');
    }
}

let swiperInstance = null;

function initSwiper() {
    const swiperContainer = document.querySelector('.swiper-container');
    
    // Destroy existing swiper instance if it exists
    if (swiperInstance) {
        swiperInstance.destroy(true, true);
        swiperInstance = null;
    }
    
    if (swiperContainer) {
        swiperInstance = new Swiper(swiperContainer, {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            bulletActiveClass: 'swiper-pagination-bullet-active',
            bulletClass: 'swiper-pagination-bullet',
        });
    }
}

Livewire.hook('message.processed', (message, component) => {
    if (message.updateQueue.some(update => update.method === 'syncInput' && update.name === 'tab')) {
        initSwiper();
    }
});

// Add this listener to refresh the view when media is loaded
Livewire.on('event-media-loaded', () => {
    // This will ensure the view updates with the new media
});
