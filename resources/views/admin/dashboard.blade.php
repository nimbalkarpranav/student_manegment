@extends('layoute')

@section('content1')
<div class="page-inner mt-4">

<div class="container-fluid px-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800 fw-bold">Dashboard Overview</h1>
            <p class="mb-0 text-muted">Welcome back! Here's what's happening with your platform today.</p>
        </div>
<div class="d-flex gap-3 align-items-center">
    <div class="text-end">
        <div class="text-muted small">Live Time</div>
        <div id="liveTime" class="fw-medium"></div>
    </div>

    <button class="btn btn-light border d-flex align-items-center gap-2" onclick="location.reload()">
        <i class="fas fa-sync-alt"></i>
        Refresh
    </button>
</div>

    </div>

    <!-- Main Stats Grid -->
    <div class="row g-4 mb-4">
        <!-- Total Students -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Total Students</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalStudents }}</h2>
                            <div class="mt-2">
                                @if($studentGrowth > 0)
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-arrow-up me-1"></i>{{ $studentGrowth }}%
                                </span>
                                @elseif($studentGrowth < 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger">
                                    <i class="fas fa-arrow-down me-1"></i>{{ abs($studentGrowth) }}%
                                </span>
                                @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    <i class="fas fa-minus me-1"></i>0%
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="icon-circle bg-blue-100 text-blue-600">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted d-flex justify-content-between">
                            <span>{{ $todayStudents }} new today</span>
                            <span class="fw-medium">{{ $todayOrders }} orders today</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-0 shadow-sm rounded-4 stat-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2">Total Revenue</h6>
                    <h2 class="fw-bold mb-1">₹{{ number_format($totalRevenue) }}</h2>

                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 rounded-pill">
                        <i class="fas fa-rupee-sign me-1"></i>
                        ₹{{ number_format($todaySales) }} today
                    </span>
                </div>

                <div class="icon-wrapper bg-purple-light text-purple">
                    <i class="fas fa-rupee-sign fa-lg"></i>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 text-muted small">
                <span>Avg Order: ₹{{ number_format($avgOrderValue) }}</span>
                <span class="fw-semibold">{{ $completedOrders }} completed</span>
            </div>
        </div>
    </div>
</div>


        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Total Orders</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalOrders }}</h2>
                            <div class="mt-2">
                                @php
                                    $completionRate = $totalOrders > 0 ? round(($completedOrders/$totalOrders)*100, 1) : 0;
                                @endphp
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    {{ $completionRate }}% completion
                                </span>
                            </div>
                        </div>
                        <div class="icon-circle bg-orange-100 text-orange-600">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted d-flex justify-content-between">
                            <span>{{ $pendingOrders }} pending</span>
                            <span class="fw-medium">{{ $completedOrders }} completed</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses & Teachers -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-muted mb-2">Courses & Teachers</h6>
                            <div class="d-flex align-items-end gap-3">
                                <div>
                                    <div class="fw-bold fs-4">{{ $totalCourses }}</div>
                                    <small class="text-muted">Courses</small>
                                </div>
                                <div>
                                    <div class="fw-bold fs-4">{{ $totalTeachers }}</div>
                                    <small class="text-muted">Teachers</small>
                                </div>
                            </div>
                        </div>
                        <div class="icon-circle bg-green-100 text-green-600">
                            <i class="fas fa-graduation-cap fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted d-flex justify-content-between">
                            <span>Student/Teacher: {{ $totalTeachers > 0 ? round($totalStudents/$totalTeachers, 1) : 0 }}</span>
                            <span class="fw-medium">Active Platform</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Revenue Analytics (Last 7 Days)</h5>
                        <span class="text-muted small">Daily Revenue</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Distribution -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">User Distribution</h5>
                    <p class="text-muted mb-0 small">Platform Users</p>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 250px;">
                        <canvas id="userDistributionChart"></canvas>
                    </div>
                    <div class="row text-center mt-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <div class="dot bg-blue-600 me-2"></div>
                                <span>Students</span>
                            </div>
                            <div class="fw-bold h4">{{ $totalStudents }}</div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <div class="dot bg-green-600 me-2"></div>
                                <span>Teachers</span>
                            </div>
                            <div class="fw-bold h4">{{ $totalTeachers }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Recent Orders</h5>
                        <a href="{{ url('/admin/orders') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(count($recentOrders) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-4">Order ID</th>
                                    <th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">Amount</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr class="border-bottom">
                                    <td class="py-3 px-4 fw-medium">{{ $order->order_number ?? 'ORD-' . $order->id }}</td>
                                    <td class="py-3 px-4">{{ $order->user->name ?? $order->user->email ?? 'Guest' }}</td>
                                    <td class="py-3 px-4 fw-bold">₹{{ number_format($order->total_amount) }}</td>
                                    <td class="py-3 px-4">
                                        @php
                                            $statusColor = match(strtolower($order->order_status)) {
                                                'completed' => 'success',
                                                'processing' => 'info',
                                                'pending' => 'warning',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No recent orders</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Courses -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Top Courses</h5>
                        <a href="{{ url('courses') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(count($topCourses) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($topCourses as $course)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div style="max-width: 70%;">
                                    <div class="fw-medium mb-1 text-truncate">{{ $course->name }}</div>
                                    <small class="text-muted">
                                        @if(isset($course->purchases_count))
                                        {{ $course->purchases_count }} purchases
                                        @else
                                        0 purchases
                                        @endif
                                    </small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-success">₹{{ number_format($course->sellprice ?? 0) }}</div>
                                    <small class="text-muted">Price</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No course data available</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mt-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle-sm bg-blue-100 text-blue-600 mx-auto mb-3">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="fw-bold h4">{{ $todayStudents }}</div>
                    <small class="text-muted">New Students Today</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle-sm bg-orange-100 text-orange-600 mx-auto mb-3">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="fw-bold h4">{{ $todayOrders }}</div>
                    <small class="text-muted">Orders Today</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle-sm bg-purple-100 text-purple-600 mx-auto mb-3">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="fw-bold h4">₹{{ number_format($todaySales) }}</div>
                    <small class="text-muted">Today's Sales</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle-sm bg-green-100 text-green-600 mx-auto mb-3">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="fw-bold h4">{{ $completionRate }}%</div>
                    <small class="text-muted">Order Completion Rate</small>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>




    :root {
        --blue-50: #eff6ff;
        --blue-100: #dbeafe;
        --blue-600: #2563eb;
        --green-50: #f0fdf4;
        --green-100: #dcfce7;
        --green-600: #16a34a;
        --purple-50: #faf5ff;
        --purple-100: #f3e8ff;
        --purple-600: #9333ea;
        --orange-50: #fff7ed;
        --orange-100: #ffedd5;
        --orange-600: #ea580c;
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
    }

    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-circle-sm {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }

    .bg-blue-100 { background-color: var(--blue-100) !important; }
    .bg-blue-600 { background-color: var(--blue-600) !important; }
    .text-blue-600 { color: var(--blue-600) !important; }

    .bg-green-100 { background-color: var(--green-100) !important; }
    .bg-green-600 { background-color: var(--green-600) !important; }
    .text-green-600 { color: var(--green-600) !important; }

    .bg-purple-100 { background-color: var(--purple-100) !important; }
    .bg-purple-600 { background-color: var(--purple-600) !important; }
    .text-purple-600 { color: var(--purple-600) !important; }

    .bg-orange-100 { background-color: var(--orange-100) !important; }
    .bg-orange-600 { background-color: var(--orange-600) !important; }
    .text-orange-600 { color: var(--orange-600) !important; }

    .bg-opacity-10 { opacity: 0.1; }

    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6b7280;
        background-color: var(--gray-50);
    }

    .table-hover tbody tr:hover {
        background-color: var(--gray-50);
    }

    .list-group-item {
        border-color: var(--gray-200);
    }

    .text-truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>

<script>
    // Generate labels for last 7 days
    const labels = [];
    for (let i = 6; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        labels.push(date.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric' }));
    }

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue',
                data: @json($weeklyRevenue),
                borderColor: '#9333ea',
                backgroundColor: 'rgba(147, 51, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // User Distribution Chart
    const userCtx = document.getElementById('userDistributionChart').getContext('2d');
    new Chart(userCtx, {
        type: 'doughnut',
        data: {
            labels: ['Students', 'Teachers'],
            datasets: [{
                data: [{{ $totalStudents }}, {{ $totalTeachers }}],
                backgroundColor: ['#2563eb', '#16a34a'],
                borderWidth: 0,
                spacing: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

<script>
    function updateLiveTime() {
        const now = new Date();

        const options = {
            day: "2-digit",
            month: "short",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: true
        };

        document.getElementById('liveTime').innerText = now.toLocaleString("en-US", options);
    }

    // Update every second
    setInterval(updateLiveTime, 1000);

    // First call
    updateLiveTime();
</script>

@endsection
