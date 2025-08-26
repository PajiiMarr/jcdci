<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Bookings;
use Livewire\Attributes\Rule;
use Carbon\Carbon;

class PublicBookingsComponent extends Component
{
    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('required|email|max:255')]
    public $email = '';

    #[Rule('required|string|max:20')]
    public $phone = '';

    #[Rule('required|date|after:today')]
    public $event_start_date = '';
    public $event_end_date = '';

    #[Rule('required|string|max:255')]
    public $event_type = '';

    #[Rule('nullable|string|max:1000')]
    public $message = '';

    public $showSuccessMessage = false;

    public function saveBooking()
    {
        $this->validate();

        // Convert dates to Carbon instances for comparison
        $startDate = Carbon::parse($this->event_start_date);
        $endDate = Carbon::parse($this->event_end_date);
        
        // Validate that end date is not before start date
        if ($endDate->lt($startDate)) {
            $this->addError('event_end_date', 'End date cannot be before start date');
            return;
        }

        // Check for minimum booking lead time (2 weeks)
        $minBookingDate = Carbon::today()->addWeeks(2);
        if ($startDate->lt($minBookingDate)) {
            $this->addError('event_start_date', 'Bookings must be made at least 2 weeks in advance');
            return;
        }

        // Check for overlapping bookings
        $overlappingBooking = Bookings::where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('event_start_date', [$startDate, $endDate])
                    ->orWhereBetween('event_end_date', [$startDate, $endDate])
                    ->orWhere(function($query) use ($startDate, $endDate) {
                        $query->where('event_start_date', '<=', $startDate)
                            ->where('event_end_date', '>=', $endDate);
                    });
            })
            ->where('status', 'accepted') // Only check against accepted bookings
            ->exists();

        if ($overlappingBooking) {
            $this->addError('event_start_date', 'The selected dates are already booked. Please choose different dates.');
            return;
        }

        Bookings::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'event_start_date' => $this->event_start_date,
            'event_end_date' => $this->event_end_date,
            'event_type' => $this->event_type,
            'message' => $this->message,
            'status' => 'pending',
        ]);

        $this->reset(['name', 'email', 'phone', 'event_start_date', 'event_end_date', 'event_type', 'message']);
        
        // Set session flash message
        session()->flash('success', 'Booking request submitted successfully!');
        
        // Dispatch a global event for admin page refresh
        $this->dispatch('booking-saved')->to('bookings-component');
        
        // Redirect to the same page to refresh
        return redirect()->route('bookings-public');
    }

    public function render()
    {
        // Get all accepted bookings to pass to the calendar
        $bookedRanges = Bookings::where('status', 'accepted')
            ->select('event_start_date as start', 'event_end_date as end')
            ->get()
            ->toArray();

        return view('livewire.public-bookings-component', [
            'bookedRanges' => $bookedRanges
        ]);
    }
}