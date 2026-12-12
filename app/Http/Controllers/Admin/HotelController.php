<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Services\RoomAvailability;
use Carbon\Carbon;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with(['rooms' => fn ($q) => $q->where('status', true)->with('roomType')])
            ->latest()->paginate(10);

        // Har hotel me aaj konsa room liya hua, konsa khaali
        $rooms = $hotels->getCollection()->flatMap(fn ($hotel) => $hotel->rooms);
        $todayAvailability = app(RoomAvailability::class)->forRooms(
            $rooms, Carbon::today(), Carbon::tomorrow()
        );

        return view('admin.hotels.index', compact('hotels', 'todayAvailability'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_name' => 'required|max:255',
            'location' => 'required',
            'city' => 'required',
            'description' => 'required',
            'starting_price' => 'required|numeric',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $image = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = strtolower($file->getClientOriginalExtension());
            $image = time().'_'.Str::uuid().'.'.$extension;
            File::ensureDirectoryExists(public_path('uploads/hotels'));
            $file->move(public_path('uploads/hotels'), $image);
        }

        Hotel::create([
            'hotel_name' => $request->hotel_name,
            'slug' => Str::slug($request->hotel_name),
            'location' => $request->location,
            'city' => $request->city,
            'state' => 'Uttarakhand',
            'description' => $request->description,
            'thumbnail' => $image,
            'starting_price' => $request->starting_price,
            'rating' => 5,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel Added Successfully.');
    }

    public function edit(Hotel $hotel)
    {
        $hotel->load(['rooms' => fn ($q) => $q->with('roomType')->orderBy('price_per_night')]);
        $todayAvailability = app(RoomAvailability::class)->forRooms(
            $hotel->rooms->where('status', true), Carbon::today(), Carbon::tomorrow()
        );

        return view('admin.hotels.edit', compact('hotel', 'todayAvailability'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'hotel_name' => 'required|max:255',
            'location' => 'required',
            'city' => 'required',
            'description' => 'required',
            'starting_price' => 'required|numeric',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $image = $hotel->thumbnail;

        if ($request->hasFile('thumbnail')) {

            if ($hotel->thumbnail && File::exists(public_path('uploads/hotels/'.$hotel->thumbnail))) {

                File::delete(public_path('uploads/hotels/'.$hotel->thumbnail));

            }

            $file = $request->file('thumbnail');
            $extension = strtolower($file->getClientOriginalExtension());
            $image = time().'_'.Str::uuid().'.'.$extension;
            File::ensureDirectoryExists(public_path('uploads/hotels'));
            $file->move(public_path('uploads/hotels'), $image);
        }

        $hotel->update([
            'hotel_name' => $request->hotel_name,
            'slug' => Str::slug($request->hotel_name),
            'location' => $request->location,
            'city' => $request->city,
            'description' => $request->description,
            'thumbnail' => $image,
            'starting_price' => $request->starting_price,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel Updated Successfully.');
    }

    public function destroy(Hotel $hotel)
    {
        if (Booking::query()->where('item_type', 'hotel')->where('item_id', $hotel->id)->exists()) {
            return back()->withErrors([
                'hotel' => 'This hotel has booking history and cannot be deleted. Disable it instead.',
            ]);
        }

        if ($hotel->thumbnail && File::exists(public_path('uploads/hotels/'.$hotel->thumbnail))) {

            File::delete(public_path('uploads/hotels/'.$hotel->thumbnail));
        }

        $hotel->delete();

        return redirect()->back()
            ->with('success', 'Hotel Deleted Successfully.');
    }

    public function show(Hotel $hotel)
{
    return view('admin.hotels.show', compact('hotel'));
}
}
