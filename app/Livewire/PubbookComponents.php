<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Bookings;
use Livewire\Attributes\Rule;
use Livewire\Attributes\On;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class PubbookComponents extends Component
{
    #[Rule('required|string|max:255')]
    public $name = '';
    
    #[Rule('required|email|max:255')]
    public $email = '';
    
    #[Rule('required|string|max:20')]
    public $phone = '';
    
    public $event_start_date = '';
    public $event_end_date = '';
    
    #[Rule('required|string|max:255')]
    public $event_type = '';
    
    #[Rule('nullable|string|max:1000')]
    public $message = '';
    
    public $showModal = false;
    
    public function rules()
    {
        $minStartDate = Carbon::today()->addDays(14)->toDateString();
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'event_start_date' => 'required|date|after_or_equal:' . $minStartDate,
            'event_end_date' => 'required|date|after_or_equal:event_start_date',
            'event_type' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
        ];
    }
 #[On('openBookingModal')]
public function openModal(array $params = [])
{
    // $this->modal("booking")->show();
    $this->modal('booking')->show();
    $this->event_start_date = $params['startDate'];
    $this->event_end_date = $params['endDate'] ?? $params['startDate'];
    $this->showModal = true;
    
    Log::info('Modal opened with dates:', [
        'start' => $this->event_start_date,
        'end' => $this->event_end_date
    ]);
}
    
    public function closeModal()
    {
        Log::info('Closing modal');
        $this->showModal = false;
        $this->resetErrorBag();
    }
    
    public function saveBooking()
    {
        Log::info('saveBooking method called');
        Log::info('Form data before validation:', [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'event_start_date' => $this->event_start_date,
            'event_end_date' => $this->event_end_date,
            'event_type' => $this->event_type,
            'message' => $this->message,
        ]);
        
        try {
            // Add debugging before validation
            $this->validate();
            Log::info('Validation passed');
            
            // Check if dates conflict with existing accepted bookings
            $conflictingBooking = Bookings::where('request_status', 'accepted')
                ->where(function ($query) {
                    $query->whereBetween('event_start_date', [$this->event_start_date, $this->event_end_date])
                          ->orWhereBetween('event_end_date', [$this->event_start_date, $this->event_end_date])
                          ->orWhere(function ($subQuery) {
                              $subQuery->where('event_start_date', '<=', $this->event_start_date)
                                       ->where('event_end_date', '>=', $this->event_end_date);
                          });
                })
                ->exists();
                
            if ($conflictingBooking) {
                Log::info('Conflicting booking found');
                $this->addError('event_start_date', 'Selected dates conflict with existing bookings.');
                return;
            }
            
            Log::info('About to create booking');
            
            // Create the booking
            $booking = Bookings::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'event_start_date' => $this->event_start_date,
                'event_end_date' => $this->event_end_date,
                'event_type' => $this->event_type,
                'message' => $this->message,
                'request_status' => 'pending',
            ]);
            
            Log::info('Booking created successfully:', ['id' => $booking->id]);
            
            // Reset form fields
            $this->reset(['name', 'email', 'phone', 'event_start_date', 'event_end_date', 'event_type', 'message']);
            
            // Close modal
            $this->showModal = false;
            
            // Flash success message
            session()->flash('success', 'Booking request submitted successfully!');
            
            // Dispatch event to refresh calendar
            $this->dispatch('bookingSaved');
            
            Log::info('Booking process completed successfully');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', $e->errors());
            // Re-throw validation exceptions so they show in the UI
            throw $e;
        } catch (\Exception $e) {
            Log::error('Booking save failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_data' => [
                    'name' => $this->name,
                    'email' => $this->email,
                    'event_start_date' => $this->event_start_date,
                    'event_end_date' => $this->event_end_date,
                ]
            ]);
            
            session()->flash('error', 'Failed to submit booking request. Please try again.');
            $this->addError('general', 'Something went wrong. Please try again.');
        }
    }
    
    public function render()
    {
        $bookings = Bookings::orderBy('created_at', 'desc')->get();
        return view('livewire.public-bookings-component', [
            'bookings' => $bookings
        ]);
    }
}