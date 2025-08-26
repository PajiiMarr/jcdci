import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';

document.addEventListener('DOMContentLoaded', function() {
    let bookedRanges = window.bookedRanges || [];
    var calendarEl = document.getElementById('public-bookings-calendar');

    // Helper function to check if a date is available for booking
    function isDateAvailable(date) {
        const checkDate = new Date(date);
        checkDate.setHours(0, 0, 0, 0);
        
        // Calculate earliest allowed booking date (2 weeks from today)
        const earliestAllowed = new Date();
        earliestAllowed.setHours(0, 0, 0, 0);
        earliestAllowed.setDate(earliestAllowed.getDate() + 14);

        // Block if before earliest allowed date
        if (checkDate < earliestAllowed) return false;

        // Block if overlaps with accepted bookings
        return !bookedRanges.some(range => {
            const bookedStart = new Date(range.start);
            bookedStart.setHours(0, 0, 0, 0);
            const bookedEnd = new Date(range.end);
            bookedEnd.setHours(0, 0, 0, 0);
            return (checkDate >= bookedStart && checkDate <= bookedEnd);
        });
    }

    var calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        selectable: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth'
        },
        dateClick: function(info) {
            // Check if the clicked date is available before opening modal
            if (!isDateAvailable(info.date)) {
                console.log('Date not available:', info.dateStr);
                return; // Don't open modal for blocked dates
            }

            console.log('Opening modal for date:', info.dateStr);
            
            // Use Livewire to open modal with selected dates
            if (typeof Livewire !== 'undefined') {
                // Use this format:
                Livewire.on('openBookingModal', { 
                    startDate: info.dateStr, 
                    endDate: info.dateStr 
                });
            } else {
                console.error('Livewire not found');
            }
        },
        height: 'auto',
        events: bookedRanges.map(range => ({
            start: range.start,
            end: range.end,
            display: 'background',
            backgroundColor: '#ff0000',
            overlap: false
        })),
        selectAllow: function(selectInfo) {
            const start = selectInfo.start;
            const end = selectInfo.end;

            // Calculate earliest allowed booking date (2 weeks from today)
            const earliestAllowed = new Date();
            earliestAllowed.setHours(0, 0, 0, 0);
            earliestAllowed.setDate(earliestAllowed.getDate() + 14);

            // Block if before earliest allowed date
            if (start < earliestAllowed) return false;

            // Block if overlaps with accepted bookings
            return !bookedRanges.some(range => {
                const bookedStart = new Date(range.start);
                const bookedEnd = new Date(range.end);
                return (start < bookedEnd && end > bookedStart);
            });
        },
        select: function(info) {
            // Additional check to ensure selection is valid
            if (!isDateAvailable(info.start)) {
                console.log('Selected date range not available');
                return; // Don't open modal for blocked dates
            }

            let endDate = new Date(info.endStr);
            endDate.setDate(endDate.getDate() - 1);
            const endDateStr = endDate.toISOString().slice(0, 10);

            console.log('Opening modal for date range:', info.startStr, 'to', endDateStr);

            // Use Livewire to open modal with selected date range
            if (typeof Livewire !== 'undefined') {
                                // For date ranges
                Livewire.on('openBookingModal', { 
                    startDate: info.startStr, 
                    endDate: info.endDateStr 
                });
            } else {
                console.error('Livewire not found');
            }
        },
        dayCellDidMount: function(info) {
            const cellDate = new Date(info.date);
            cellDate.setHours(0, 0, 0, 0);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const earliestAllowed = new Date(today);
            earliestAllowed.setDate(today.getDate() + 14);

            const dayNumberEl = info.el.querySelector('.fc-daygrid-day-number');

            // Base cell styling
            info.el.classList.add(
                'transition-all', 
                'duration-200', 
                'ease-in-out',
                'dark:bg-[#1a1a1a]',
                'bg-white'
            );

            // Disable past days and days before earliest allowed booking
            if (cellDate < earliestAllowed) {
                info.el.classList.add(
                    'bg-gray-100', 
                    'dark:bg-gray-900', 
                    'cursor-not-allowed',
                    'opacity-50'
                );
                if (dayNumberEl) dayNumberEl.classList.add(
                    'text-gray-400', 
                    'dark:text-gray-600'
                );
                return;
            }

            // Check if booked
            let isBooked = bookedRanges.some(range => {
                const startDate = new Date(range.start);
                startDate.setHours(0, 0, 0, 0);
                const endDate = new Date(range.end);
                endDate.setHours(0, 0, 0, 0);
                return (cellDate >= startDate && cellDate <= endDate);
            });

            if (isBooked) {
                info.el.classList.add(
                    'bg-red-100', 
                    'dark:bg-red-900/30', 
                    'cursor-not-allowed', 
                    'opacity-75'
                );
                if (dayNumberEl) dayNumberEl.classList.add(
                    'text-red-500', 
                    'dark:text-red-300'
                );
            } else {
                info.el.classList.add(
                    'hover:bg-yellow-50', 
                    'dark:hover:bg-yellow-900/20', 
                    'cursor-pointer'
                );
            }
        },
        viewClassNames: function(view) {
            return [
                'dark:bg-[#121212]',
                'dark:text-gray-200',
                'text-gray-900'
            ];
        }
    });

    calendar.render();

    // Listen for successful booking to refresh calendar
    if (typeof Livewire !== 'undefined') {
        Livewire.on('bookingSaved', () => {
            console.log('Booking saved, refreshing page...');
            // Refresh the page to update booked ranges
            location.reload();
        });
    }
});