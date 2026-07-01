@extends('admin.app')

@section('title', 'Device Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Device Details
                    </h6>
                    <div>
                        <span class="badge {{ $device->status_badge }} rounded-pill me-2">
                            <i class="{{ $device->status_icon }} me-1"></i>
                            {{ $device->status_text }}
                        </span>
                        <a href="{{ route('admin.devices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Device Information -->
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-muted mb-3">
                                        <i class="fas fa-mobile-alt me-2"></i>Device Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Device UID</small>
                                            <p class="fw-bold mb-0">{{ $device->device_uid }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Child Name</small>
                                            <p class="fw-bold mb-0">{{ $device->child_name ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Phone Model</small>
                                            <p class="mb-0">{{ $device->phone_model ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Android Version</small>
                                            <p class="mb-0">{{ $device->android_version ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">App Version</small>
                                            <p class="mb-0">{{ $device->app_version ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">API Token</small>
                                            <p class="mb-0">
                                                <code class="bg-light p-1 rounded">{{ substr($device->api_token, 0, 20) }}...</code>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Information -->
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-muted mb-3">
                                        <i class="fas fa-chart-line me-2"></i>Status Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Status</small>
                                            <div class="d-flex align-items-center mt-1">
                                                <span class="badge {{ $device->status_badge }} rounded-pill">
                                                    <i class="{{ $device->status_icon }} me-1"></i>
                                                    {{ $device->status_text }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Last Seen</small>
                                            <p class="mb-0">
                                                <i class="far fa-clock me-1"></i>
                                                {{ $device->last_seen ? $device->last_seen->format('Y-m-d H:i:s') : 'Never' }}
                                            </p>
                                            <small class="text-muted">{{ $device->last_seen ? $device->last_seen->diffForHumans() : '' }}</small>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Last Latitude</small>
                                            <p class="mb-0">{{ $device->last_latitude ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Last Longitude</small>
                                            <p class="mb-0">{{ $device->last_longitude ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Created At</small>
                                            <p class="mb-0">{{ $device->created_at->format('Y-m-d H:i:s') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Updated At</small>
                                            <p class="mb-0">{{ $device->updated_at->format('Y-m-d H:i:s') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title text-muted mb-3">
                                        <i class="fas fa-bolt me-2"></i>Quick Actions
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-outline-info" onclick="viewOnMap()">
                                            <i class="fas fa-map-marked-alt me-1"></i> View on Map
                                        </button>
                                        <button class="btn btn-outline-success" onclick="refreshStatus({{ $device->id }})">
                                            <i class="fas fa-sync-alt me-1"></i> Refresh Status
                                        </button>
                                        <button class="btn btn-outline-primary" onclick="exportData({{ $device->id }})">
                                            <i class="fas fa-download me-1"></i> Export Data
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="copyToken()">
                                            <i class="fas fa-copy me-1"></i> Copy Token
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Location History -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-history me-2"></i>Location History
                    </h6>
                    <span class="badge bg-secondary">{{ $locations->total() }} records</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="locationTable" width="100%">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">#</th>
                                    <th class="border-0">Latitude</th>
                                    <th class="border-0">Longitude</th>
                                    <th class="border-0">Battery</th>
                                    <th class="border-0">Speed</th>
                                    <th class="border-0">Recorded At</th>
                                    <th class="border-0 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $location)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><code>{{ $location->latitude }}</code></td>
                                    <td><code>{{ $location->longitude }}</code></td>
                                    <td>
                                        @if($location->battery)
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 6px; width: 60px;">
                                                    <div class="progress-bar {{ $location->battery > 50 ? 'bg-success' : ($location->battery > 20 ? 'bg-warning' : 'bg-danger') }}" 
                                                         style="width: {{ $location->battery }}%"></div>
                                                </div>
                                                <span class="small fw-bold">{{ $location->battery }}%</span>
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $location->speed ? $location->speed . ' km/h' : 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span title="{{ $location->recorded_at->format('Y-m-d H:i:s') }}">
                                            <i class="far fa-clock me-1"></i>
                                            {{ $location->recorded_at->diffForHumans() }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="viewLocation({{ $location->latitude }}, {{ $location->longitude }})"
                                                title="View on Map">
                                            <i class="fas fa-map-marked-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-map-pin fa-3x d-block mb-2"></i>
                                            <p>No location history available</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $locations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    code {
        background: #f8f9fa;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 13px;
    }
    
    .progress {
        background-color: #e9ecef;
        border-radius: 10px;
    }
    
    .card {
        transition: all 0.2s ease;
    }
    
    .btn-group .btn {
        padding: 6px 10px;
        font-size: 13px;
    }
    
    .table > :not(caption) > * > * {
        padding: 10px 12px;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#locationTable').DataTable({
        "order": [[5, "desc"]],
        "pageLength": 25,
        "paging": false,
        "info": false,
        "searching": true,
        "language": {
            "emptyTable": "No location records found"
        }
    });
});

// View on map
function viewOnMap() {
    const lat = "{{ $device->last_latitude }}";
    const lng = "{{ $device->last_longitude }}";
    
    if (lat && lng) {
        window.open(
            `https://www.google.com/maps?q=${lat},${lng}`,
            '_blank'
        );
    } else {
        alert('No location data available');
    }
}

// View specific location
function viewLocation(lat, lng) {
    window.open(
        `https://www.google.com/maps?q=${lat},${lng}`,
        '_blank'
    );
}

// Refresh device status
function refreshStatus(deviceId) {
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';
    btn.disabled = true;
    
    // Simulate refresh - reload page
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Export data
function exportData(deviceId) {
    window.location.href = `/admin/devices/${deviceId}/export`;
}

// Copy API token
function copyToken() {
    const token = "{{ $device->api_token }}";
    navigator.clipboard.writeText(token).then(() => {
        // Show feedback
        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-warning');
        
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-warning');
        }, 2000);
    }).catch(() => {
        // Fallback for older browsers
        const input = document.createElement('input');
        input.value = token;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        alert('Token copied to clipboard!');
    });
}
</script>
@endpush