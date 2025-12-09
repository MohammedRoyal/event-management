<div class="row g-3 mb-3">
     @if ($mode === 'edit')
            <input type="hidden" name="id" value="{{ $event->id }}">
        @endif
                        
                        <div class="col-md-6">
                            <label for="event-name" class="form-label fw-bold">Event Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="event-name" name="event_title" placeholder="e.g., Q1 Strategy Session" required value="{{ $mode === 'edit' ? $event->event_title : old('event_title') }}">
                            @error('event_title')
                                <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="event-date" class="form-label fw-bold">Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control"  id="event-date" name="event_date" required value="{{ $mode === 'edit' ? str_replace(' ', 'T', $event->event_date) : old('event_date') }}">
                            @error('event_date')
                                <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="event-location" class="form-label fw-bold">Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="event-location" name="event_location" placeholder="e.g., Conference Room B, Zoom" required value="{{ $mode === 'edit' ? $event->event_location : old('event_location') }}">
                            @error('event_location')
                                <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="event-seat" class="form-label fw-bold">Seat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="event-seat" name="event_seat" placeholder="e.g., 50,100" required   value="{{ $mode === 'edit' ? $event->event_seat : old('event_seat') }}">
                            @error('event_seat')
                                <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="event-image" class="form-label fw-bold">Event Banner Image</label>
                        <input class="form-control" type="file" id="event-image" name="event_image" accept="image/*">
                        <small class="form-text text-muted">Upload an attractive image for your event (max 2MB)(JPG, PNG).</small>
                        @if ($mode === 'edit' && $event->event_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $event->event_image) }}" alt="Event Image" width="150" height="150">
                            </div>
                        @endif
                        @error('event_image')
                                <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="event-description" class="form-label fw-bold">Detailed Description</label>
                        <textarea class="form-control" id="event-description" name="event_description" rows="5" placeholder="Provide a summary, agenda, or key details for attendees.">{{ $mode === 'edit' ? $event->event_description : old('event_description') }}</textarea>
                        @error('event_description')
                                <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-create btn-lg text-white px-5 shadow">
                            <i class="bi bi-save me-2"></i> Save Event
                        </button>
                     </div>
