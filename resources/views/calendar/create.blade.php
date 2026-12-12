@extends('layouts.app')

@section('title', 'Create Calendar Event')

@section('content')
<div class="container-fluid calendar-page-section">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3 border-bottom">
                        <div>
                            <h2 class="mb-0 fw-bold">
                                <i class="fas fa-plus text-primary me-2"></i>Create Calendar Event
                            </h2>
                            <p class="text-muted mb-0">Add a new school activity or holiday</p>
                        </div>
                        <a href="{{ route('calendar.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Calendar
                        </a>
                    </div>

                    <form method="POST" action="{{ route('admin.calendar.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label fw-bold"><span id="event-title-label">Event Title</span> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="event_type" class="form-label fw-bold"><span id="event-type-label">Event Type</span> <span class="text-danger">*</span></label>
                                <select class="form-select @error('event_type') is-invalid @enderror"
                                        id="event_type" name="event_type" required>
                                    <option value="">Select Type</option>
                                    <option value="activity" {{ old('event_type') === 'activity' ? 'selected' : '' }}>School Activity</option>
                                    <option value="holiday" {{ old('event_type') === 'holiday' ? 'selected' : '' }}>Holiday</option>
                                    <option value="suspension" {{ old('event_type') === 'suspension' ? 'selected' : '' }}>Suspension</option>
                                </select>
                                @error('event_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="event_date" class="form-label fw-bold"><span id="event-date-label">Event Date</span> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('event_date') is-invalid @enderror"
                                   id="event_date" name="event_date" value="{{ old('event_date') }}"
                                   min="{{ date('Y-m-d') }}" required>
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                            <label for="start_time" class="form-label fw-bold">Start Time <span class="text-danger" id="start-time-required">*</span></label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror"
                                   id="start_time" name="start_time" value="{{ old('start_time') }}">
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            </div>
                            <div class="col-md-6">
                            <label for="end_time" class="form-label fw-bold">End Time <span class="text-danger" id="end-time-required">*</span></label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror"
                                   id="end_time" name="end_time" value="{{ old('end_time') }}">
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            </div>
                            <div class="col-12 form-text" id="event-time-help">Required for activities. Leave both blank for all-day holidays or suspensions.</div>
                        </div>

                        @include('calendar._branch_assignment', [
                            'defaultBranchScope' => 'all',
                            'defaultBranchIds' => [],
                        ])

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Provide details about this event...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('calendar.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Event
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .calendar-page-section {
        margin-top: 1.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('turbo:load', function() {
    // Set minimum date to today
    const dateInput = document.getElementById('event_date');
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);

    const typeInput = document.getElementById('event_type');
    const labelsByType = {
        activity: ['Activity Title', 'Activity Type', 'Activity Date'],
        holiday: ['Holiday Name', 'Holiday Type', 'Holiday Date'],
        suspension: ['Suspension Title', 'Suspension Type', 'Suspension Date']
    };

    function updateEventLabels() {
        const labels = labelsByType[typeInput.value] || ['Event Title', 'Event Type', 'Event Date'];
        document.getElementById('event-title-label').textContent = labels[0];
        document.getElementById('event-type-label').textContent = labels[1];
        document.getElementById('event-date-label').textContent = labels[2];
        const timesRequired = typeInput.value === 'activity';
        document.getElementById('start_time').required = timesRequired;
        document.getElementById('end_time').required = timesRequired;
        document.getElementById('start-time-required').classList.toggle('d-none', !timesRequired);
        document.getElementById('end-time-required').classList.toggle('d-none', !timesRequired);
    }

    typeInput.addEventListener('change', updateEventLabels);
    updateEventLabels();
});
</script>
@endpush
@endsection