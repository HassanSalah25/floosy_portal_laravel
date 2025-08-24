@extends('layouts.app')

@section('title', 'التحويلات')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-exchange-alt me-2"></i>
        التحويلات
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transfers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            تحويل جديد
        </a>
    </div>
</div>

<!-- إحصائيات التحويلات -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">{{ $stats['total_transfers'] }}</h5>
                <p class="card-text">إجمالي التحويلات</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning">{{ $stats['active_transfers'] }}</h5>
                <p class="card-text">التحويلات النشطة</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">{{ $stats['completed_transfers'] }}</h5>
                <p class="card-text">التحويلات المكتملة</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info">{{ number_format($stats['total_amount'], 2) }}</h5>
                <p class="card-text">إجمالي المرسل (ريال)</p>
            </div>
        </div>
    </div>
</div>

<!-- قائمة التحويلات -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>
            جميع التحويلات
        </h5>
    </div>
    <div class="card-body">
        @if($transfers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>رقم المرجع</th>
                            <th>المبلغ</th>
                            <th>العملة</th>
                            <th>المستلم</th>
                            <th>البنك</th>
                            <th>الحالة</th>
                            <th>تاريخ التحويل</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transfers as $transfer)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $transfer->reference_number }}</span>
                                </td>
                                <td>
                                    <strong>{{ number_format($transfer->amount, 2) }}</strong>
                                    @if($transfer->processing_fee > 0)
                                        <br><small class="text-muted">+ {{ number_format($transfer->processing_fee, 2) }} رسوم</small>
                                    @endif
                                </td>
                                <td>{{ $transfer->currency }}</td>
                                <td>
                                    <strong>{{ $transfer->recipient_name }}</strong>
                                    <br><small class="text-muted">{{ $transfer->recipient_account }}</small>
                                </td>
                                <td>{{ $transfer->bank_name }}</td>
                                <td>{!! $transfer->status_badge !!}</td>
                                <td>
                                    @if($transfer->transfer_date)
                                        {{ $transfer->transfer_date->format('Y-m-d') }}
                                    @else
                                        <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                                <td>{{ $transfer->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transfers.show', $transfer) }}" 
                                           class="btn btn-sm btn-outline-primary" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(in_array($transfer->status, ['pending', 'processing']))
                                            <form method="POST" action="{{ route('transfers.cancel', $transfer) }}" 
                                                  class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا التحويل؟')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="إلغاء">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- ترقيم الصفحات -->
            <div class="d-flex justify-content-center mt-4">
                {{ $transfers->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">لا توجد تحويلات بعد</h4>
                <p class="text-muted">ابدأ بإنشاء تحويلك الأول</p>
                <a href="{{ route('transfers.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    تحويل جديد
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
