@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-tachometer-alt me-2"></i>
        لوحة التحكم
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transfers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            تحويل جديد
        </a>
    </div>
</div>

<!-- إحصائيات سريعة -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            رصيد الحساب
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ number_format($stats['account_balance'], 2) }} ريال
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            إجمالي التحويلات
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $stats['total_transfers'] }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            التحويلات النشطة
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $stats['active_transfers'] }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            إجمالي المرسل
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ number_format($stats['total_sent'], 2) }} ريال
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-paper-plane fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- إحصائيات الفواتير -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            الفواتير المجدولة
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $user->scheduled_invoices }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            الفواتير المتأخرة
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $user->overdue_invoices }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            الفواتير المكتملة
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $user->completed_invoices }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            إجمالي الفواتير
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $user->invoices()->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            الفواتير المعلقة
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $user->suspended_invoices }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-pause-circle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- التحويلات الأخيرة -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    التحويلات الأخيرة
                </h5>
            </div>
            <div class="card-body">
                @if($recentTransfers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>رقم المرجع</th>
                                    <th>المبلغ</th>
                                    <th>العملة</th>
                                    <th>المستلم</th>
                                    <th>الحالة</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransfers as $transfer)
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $transfer->reference_number }}</span>
                                        </td>
                                        <td>{{ number_format($transfer->amount, 2) }}</td>
                                        <td>{{ $transfer->currency }}</td>
                                        <td>{{ $transfer->recipient_name }}</td>
                                        <td>{!! $transfer->status_badge !!}</td>
                                        <td>{{ $transfer->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('transfers.show', $transfer) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('transfers.index') }}" class="btn btn-outline-primary">
                            عرض جميع التحويلات
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد تحويلات بعد</h5>
                        <p class="text-muted">ابدأ بإنشاء تحويلك الأول</p>
                        <a href="{{ route('transfers.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            تحويل جديد
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
