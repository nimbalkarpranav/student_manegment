@extends('layoute')

@section('content1')
<div class="container-fluid py-4">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ url('/admin/orders') }}" class="btn btn-light btn-hover-shadow d-inline-flex align-items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Back to Orders
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span class="fw-medium">{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <span class="fw-medium">{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <!-- Order Summary Card -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Order Details</h5>
                        <small class="text-muted">Order #{{ $order->order_number }}</small>
                    </div>

                    @if($order->order_status != 'completed')
                    <form action="{{ url('/admin/orders/confirm/'.$order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-gradient d-flex align-items-center gap-2 px-4">
                            <i class="fas fa-check-circle"></i>
                            Confirm & Enroll Student
                        </button>
                    </form>
                    @else
                    <span class="badge bg-success-gradient rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                        <i class="fas fa-user-check"></i>
                        Already Enrolled
                    </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="text-muted small mb-1">CUSTOMER</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar avatar-md bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold">{{ $order->user->user_name ?? 'N/A' }}</h6>
                                        <small class="text-muted">Student</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="text-muted small mb-1">ORDER DATE</label>
                                <p class="mb-0 fw-medium">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="stat-card p-3 rounded-3 border">
                                        <label class="text-muted small mb-1">TOTAL AMOUNT</label>
                                        <h4 class="mb-0 fw-bold text-primary">₹{{ number_format($order->total_amount, 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-card p-3 rounded-3 border">
                                        <label class="text-muted small mb-1">PAYMENT METHOD</label>
                                        <h6 class="mb-0 fw-semibold">{{ $order->payment_method }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Badges -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <label class="text-muted small mb-0">ORDER STATUS:</label>
                                <span class="badge bg-{{ $order->order_status == 'completed' ? 'success' : ($order->order_status == 'pending' ? 'warning' : 'danger') }}-gradient rounded-pill px-3 py-2">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <label class="text-muted small mb-0">PAYMENT STATUS:</label>
                                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'pending' ? 'warning' : 'danger') }}-gradient rounded-pill px-3 py-2">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold text-dark">Purchased Courses</h5>
                    <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                        {{ count($order->items) }} items
                    </span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-4 border-bottom">#</th>
                                    <th class="py-3 px-4 border-bottom">Course</th>
                                    <th class="py-3 px-4 border-bottom text-center">Price</th>
                                    <th class="py-3 px-4 border-bottom text-center">Qty</th>
                                    <th class="py-3 px-4 border-bottom text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $key => $item)
                                <tr class="border-bottom">
                                    <td class="py-3 px-4 fw-semibold text-muted">{{ $key + 1 }}</td>
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="course-icon rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-graduation-cap text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $item->course->name ?? 'N/A' }}</h6>
                                                <small class="text-muted">Course ID: {{ $item->course_id ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-center fw-semibold">₹{{ number_format($item->price, 2) }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-1">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-end fw-bold text-primary">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach

                                <!-- Total Row -->
                                <tr class="bg-light">
                                    <td colspan="4" class="py-3 px-4 text-end fw-bold">Grand Total</td>
                                    <td class="py-3 px-4 text-end fw-bold text-primary fs-5">₹{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold text-dark">Quick Actions</h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-grid gap-2">
                        <a href="mailto:{{ $order->user->email ?? '#' }}" class="btn btn-outline-primary btn-hover d-flex align-items-center justify-content-center gap-2 py-2">
                            <i class="fas fa-envelope"></i>
                            Contact Customer
                        </a>
                        <button class="btn btn-outline-secondary btn-hover d-flex align-items-center justify-content-center gap-2 py-2" onclick="window.print()">
                            <i class="fas fa-print"></i>
                            Print Invoice
                        </button>
                        @if($order->order_status != 'completed')
                        <form action="{{ url('/admin/orders/confirm/'.$order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-gradient d-flex align-items-center justify-content-center gap-2 py-2">
                                <i class="fas fa-user-plus"></i>
                                Enroll Student Now
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold text-dark">Order Timeline</h6>
                </div>
                <div class="card-body p-3">
                    <div class="timeline">
                        <div class="timeline-item {{ $order->order_status == 'completed' ? 'completed' : '' }}">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0 fw-semibold">Order Placed</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</small>
                            </div>
                        </div>
                        <div class="timeline-item {{ $order->payment_status == 'paid' ? 'completed' : '' }}">
                            <div class="timeline-marker bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0 fw-semibold">Payment {{ ucfirst($order->payment_status) }}</h6>
                                <small class="text-muted">
                                    @if($order->payment_status == 'paid')
                                    Payment successful
                                    @else
                                    Awaiting payment
                                    @endif
                                </small>
                            </div>
                        </div>
                        <div class="timeline-item {{ $order->order_status == 'completed' ? 'completed' : '' }}">
                            <div class="timeline-marker bg-{{ $order->order_status == 'completed' ? 'success' : 'warning' }}"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0 fw-semibold">Order {{ ucfirst($order->order_status) }}</h6>
                                <small class="text-muted">
                                    @if($order->order_status == 'completed')
                                    Student enrolled successfully
                                    @else
                                    Awaiting confirmation
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-hover {
        transition: all 0.3s ease;
    }

    .btn-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-hover-shadow:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-gradient {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
    }

    .bg-success-gradient {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        color: white !important;
    }

    .bg-warning-gradient {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        color: white !important;
    }

    .bg-danger-gradient {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        color: white !important;
    }

    .avatar {
        width: 48px;
        height: 48px;
    }

    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(99, 102, 241, 0.05) !important;
    }

    /* Timeline Styling */
    .timeline {
        position: relative;
        padding-left: 24px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e5e7eb;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 24px;
    }

    .timeline-item.completed .timeline-marker {
        background-color: #10b981 !important;
    }

    .timeline-marker {
        position: absolute;
        left: -24px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid white;
        z-index: 2;
    }

    .timeline-content {
        padding-left: 8px;
    }

    /* Badge styling */
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    /* Card styling */
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stat-card {
            margin-bottom: 1rem;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endsection
