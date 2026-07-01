@extends('admin.layouts.app')

@section('title', 'Device Tracker')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="overview-wrap">
            <h2 class="title-1">Device Tracker Dashboard</h2>
            <button class="au-btn au-btn-icon au-btn--blue" onclick="refreshDevices()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row m-t-25">
    <div class="col-sm-6 col-lg-3">
        <div class="statistic__item statistic__item--primary">
            <h2 class="number">{{ $totalDevices ?? 0 }}</h2>
            <span class="desc">Total Devices</span>
            <div class="icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="statistic__item statistic__item--success">
            <h2 class="number">{{ $onlineCount ?? 0 }}</h2>
            <span class="desc">Online</span>
            <div class="icon">
                <i class="fas fa-wifi"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="statistic__item statistic__item--danger">
            <h2 class="number">{{ $offlineCount ?? 0 }}</h2>
            <span class="desc">Offline</span>
            <div class="icon">
                <i class="fas fa-wifi-slash"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="statistic__item statistic__item--info">
            <h2 class="number">{{ $activeToday ?? 0 }}</h2>
            <span class="desc">Active Today</span>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="row m-t-25">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <strong class="card-title">Filter Devices</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchDevice" 
                                       placeholder="Search by name or device ID..." 
                                       onkeyup="filterDevices()">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="statusFilter" onchange="filterDevices()">
                                <option value="all">All Status</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">&nbsp;</label>
                            <button class="btn btn-secondary form-control" onclick="resetFilters()">
                                <i class="fas fa-undo-alt"></i> Reset Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Devices Grid -->
<div class="row m-t-25" id="devicesContainer">
    @forelse($devices ?? [] as $device)
    <div class="col-xl-3 col-lg-4 col-md-6 device-item" 
         data-name="{{ strtolower($device->child_name ?? '') }}" 
         data-uid="{{ strtolower($device->device_uid) }}"
         data-status="{{ $device->is_online ? 'online' : 'offline' }}"
         data-device-id="{{ $device->id }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title mb-1">
                            {{ $device->child_name ?? 'Unnamed Device' }}
                        </h5>
                        <span class="text-muted small">{{ $device->device_uid }}</span>
                    </div>
                    <span class="badge {{ $device->is_online ? 'badge-success' : 'badge-secondary' }}">
                        <i class="fas {{ $device->is_online ? 'fa-wifi' : 'fa-wifi-slash' }}"></i>
                        {{ $device->is_online ? 'Online' : 'Offline' }}
                    </span>
                </div>
                
                <hr>
                
                <div class="row mb-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone text-primary me-1"></i>
                            <small class="text-muted">{{ $device->phone_model ?? 'N/A' }}</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fab fa-android text-success me-1"></i>
                            <small class="text-muted">v{{ $device->app_version ?? 'N/A' }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                            <small class="text-truncate">
                                @if($device->last_latitude && $device->last_longitude)
                                    {{ number_format($device->last_latitude, 4) }}, 
                                    {{ number_format($device->last_longitude, 4) }}
                                @else
                                    <span class="text-muted">No location</span>
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="far fa-clock text-warning me-1"></i>
                            <small class="text-muted">
                                @if($device->last_seen)
                                    {{ \Carbon\Carbon::parse($device->last_seen)->diffForHumans() }}
                                @else
                                    Never
                                @endif
                            </small>
                        </div>
                    </div>
                    <div class="col-6">
                        @if($device->last_battery !== null)
                        <div class="d-flex align-items-center justify-content-end">
                            <i class="fas fa-battery-{{ $device->last_battery > 75 ? 'full' : ($device->last_battery > 50 ? 'three-quarters' : ($device->last_battery > 25 ? 'half' : 'quarter')) }} 
                               {{ $device->last_battery > 20 ? 'text-success' : 'text-danger' }} me-1"></i>
                            <small>{{ $device->last_battery }}%</small>
                        </div>
                        @endif
                    </div>
                </div>
                
                @if($device->last_speed !== null)
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-tachometer-alt text-info me-1"></i>
                            <small>{{ number_format($device->last_speed, 1) }} km/h</small>
                        </div>
                    </div>
                </div>
                @endif
                
                <button class="btn btn-primary btn-sm btn-block mt-3 w-100" 
                        onclick="viewHistory({{ $device->id }})">
                    <i class="fas fa-history"></i> View Location History
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-mobile-alt fa-3x text-muted d-block mb-3"></i>
                <h5 class="text-muted">No devices registered yet</h5>
                <p class="text-muted">Devices will appear here once they register with the system.</p>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if(isset($devices) && $devices->hasPages())
<div class="row m-t-25">
    <div class="col-lg-12">
        <div class="d-flex justify-content-center">
            {{ $devices->links() }}
        </div>
    </div>
</div>
@endif

<!-- Last Updated -->
<div class="row m-t-25">
    <div class="col-12">
        <div class="text-center text-muted small" id="lastRefresh">
            <i class="far fa-clock"></i> Last updated: {{ now()->format('H:i:s') }}
        </div>
    </div>
</div>

<!-- Location History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i>
                    Location History
                    <span id="historyDeviceName" class="text-muted h6"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="historyContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading location history...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary" onclick="refreshHistory()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Device Cards */
.device-item {
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.device-item .card {
    height: 100%;
    transition: all 0.3s ease;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.device-item .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.device-item .card-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 2px;
}

.device-item .badge {
    font-size: 12px;
    padding: 5px 10px;
    border-radius: 20px;
}

.device-item .badge-success {
    background: #28a745;
    color: white;
}

.device-item .badge-secondary {
    background: #6c757d;
    color: white;
}

.device-item .btn-block {
    width: 100%;
}

.device-item hr {
    margin: 10px 0;
}

.device-item .text-truncate {
    max-width: 120px;
    display: inline-block;
}

/* Modal styles */
.modal-lg {
    max-width: 900px;
}

.table td, .table th {
    vertical-align: middle;
}

.font-monospace {
    font-family: monospace;
    font-size: 12px;
}

/* Statistic items */
.statistic__item {
    border-radius: 10px;
    padding: 20px;
    position: relative;
    min-height: 120px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.statistic__item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.statistic__item .number {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 5px;
}

.statistic__item .desc {
    font-size: 14px;
    color: #888;
    font-weight: 500;
}

.statistic__item .icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 30px;
    opacity: 0.3;
}

.statistic__item--primary .number {
    color: #4272d7;
}
.statistic__item--primary .icon {
    color: #4272d7;
}

.statistic__item--success .number {
    color: #28a745;
}
.statistic__item--success .icon {
    color: #28a745;
}

.statistic__item--danger .number {
    color: #dc3545;
}
.statistic__item--danger .icon {
    color: #dc3545;
}

.statistic__item--info .number {
    color: #17a2b8;
}
.statistic__item--info .icon {
    color: #17a2b8;
}

/* Pulse animation for online status */
.badge-success {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

/* Responsive */
@media (max-width: 768px) {
    .statistic__item {
        margin-bottom: 15px;
    }
    .device-item {
        margin-bottom: 15px;
    }
}

/* Device Card - Tile style to match your dashboard */
.device-item .card {
    background: #fff;
    border-radius: 20px;
    padding: 5px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.device-item .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.device-item .card .card-body {
    padding: 20px;
}

/* Badge styles to match your theme */
.device-item .badge {
    font-size: 11px;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.badge-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.badge-secondary {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: white;
}

/* Button styles to match your theme */
.device-item .btn-primary {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    border: none;
    border-radius: 10px;
    padding: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.device-item .btn-primary:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
}

/* Overview wrap to match your theme */
.overview-wrap {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.overview-wrap .title-1 {
    font-size: 28px;
    font-weight: 700;
    color: #333;
}

.overview-wrap .au-btn {
    padding: 10px 25px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.overview-wrap .au-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
}
</style>

@endsection

@push('scripts')
<script>
    let currentDeviceId = null;
    let currentHistoryPage = 1;

    function filterDevices() {
        const search = document.getElementById('searchDevice').value.toLowerCase();
        const status = document.getElementById('statusFilter').value;
        const items = document.querySelectorAll('.device-item');
        
        items.forEach(item => {
            const name = item.dataset.name || '';
            const uid = item.dataset.uid || '';
            const itemStatus = item.dataset.status || '';
            
            let show = true;
            
            if (search && !name.includes(search) && !uid.includes(search)) {
                show = false;
            }
            
            if (status !== 'all' && itemStatus !== status) {
                show = false;
            }
            
            item.style.display = show ? '' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchDevice').value = '';
        document.getElementById('statusFilter').value = 'all';
        filterDevices();
    }

    function refreshDevices() {
        const btn = document.querySelector('.au-btn--blue');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
        btn.disabled = true;
        location.reload();
    }

    function viewHistory(deviceId) {
        currentDeviceId = deviceId;
        currentHistoryPage = 1;
        
        const deviceItem = document.querySelector(`.device-item[data-device-id="${deviceId}"]`);
        const deviceName = deviceItem ? deviceItem.querySelector('.card-title')?.textContent || '' : '';
        document.getElementById('historyDeviceName').textContent = `- ${deviceName}`;
        
        $('#historyModal').modal('show');
        loadHistory(deviceId, 1);
    }

    function loadHistory(deviceId, page) {
        const content = document.getElementById('historyContent');
        content.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading location history...</p>
            </div>
        `;
        
        fetch(`/api/devices/${deviceId}/history?page=${page}`)
            .then(response => response.json())
            .then(data => {
                const history = data.data || data;
                const meta = data.meta || null;
                
                if (!history || history.length === 0) {
                    content.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-map-marker-alt fa-3x d-block mb-3 text-muted"></i>
                            <p class="text-muted">No location history available for this device.</p>
                        </div>
                    `;
                    return;
                }
                
                let html = `
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Time</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Battery</th>
                                    <th>Speed</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                history.forEach(record => {
                    const time = new Date(record.recorded_at || record.created_at);
                    const formattedTime = time.toLocaleString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });
                    
                    let batteryHtml = '—';
                    if (record.battery !== null && record.battery !== undefined) {
                        const badgeClass = record.battery > 50 ? 'badge-success' : 
                                         record.battery > 20 ? 'badge-warning' : 'badge-danger';
                        batteryHtml = `<span class="badge ${badgeClass}">${record.battery}%</span>`;
                    }
                    
                    let speedHtml = '—';
                    if (record.speed !== null && record.speed !== undefined) {
                        speedHtml = `${Number(record.speed).toFixed(1)} km/h`;
                    }
                    
                    html += `
                        <tr>
                            <td>${formattedTime}</td>
                            <td class="font-monospace">${Number(record.latitude).toFixed(6)}</td>
                            <td class="font-monospace">${Number(record.longitude).toFixed(6)}</td>
                            <td>${batteryHtml}</td>
                            <td>${speedHtml}</td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                `;
                
                if (meta && meta.last_page > 1) {
                    html += `
                        <div class="d-flex justify-content-center mt-3">
                            <nav>
                                <ul class="pagination">
                    `;
                    
                    if (meta.current_page > 1) {
                        html += `
                            <li class="page-item">
                                <a class="page-link" href="#" onclick="changeHistoryPage(${meta.current_page - 1}); return false;">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        `;
                    }
                    
                    for (let i = 1; i <= meta.last_page; i++) {
                        html += `
                            <li class="page-item ${i === meta.current_page ? 'active' : ''}">
                                <a class="page-link" href="#" onclick="changeHistoryPage(${i}); return false;">${i}</a>
                            </li>
                        `;
                    }
                    
                    if (meta.current_page < meta.last_page) {
                        html += `
                            <li class="page-item">
                                <a class="page-link" href="#" onclick="changeHistoryPage(${meta.current_page + 1}); return false;">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        `;
                    }
                    
                    html += `
                                </ul>
                            </nav>
                        </div>
                    `;
                }
                
                content.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                content.innerHTML = `
                    <div class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-circle fa-3x d-block mb-3"></i>
                        <p>Failed to load location history.</p>
                        <button class="btn btn-sm btn-outline-danger" onclick="loadHistory(${deviceId}, ${page})">
                            <i class="fas fa-sync-alt"></i> Retry
                        </button>
                    </div>
                `;
            });
    }

    function changeHistoryPage(page) {
        currentHistoryPage = page;
        loadHistory(currentDeviceId, page);
    }

    function refreshHistory() {
        if (currentDeviceId) {
            loadHistory(currentDeviceId, currentHistoryPage);
        }
    }

    // Auto-refresh every 30 seconds
    setInterval(() => {
        const lastRefresh = document.getElementById('lastRefresh');
        if (lastRefresh) {
            const now = new Date();
            lastRefresh.innerHTML = `<i class="far fa-clock"></i> Last updated: ${now.toLocaleTimeString()}`;
        }
    }, 30000);

    // Auto-refresh history every minute if modal is open
    let historyRefreshInterval = null;
    document.addEventListener('DOMContentLoaded', function() {
        $('#historyModal').on('shown.bs.modal', function() {
            historyRefreshInterval = setInterval(() => {
                if (currentDeviceId) {
                    loadHistory(currentDeviceId, currentHistoryPage);
                }
            }, 60000);
        });
        
        $('#historyModal').on('hidden.bs.modal', function() {
            if (historyRefreshInterval) {
                clearInterval(historyRefreshInterval);
                historyRefreshInterval = null;
            }
        });
    });
</script>
@endpush