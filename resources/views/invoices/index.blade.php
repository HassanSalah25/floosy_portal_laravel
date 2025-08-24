@extends('layouts.app')

@section('title', 'الفواتير')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-file-invoice me-2"></i>
        الفواتير
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            فاتورة جديدة
        </a>
    </div>
</div>

<!-- إحصائيات الفواتير -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">{{ $stats['total_invoices'] }}</h5>
                <p class="card-text">إجمالي الفواتير</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info">{{ $stats['scheduled_invoices'] }}</h5>
                <p class="card-text">مجدولة</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">{{ $stats['overdue_invoices'] }}</h5>
                <p class="card-text">متأخرة</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">{{ $stats['completed_invoices'] }}</h5>
                <p class="card-text">مكتملة</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-dark">{{ $stats['suspended_invoices'] }}</h5>
                <p class="card-text">معلقة</p>
            </div>
        </div>
    </div>
</div>

<!-- قائمة الفواتير -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>
            جميع الفواتير
        </h5>
    </div>
    <div class="card-body">
        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>رقم الفاتورة</th>
                            <th>المبلغ</th>
                            <th>العملة</th>
                            <th>المستلم</th>
                            <th>الحالة</th>
                            <th>تاريخ الاستحقاق</th>
                            <th>تاريخ الجدولة</th>
                            <th>المحاولات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $invoice->invoice_number }}</span>
                                </td>
                                <td>
                                    <strong>{{ number_format($invoice->amount, 2) }}</strong>
                                    @if($invoice->processing_fee > 0)
                                        <br><small class="text-muted">+ {{ number_format($invoice->processing_fee, 2) }} رسوم</small>
                                    @endif
                                </td>
                                <td>{{ $invoice->currency }}</td>
                                <td>
                                    <strong>{{ $invoice->recipient_name }}</strong>
                                    <br><small class="text-muted">{{ $invoice->recipient_account }}</small>
                                </td>
                                <td>{!! $invoice->status_badge !!}</td>
                                <td>
                                    @if($invoice->due_date)
                                        <span class="{{ $invoice->is_overdue ? 'text-danger' : '' }}">
                                            {{ $invoice->due_date->format('Y-m-d') }}
                                        </span>
                                        @if($invoice->is_overdue)
                                            <br><small class="text-danger">متأخرة {{ $invoice->days_until_due }} يوم</small>
                                        @endif
                                    @else
                                        <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    @if($invoice->scheduled_date)
                                        {{ $invoice->scheduled_date->format('Y-m-d H:i') }}
                                    @else
                                        <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $invoice->payment_attempts }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('invoices.show', $invoice) }}" 
                                           class="btn btn-sm btn-outline-primary" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(in_array($invoice->status, ['scheduled', 'pending']))
                                            <form method="POST" action="{{ route('invoices.cancel', $invoice) }}" 
                                                  class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذه الفاتورة؟')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="إلغاء">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if(in_array($invoice->status, ['failed', 'overdue']))
                                            <form method="POST" action="{{ route('invoices.retry', $invoice) }}" 
                                                  class="d-inline" onsubmit="return confirm('هل تريد إعادة محاولة هذه الفاتورة؟')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="إعادة محاولة">
                                                    <i class="fas fa-redo"></i>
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
                {{ $invoices->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-file-invoice fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">لا توجد فواتير بعد</h4>
                <p class="text-muted">ابدأ بإنشاء فاتورتك الأولى</p>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    فاتورة جديدة
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
