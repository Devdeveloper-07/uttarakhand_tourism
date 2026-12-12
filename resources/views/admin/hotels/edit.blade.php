@extends('layouts.admin')

@section('title', 'Edit Hotel')

@section('content')

<div class="dashboard-container">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="page-title">Edit Hotel</h2>
            <p class="page-subtitle">Update hotel details for {{ $hotel->hotel_name }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.hotels.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Hotels
            </a>
        </div>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-modern alert-danger alert-dismissible fade show" role="alert">
            <div class="alert-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
            <div class="alert-content">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form Card -->
    <div class="content-card">
        <div class="card-header-custom">
            <h5><i class="fa-solid fa-pen-to-square"></i> Edit Hotel Information</h5>
            <span class="text-muted small">Hotel ID: <strong>#{{ $hotel->id }}</strong></span>
        </div>

        <div class="card-body-custom">
            <form action="{{ route('admin.hotels.update', $hotel->id) }}" method="POST" enctype="multipart/form-data" class="modern-form">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Hotel Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-signature text-primary"></i> Hotel Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="hotel_name" class="form-control modern-input" value="{{ old('hotel_name', $hotel->hotel_name) }}" placeholder="Enter hotel name" required>
                            <small class="form-hint">e.g. Hotel Grand Himalaya</small>
                        </div>
                    </div>

                    <!-- City -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-city text-primary"></i> City <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="city" class="form-control modern-input" value="{{ old('city', $hotel->city) }}" placeholder="Enter city name" required>
                            <small class="form-hint">e.g. Nainital, Mussoorie</small>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-location-dot text-primary"></i> Location <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="location" class="form-control modern-input" value="{{ old('location', $hotel->location) }}" placeholder="Enter detailed location" required>
                            <small class="form-hint">Full address or landmark</small>
                        </div>
                    </div>

                    <!-- Starting Price -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-indian-rupee-sign text-primary"></i> Starting Price <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text modern-input-group">₹</span>
                                <input type="number" name="starting_price" class="form-control modern-input" value="{{ old('starting_price', $hotel->starting_price) }}" placeholder="Enter price per night" required>
                            </div>
                            <small class="form-hint">Price per night in INR</small>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-align-left text-primary"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" rows="5" class="form-control modern-input" placeholder="Describe the hotel, amenities, and unique features..." required>{{ old('description', $hotel->description) }}</textarea>
                            <small class="form-hint">Minimum 50 characters recommended</small>
                        </div>
                    </div>

                    <!-- Current Image -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-image text-primary"></i> Current Image
                            </label>
                            <div class="current-image-preview">
                                @if($hotel->thumbnail)
                                    <img src="{{ asset('uploads/hotels/'.$hotel->thumbnail) }}" alt="{{ $hotel->hotel_name }}">
                                    <div class="image-overlay">
                                        <span><i class="fa-solid fa-check-circle"></i> Current Image</span>
                                    </div>
                                @else
                                    <div class="no-image">
                                        <i class="fa-solid fa-image"></i>
                                        <span>No Image Available</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- New Image -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-cloud-arrow-up text-primary"></i> Replace Image
                            </label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="thumbnail" class="form-control modern-input file-input" id="hotelThumbnail" accept="image/*">
                                <div class="file-upload-preview" id="thumbnailPreview">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span>Click to upload new image</span>
                                    <small>Or drag & drop here. PNG, JPG up to 5MB</small>
                                </div>
                            </div>
                            <small class="form-hint">Leave empty to keep current image</small>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-toggle-on text-primary"></i> Status <span class="text-danger">*</span>
                            </label>
                            <div class="status-toggle-group">
                                <div class="form-check form-check-inline status-option">
                                    <input class="form-check-input" type="radio" name="status" id="statusActive" value="1" {{ $hotel->status ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusActive">
                                        <span class="status-indicator active"></span>
                                        Active
                                    </label>
                                </div>
                                <div class="form-check form-check-inline status-option">
                                    <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0" {{ !$hotel->status ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusInactive">
                                        <span class="status-indicator inactive"></span>
                                        Inactive
                                    </label>
                                </div>
                            </div>
                            <small class="form-hint">Active hotels will be visible to users</small>
                        </div>
                    </div>

                    <!-- Last Updated -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-clock text-primary"></i> Last Updated
                            </label>
                            <div class="info-box">
                                <i class="fa-solid fa-calendar-check"></i>
                                <span>{{ $hotel->updated_at ? $hotel->updated_at->format('M d, Y h:i A') : 'Not updated yet' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions mt-4 pt-4 border-top">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.hotels.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-xmark"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-check"></i> Update Hotel
                        </button>
                    </div>
                </div>
            </form>
        {{-- Is hotel ke rooms: konsa liya hua, konsa khaali (aaj) --}}
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="fa-solid fa-bed"></i> Rooms in this hotel — aaj ki sthiti</strong>
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-sm btn-outline-primary">+ Add room</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Room</th><th>Type</th><th>Numbers</th><th>Total</th>
                            <th>Liye hue (aaj)</th><th>Khaali (aaj)</th><th>Price/night</th>
                            <th>Status</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hotel->rooms as $room)
                            @php $roomToday = $todayAvailability[$room->id] ?? null; @endphp
                            <tr>
                                <td><strong>{{ $room->room_name }}</strong>
                                    <div class="small text-muted">Sleeps {{ $room->capacity }}</div></td>
                                <td>{{ $room->roomType?->name ?? '—' }}</td>
                                <td>{{ $room->room_number ?: '—' }}</td>
                                <td>{{ $room->total_rooms }}</td>
                                <td>{{ $roomToday ? $room->total_rooms - $roomToday['available'] : 0 }}</td>
                                <td><strong>{{ $roomToday['available'] ?? $room->total_rooms }}</strong></td>
                                <td>₹{{ number_format((float) $room->price_per_night, 0) }}</td>
                                <td>{{ $room->status ? 'Available' : 'Unavailable' }}</td>
                                <td><a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-muted">Is hotel me abhi rooms add nahi hue. Add room se room type, total rooms aur price add karein.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    // File upload preview
    document.getElementById('hotelThumbnail').addEventListener('change', function(e) {
        const preview = document.getElementById('thumbnailPreview');
        const file = e.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 100%; max-height: 200px; border-radius: 8px;">';
                preview.classList.add('has-preview');
            }
            reader.readAsDataURL(file);
        }
    });

    // Drag and drop
    const dropZone = document.getElementById('thumbnailPreview');

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');

        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            document.getElementById('hotelThumbnail').files = e.dataTransfer.files;
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 100%; max-height: 200px; border-radius: 8px;">';
                preview.classList.add('has-preview');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
