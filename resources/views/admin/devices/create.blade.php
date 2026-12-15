@extends('layouts.app')

@section('title', 'Add Biometric Device')

@push('styles')
<style>
    .add-device-page { max-width: 980px; }

    .add-device-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }

    .device-registration-note {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.85rem 1rem;
        margin-bottom: 1rem;
        border: 1px solid #b9e3f1;
        border-radius: 8px;
        background: #eef9fd;
        color: #315b6b;
    }

    .device-registration-section {
        border: 1px solid #e4deed;
        border-radius: 8px;
        background: #fff;
        overflow: hidden;
    }

    .device-registration-section + .device-registration-section { margin-top: 1rem; }

    .device-registration-section-header {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #e4deed;
        background: #f8fafc;
        font-weight: 700;
    }

    .device-registration-section-body { padding: 1rem; }

    .device-registration-section .form-label {
        font-size: 0.82rem;
        font-weight: 700;
        color: #4b5563;
    }

    .device-registration-section .form-control,
    .device-registration-section .form-select {
        min-height: 42px;
    }

    .device-location-check {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.85rem 1rem;
        border: 1px solid #ded0ed;
        border-radius: 8px;
        background: #faf8fc;
    }

    .device-location-check .form-check-input { margin-top: 0.25rem; }

    .device-registration-footer {
        position: sticky;
        bottom: 0;
        z-index: 5;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin: 1.25rem -1.25rem -1.25rem;
        padding: 0.85rem 1.25rem;
        border-top: 1px solid #e4deed;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
    }

    body.dark-mode .device-registration-note {
        background: #172033;
        border-color: #36556a;
        color: #d8edf7;
    }

    body.dark-mode .device-registration-section,
    body.dark-mode .device-registration-section-header,
    body.dark-mode .device-location-check {
        background: #1e293b;
        border-color: #334155;
        color: #e2e8f0;
    }

    body.dark-mode .device-registration-section .form-label,
    body.dark-mode .device-location-check .form-check-label,
    body.dark-mode .device-location-check small { color: #e2e8f0; }

    body.dark-mode .device-registration-footer {
        background: rgba(30, 41, 59, 0.96);
        border-top-color: #334155;
    }

    @media (max-width: 767.98px) {
        .add-device-header { flex-direction: column; }
        .add-device-header .btn { width: 100%; }
        .device-registration-footer {
            position: static;
            margin: 1rem -1rem -1rem;
        }
        .device-registration-footer .btn { flex: 1 1 0; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid add-device-page">
    <div class="add-device-header mb-3">
        <div>
            <h3 class="mb-1">Add Biometric Device</h3>
            <p class="text-muted mb-0">Register the kiosk once, then download its setup file for the desktop apps.</p>
        </div>
        <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-secondary">Back to Devices</a>
    </div>

    <div class="device-registration-note" role="note">
        <i class="fas fa-circle-info mt-1"></i>
        <span>
            Only a Super Admin can register a device.
            The browser cannot read the computer MAC address or scanner serial, so enter those manually if the desktop app is unavailable.
            <span id="device-discovery-status" role="status" aria-live="polite">Checking for the local MTCGS desktop app...</span>
        </span>
        <a href="{{ asset('updates/MTCGS-Device-Discovery-Setup-1.0.1.exe') }}" class="btn btn-outline-primary btn-sm" download>
            <i class="fas fa-download me-1" aria-hidden="true"></i>Install discovery helper
        </a>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="retry-device-discovery">
            <i class="fas fa-rotate-right me-1" aria-hidden="true"></i>Retry reader detection
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.devices.store') }}" method="POST" data-device-form>
                @csrf

                <section class="device-registration-section">
                    <div class="device-registration-section-header">1. Identify the kiosk</div>
                    <div class="device-registration-section-body">
                        <div class="row g-3">
                    <div class="col-md-6">
                        <label for="device_name" class="form-label">Kiosk Name</label>
                        <input type="text" name="device_name" id="device_name" class="form-control" value="{{ old('device_name') }}" placeholder="Buhi Attendance Kiosk" required>
                    </div>
                    <div class="col-md-6">
                        <label for="branch_id" class="form-label">Branch</label>
                        <select name="branch_id" id="branch_id" class="form-select" required>
                            <option value="">Choose a branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="device_type" class="form-label">Device Type</label>
                        <select name="device_type" id="device_type" class="form-select" required>
                            <option value="biometric_scanner" {{ old('device_type', 'biometric_scanner') === 'biometric_scanner' ? 'selected' : '' }}>Biometric Scanner</option>
                            <option value="kiosk" {{ old('device_type') === 'kiosk' ? 'selected' : '' }}>Attendance Kiosk</option>
                            <option value="computer" {{ old('device_type') === 'computer' ? 'selected' : '' }}>Computer</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                        </div>
                    </div>
                </section>

                <section class="device-registration-section">
                    <div class="device-registration-section-header">
                        2. Connect the fingerprint reader
                        <small class="d-block text-muted fw-normal mt-1">Use values that match the kiosk computer and installed desktop app.</small>
                    </div>
                    <div class="device-registration-section-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="mac_address" class="form-label">Kiosk Computer MAC Address</label>
                                <input type="text" name="mac_address" id="mac_address" class="form-control" value="{{ old('mac_address') }}" placeholder="00:1A:2B:3C:4D:5E" required>
                                <small class="text-muted">Enter the MAC address from Windows network settings; browsers cannot detect it.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="laptop_mac_address" class="form-label">Kiosk Device ID</label>
                                <input type="text" name="laptop_mac_address" id="laptop_mac_address" class="form-control" value="{{ old('laptop_mac_address') }}" placeholder="Generated unique device ID" required>
                                <small class="text-muted">Generated automatically when no desktop app is detected. You can edit it if you already provisioned an ID.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="serial_number" class="form-label">Fingerprint Scanner Serial Number</label>
                                <input type="text" name="serial_number" id="serial_number" class="form-control" value="{{ old('serial_number') }}" placeholder="Serial number on the scanner" required>
                                <small class="text-muted">Enter the serial printed on the scanner; supported branch and reader IDs are filled automatically.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="reader_id" class="form-label">Physical Reader ID <span class="text-muted">(if required)</span></label>
                                <input type="text" name="reader_id" id="reader_id" class="form-control" value="{{ old('reader_id') }}" placeholder="ExpectedDpfpReaderId from app config">
                                <small class="text-muted">Required automatically for supported reader-bound scanners.</small>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="device-registration-section">
                    <div class="device-registration-section-header">3. Optional location and security</div>
                    <div class="device-registration-section-body">
                <details>
                    <summary class="fw-semibold">Optional location and security settings</summary>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label for="school_name" class="form-label">Name of School</label>
                            <input type="text" id="school_name" class="form-control" value="{{ old('school_name') }}" placeholder="Filled from the selected branch" readonly>
                            <small class="text-muted">The name follows the selected branch; coordinates show this kiosk computer's current location.</small>
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label">Kiosk Location</label>
                            <input type="text" name="location" id="location" class="form-control" value="{{ old('location', 'School') }}" placeholder="Main office">
                        </div>
                        <div class="col-md-6">
                            <label for="address" class="form-label">Branch Address</label>
                            <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" placeholder="Filled from the selected branch">
                        </div>
                        <div class="col-md-4">
                            <label for="latitude" class="form-label">Latitude</label>
                            <input type="number" step="0.0000001" name="latitude" id="latitude" class="form-control" value="{{ old('latitude') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="longitude" class="form-label">Longitude</label>
                            <input type="number" step="0.0000001" name="longitude" id="longitude" class="form-control" value="{{ old('longitude') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="radius_meters" class="form-label">Allowed Radius (meters)</label>
                            <input type="number" name="radius_meters" id="radius_meters" class="form-control" value="{{ old('radius_meters', 100) }}" min="1" max="10000">
                        </div>
                        <div class="col-12 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                            <small id="device-geolocation-status" class="text-muted" role="status" aria-live="polite">Detecting this computer's location...</small>
                            <button type="button" id="detect-device-location" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-location-crosshairs me-1"></i> Detect Current Location
                            </button>
                        </div>
                        <div class="col-12 device-location-check">
                            <input type="hidden" name="location_check_enabled" value="1">
                            <input type="checkbox" id="location_check_enabled" class="form-check-input" value="1" checked disabled>
                            <label for="location_check_enabled" class="form-check-label">Require GPS for attendance and fingerprint enrollment</label>
                            <small class="d-block text-muted">Required for every kiosk. The server verifies each signed, fresh location against this radius.</small>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Optional hardware notes">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </details>
                    </div>
                </section>

                <div class="device-registration-footer">
                    <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Register and Create Setup</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const branchSelect = document.querySelector('#branch_id');
const discoveryStatus = document.querySelector('#device-discovery-status');
const geolocationStatus = document.querySelector('#device-geolocation-status');
const latitudeInput = document.querySelector('#latitude');
const longitudeInput = document.querySelector('#longitude');
const deviceIdentifierInput = document.querySelector('#laptop_mac_address');
const scannerSerialInput = document.querySelector('#serial_number');
const readerIdInput = document.querySelector('#reader_id');
const scannerProfiles = {
    J62OE23640: { branch: 'Iriga', readerId: '70315bbe-3635-8b41-b4af-04a0bcd6e941' },
    J320E01822: { branch: 'Buhi', readerId: '8c540906-f99a-4e4f-baec-99462e3c24bc' },
};

function ensureDeviceIdentifier() {
    if (deviceIdentifierInput?.value.trim() || !window.crypto?.randomUUID) return;
    deviceIdentifierInput.value = `MTCGS-${window.crypto.randomUUID().toUpperCase()}`;
    deviceIdentifierInput.dataset.browserGenerated = 'true';
}

function applyScannerProfile() {
    const serial = (scannerSerialInput?.value || '').replace(/[^a-z0-9]/gi, '').toUpperCase();
    const profile = scannerProfiles[serial];
    if (!profile) return;

    if (readerIdInput) readerIdInput.value = profile.readerId;
    if (branchSelect && !branchSelect.value) {
        const option = Array.from(branchSelect.options).find((item) =>
            item.value && item.textContent.trim().toLowerCase().includes(profile.branch.toLowerCase())
        );
        if (option) {
            branchSelect.value = option.value;
            branchSelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}

scannerSerialInput?.addEventListener('input', applyScannerProfile);
applyScannerProfile();

function detectDeviceLocation() {
    if (!navigator.geolocation) {
        geolocationStatus.textContent = 'This browser does not support location detection.';
        return;
    }

    geolocationStatus.textContent = 'Waiting for browser location permission and a fresh GPS/network location...';
    navigator.geolocation.getCurrentPosition((position) => {
        const { latitude, longitude, accuracy } = position.coords;
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
            geolocationStatus.textContent = 'The location service returned invalid coordinates. Try again.';
            return;
        }

        if (!latitudeInput.value) latitudeInput.value = latitude.toFixed(7);
        if (!longitudeInput.value) longitudeInput.value = longitude.toFixed(7);
        geolocationStatus.textContent = `Location detected with approximately ${Math.round(accuracy)} m accuracy.`;
    }, (error) => {
        const messages = {
            1: 'Location permission is blocked. Allow location for this site in Chrome, then try again.',
            2: 'Location is unavailable. Enable Windows Location services or connect a location-capable device.',
            3: 'Location detection timed out. Check Windows Location services and try again.',
        };
        geolocationStatus.textContent = messages[error.code] || 'Unable to detect location. Check browser and Windows location permissions.';
    }, {
        enableHighAccuracy: true,
        maximumAge: 0,
        timeout: 15000,
    });
}

document.querySelector('#detect-device-location')?.addEventListener('click', detectDeviceLocation);
detectDeviceLocation();

branchSelect?.addEventListener('change', async (event) => {
    if (!event.target.value) return;
    try {
        const response = await fetch('{{ url('/admin/devices/branches') }}/' + encodeURIComponent(event.target.value), {
            headers: { Accept: 'application/json' },
        });
        const payload = await response.json();
        if (!response.ok) throw new Error(payload.message || 'Unable to load branch details.');
        if (payload.success) {
            document.querySelector('#school_name').value = payload.branch.branch_name || '';
            document.querySelector('#address').value = payload.branch.address || '';
        }
    } catch (error) {
        window.showAppToast(error.message, 'error');
    }
});

if (branchSelect?.value) {
    document.querySelector('#school_name').value = branchSelect.selectedOptions[0]?.textContent.trim() || '';
    branchSelect.dispatchEvent(new Event('change', { bubbles: true }));
}

async function discoverDevice() {
    const retryButton = document.querySelector('#retry-device-discovery');
    if (retryButton) retryButton.disabled = true;
    discoveryStatus.textContent = 'Checking the locally connected scanner and network adapter...';

    try {
        const response = await fetch('http://127.0.0.1:18942/device-discovery', {
            headers: { Accept: 'application/json' },
            signal: AbortSignal.timeout(2500),
        });
        if (!response.ok) throw new Error('The local MTCGS app is not available.');

        const device = await response.json();
        if (!device.success) throw new Error(device.message || 'The connected kiosk hardware could not be detected.');

        const values = {
            device_name: device.deviceName,
            mac_address: device.macAddress,
            laptop_mac_address: device.deviceIdentifier,
            serial_number: device.scannerSerialNumber,
            reader_id: device.readerId,
        };
        for (const [field, value] of Object.entries(values)) {
            const input = document.querySelector(`[name="${field}"]`);
            const replaceBrowserGeneratedId = field === 'laptop_mac_address'
                && input?.dataset.browserGenerated === 'true';
            if (input && value && (!input.value.trim() || replaceBrowserGeneratedId)) {
                input.value = value;
                if (field === 'laptop_mac_address') delete input.dataset.browserGenerated;
            }
        }
        ensureDeviceIdentifier();
        applyScannerProfile();

        if (branchSelect && !branchSelect.value && device.branch) {
            const branchName = device.branch.trim().toLowerCase();
            const option = Array.from(branchSelect.options).find((item) =>
                item.value && item.textContent.trim().toLowerCase().includes(branchName)
            );
            if (option) {
                branchSelect.value = option.value;
                branchSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        discoveryStatus.textContent = device.success
            ? `Detected the connected ${device.branch} scanner and its reader ID. Device details were filled automatically.`
            : `${device.message || 'The scanner is not ready.'} Any available device details were filled.`;
    } catch (error) {
        ensureDeviceIdentifier();
        applyScannerProfile();
        const details = 'Enter the computer MAC address and scanner serial manually, or start the local discovery helper and retry.';
        discoveryStatus.textContent = error.message === 'Failed to fetch' || error.message === 'The local MTCGS app is not available.'
            ? `Local discovery helper is not running. ${details}`
            : `${error.message} ${details}`;
    } finally {
        if (retryButton) retryButton.disabled = false;
    }
}

document.querySelector('#retry-device-discovery')?.addEventListener('click', discoverDevice);
discoverDevice();
</script>
@endpush
