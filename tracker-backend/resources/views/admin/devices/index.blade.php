@extends('admin.layouts.app')

@section('title', 'Devices Management')

@push('styles')
    <!-- Google Material Icons + Font Awesome -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards',
                        'slide-in-right': 'slideInRight 0.3s ease-out forwards',
                        'pulse-slow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'gradient-shift': 'gradientShift 3s ease infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        gradientShift: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        }
                    },
                    backgroundSize: {
                        '300%': '300%',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom base styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        /* Gradient text utility */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Gradient background */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        /* Card hover effect - premium */
        .card-premium {
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(102, 126, 234, 0.08);
        }
        
        .card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.15);
            border-color: rgba(102, 126, 234, 0.2);
        }
        
        /* Modern gradient button */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-size: 200% auto;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px -8px rgba(102, 126, 234, 0.4);
            background-position: right center;
        }
        
        .btn-gradient:active {
            transform: translateY(0px);
        }
        
        /* Status badge animations */
        .status-online {
            animation: pulse-online 2s ease-in-out infinite;
        }
        
        @keyframes pulse-online {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        
        /* Avatar styles */
        .avatar-sm {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .avatar-initial {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            border-radius: 50%;
        }
        
        /* Table styles */
        .table-modern th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            color: #6b7280;
        }
        
        .table-modern td {
            padding: 14px 16px;
            vertical-align: middle;
        }
        
        .table-modern tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .table-modern tbody tr:hover {
            background-color: #f9fafb;
        }
        
        /* Status badge */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        /* Toast animation */
        .toast-slide {
            animation: slideInRight 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
        }
        
        /* Glass morphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Stat card hover */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.1);
        }
        
        /* Action buttons */
        .action-btn {
            transition: all 0.2s ease;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #6b7280;
        }
        
        .action-btn:hover {
            background: #f3f4f6;
            color: #4b5563;
        }
        
        .action-btn-info:hover {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .action-btn-location:hover {
            background: #d1fae5;
            color: #059669;
        }
        
        /* Loading spinner */
        .loader-modern {
            width: 48px;
            height: 48px;
            border: 3px solid rgba(102, 126, 234, 0.2);
            border-radius: 50%;
            border-top-color: #667eea;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive tweaks */
        @media (max-width: 768px) {
            .table-modern td {
                padding: 10px 12px;
            }
            .avatar-sm {
                width: 28px;
                height: 28px;
            }
            .avatar-initial {
                width: 28px;
                height: 28px;
                font-size: 11px;
            }
        }
    </style>
@endpush

@push('scripts')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#devicesTable').DataTable({
                "order": [[4, "desc"]],
                "pageLength": 25,
                "language": {
                    "emptyTable": "No devices found",
                    "search": "Search devices...",
                    "lengthMenu": "Show _MENU_ devices",
                    "info": "Showing _START_ to _END_ of _TOTAL_ devices"
                },
                "columnDefs": [
                    { "orderable": false, "targets": 5 }
                ],
                "drawCallback": function() {
                    // Re-initialize tooltips if any
                }
            });
            
            // Auto-hide success toast
            setTimeout(function() {
                $('.toast-success').fadeOut(500, function() {
                    $(this).remove();
                });
            }, 4000);
        });

        // Refresh data with loading state
        function refreshData() {
            const btn = event.target.closest('button');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';
            btn.disabled = true;
            
            Swal.fire({
                title: 'Refreshing...',
                text: 'Fetching latest device data',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                location.reload();
            }, 1000);
        }

        // Show location with enhanced modal
        function showLocation(deviceId) {
            Swal.fire({
                title: 'Loading Location...',
                text: 'Fetching device location data',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Fetch device location data
            fetch(`/admin/devices/${deviceId}/locations`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        const latest = data.data[0];
                        
                        Swal.fire({
                            title: '<i class="fas fa-map-marked-alt text-blue-500 mr-2"></i> Device Location',
                            html: `
                                <div class="text-left mt-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-gray-50 p-3 rounded-lg">
                                            <p class="text-xs text-gray-500 mb-1">Latitude</p>
                                            <p class="font-bold text-gray-700">${latest.latitude}</p>
                                        </div>
                                        <div class="bg-gray-50 p-3 rounded-lg">
                                            <p class="text-xs text-gray-500 mb-1">Longitude</p>
                                            <p class="font-bold text-gray-700">${latest.longitude}</p>
                                        </div>
                                        ${latest.battery ? `
                                        <div class="bg-gray-50 p-3 rounded-lg col-span-2">
                                            <p class="text-xs text-gray-500 mb-1">Battery</p>
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                                    <div class="bg-${latest.battery > 50 ? 'green' : latest.battery > 20 ? 'yellow' : 'red'}-500 h-2 rounded-full" 
                                                         style="width: ${latest.battery}%"></div>
                                                </div>
                                                <span class="font-bold text-sm">${latest.battery}%</span>
                                            </div>
                                        </div>
                                        ` : ''}
                                        ${latest.speed ? `
                                        <div class="bg-gray-50 p-3 rounded-lg col-span-2">
                                            <p class="text-xs text-gray-500 mb-1">Speed</p>
                                            <p class="font-bold text-gray-700">${latest.speed} km/h</p>
                                        </div>
                                        ` : ''}
                                        <div class="bg-gray-50 p-3 rounded-lg col-span-2">
                                            <p class="text-xs text-gray-500 mb-1">Recorded At</p>
                                            <p class="font-bold text-gray-700">${new Date(latest.recorded_at).toLocaleString()}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 text-center">
                                        <a href="https://www.google.com/maps?q=${latest.latitude},${latest.longitude}" 
                                           target="_blank" 
                                           class="btn-gradient inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white text-sm font-medium">
                                            <i class="fas fa-external-link-alt"></i>
                                            Open in Google Maps
                                        </a>
                                    </div>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            confirmButtonColor: '#667eea',
                            customClass: {
                                popup: 'rounded-2xl max-w-lg',
                                confirmButton: 'rounded-lg px-5 py-2.5'
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'No Location Data',
                            text: 'This device has no location history available',
                            icon: 'info',
                            confirmButtonColor: '#667eea'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Failed to fetch location data',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                });
        }

        // View device details with animation
        function viewDevice(deviceId) {
            window.location.href = `/admin/devices/${deviceId}`;
        }

        // Auto-refresh every 30 seconds with notification
        let refreshInterval = setInterval(function() {
            if (!document.hidden) {
                // Only show refresh notification if there are changes
                // For simplicity, we'll reload the page
                location.reload();
            }
        }, 30000);

        // Clear interval on page unload
        window.addEventListener('beforeunload', function() {
            if (refreshInterval) {
                clearInterval(refreshInterval);
            }
        });
        
        // Keyboard shortcut: Ctrl/Cmd + R to refresh
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                refreshData();
            }
        });
    </script>
@endpush

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Header Section -->
    <div class="mb-10 md:mb-12 fade-in-up">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center shadow-md">
                        <i class="fas fa-mobile-alt text-white text-lg"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-gray-800">
                        Devices <span class="gradient-text">Management</span>
                    </h1>
                </div>
                <p class="text-gray-500 ml-1 flex items-center gap-1.5">
                    <i class="fas fa-info-circle text-sm text-purple-400"></i>
                    Monitor and manage all connected devices
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 no-print">
                <button onclick="refreshData()" 
                        class="btn-gradient inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl text-white font-semibold shadow-md shadow-purple-200 transition-all duration-300 text-sm">
                    <i class="fas fa-sync-alt text-sm group-hover:rotate-180 transition-transform duration-500"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <div class="stat-card bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Devices</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalDevices }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-md shadow-blue-200">
                    <i class="fas fa-mobile-alt text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                <i class="fas fa-circle text-blue-500 text-[6px]"></i>
                <span>All registered devices</span>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Online Devices</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $onlineDevices }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-md shadow-emerald-200">
                    <i class="fas fa-wifi text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                <i class="fas fa-circle text-emerald-500 text-[6px]"></i>
                <span>Currently active</span>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Offline Devices</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ $offlineDevices }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shadow-md shadow-red-200">
                    <i class="fas fa-power-off text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                <i class="fas fa-circle text-red-500 text-[6px]"></i>
                <span>Currently inactive</span>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Active Today</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $activeToday }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-md shadow-purple-200">
                    <i class="fas fa-clock text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                <i class="fas fa-circle text-purple-500 text-[6px]"></i>
                <span>Active in last 24 hours</span>
            </div>
        </div>
    </div>

    <!-- Devices Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-premium">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h6 class="font-bold text-gray-700 flex items-center gap-2">
                <i class="fas fa-list text-purple-500"></i>
                Device List
                <span class="text-xs font-normal text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                    {{ $devices->count() }} devices
                </span>
            </h6>
            <div class="flex items-center gap-2 text-xs text-gray-400">
                <i class="fas fa-sync-alt text-[10px]"></i>
                <span>Auto-refresh every 30s</span>
            </div>
        </div>
        
        <div class="p-4 sm:p-6">
            <div class="table-responsive overflow-x-auto">
                <table class="table-modern w-full" id="devicesTable">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="text-left px-4 py-3 rounded-l-lg">Device UID</th>
                            <th class="text-left px-4 py-3">Phone Model</th>
                            <th class="text-left px-4 py-3">Status</th>
                            <th class="text-left px-4 py-3">Last Seen</th>
                            <th class="text-center px-4 py-3 rounded-r-lg">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $device)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-4 py-3">
                                <span class="font-mono text-sm font-semibold text-gray-700">{{ $device->device_uid }}</span>
                            </td>
                     
                            <td class="px-4 py-3">
                                <span class="text-gray-600 text-sm">{{ $device->phone_model ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="status-badge {{ $device->is_online ? 'bg-emerald-100 text-emerald-700 status-online' : 'bg-gray-100 text-gray-600' }}">
                                    <i class="{{ $device->status_icon }} text-xs"></i>
                                    {{ $device->status_text }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <i class="far fa-clock text-gray-400 text-xs"></i>
                                    <span class="text-sm text-gray-600" title="{{ $device->last_seen ? $device->last_seen->format('Y-m-d H:i:s') : '' }}">
                                        {{ $device->last_seen_formatted }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('admin.devices.show', $device) }}" 
                                       class="action-btn action-btn-info" 
                                       title="View Device Details">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <button type="button" 
                                            class="action-btn action-btn-location" 
                                            title="View Location" 
                                            onclick="showLocation({{ $device->id }})">
                                        <i class="fas fa-map-marker-alt text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-database text-3xl text-gray-300"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-600 mb-1">No Devices Found</h4>
                                    <p class="text-sm text-gray-400">No devices have been registered yet</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection