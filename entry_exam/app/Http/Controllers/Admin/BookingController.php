<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Hotel;

class BookingController extends Controller
{
    public function __construct(
        protected Hotel $hotelModel,
    ){}
    /**
     * Display booking search form and results.
     */
    public function index(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'LIKE', '%' . $request->input('customer_name') . '%');
        }

        if ($request->filled('customer_contact')) {
            $query->where('customer_contact', 'LIKE', '%' . $request->input('customer_contact') . '%');
        }

        if ($request->filled('checkin_from')) {
            $query->where('checkin_time', '>=', $request->input('checkin_from'));
        }
        if ($request->filled('checkin_to')) {
            $query->where('checkin_time', '<=', $request->input('checkin_to'));
        }

        if ($request->filled('checkout_from')) {
            $query->where('checkout_time', '>=', $request->input('checkout_from'));
        }
        if ($request->filled('checkout_to')) {
            $query->where('checkout_time', '<=', $request->input('checkout_to'));
        }

        $bookings = $query->orderBy('checkin_time', 'desc')->paginate(20)->withQueryString();

        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        $hotels = $this->hotelModel->all();

        return view('admin.booking.create', compact('hotels'));
    }

    /**
     * Store a newly created booking in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,hotel_id',
            'customer_name' => 'required|string|max:255',
            'customer_contact' => 'required|string|max:255',
            'checkin_time' => 'required|date_format:Y-m-d\TH:i',
            'checkout_time' => 'required|date_format:Y-m-d\TH:i|after:checkin_time',
        ]);

        // Convert datetime-local format to MySQL datetime format
        $validated['checkin_time'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['checkin_time'])->format('Y-m-d H:i:s');
        $validated['checkout_time'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['checkout_time'])->format('Y-m-d H:i:s');

        Booking::create($validated);

        return redirect()->route('admin.hotel.bookings')->with('success', '予約を作成しました');
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $hotels = $this->hotelModel->all();

        return view('admin.booking.edit', compact('booking', 'hotels'));
    }

    /**
     * Update the specified booking in database.
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,hotel_id',
            'customer_name' => 'required|string|max:255',
            'customer_contact' => 'required|string|max:255',
            'checkin_time' => 'required|date_format:Y-m-d\TH:i',
            'checkout_time' => 'required|date_format:Y-m-d\TH:i|after:checkin_time',
        ]);

        // Convert datetime-local format to MySQL datetime format
        $validated['checkin_time'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['checkin_time'])->format('Y-m-d H:i:s');
        $validated['checkout_time'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['checkout_time'])->format('Y-m-d H:i:s');

        $booking->update($validated);

        return redirect()->route('admin.hotel.bookings')->with('success', '予約を更新しました');
    }

    /**
     * Delete the specified booking from database.
     */
    public function delete($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.hotel.bookings')->with('success', '予約を削除しました');
    }
}
