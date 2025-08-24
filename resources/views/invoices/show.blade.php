@extends('layouts.app')

@section('title', 'تفاصيل الفاتورة')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-eye me-2"></i>
        تفاصيل الفاتورة
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للفواتير
        </a>
        @if(in_array($invoice->status, ['scheduled', 'pending']))
            <form method="POST" action="{{ route('invoices.cancel', $invoice) }}" 
                  class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذه الفاتورة؟')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-times me-2"></i>
                    إلغاء الفاتورة
                </button>
            </form>
        @endif
        @if(in_array($invoice->status, ['failed', 'overdue']))
            <form method="POST" action="{{ route('invoices.retry', $invoice) }}" 
                  class="d-inline" onsubmit="return confirm('هل تريد إعادة محاولة هذه الفاتورة؟')">
                @csrf
                <button type="submit" class="btn btn-outline-warning">
                    <i class="fas fa-redo me-2"></i>
                    إعادة محاولة
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- تفاصيل الفاتورة -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الفاتورة
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رقم الفاتورة:</label>
                        <p class="mb-0">
                            <span class="badge bg-primary fs-6">{{ $invoice->invoice_number }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">الحالة:</label>
                        <p class="mb-0">{!! $invoice->status_badge !!}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">المبلغ:</label>
                        <p class="mb-0 fs-5 text-primary">
                            {{ number_format($invoice->amount, 2) }} {{ $invoice->currency }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رسوم المعالجة:</label>
                        <p class="mb-0 text-muted">
                            {{ number_format($invoice->processing_fee, 2) }} {{ $invoice->currency }}
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">إجمالي المبلغ:</label>
                        <p class="mb-0 fs-5 fw-bold text-success">
                            {{ number_format($invoice->total_amount, 2) }} {{ $invoice->currency }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">تاريخ الاستحقاق:</label>
                        <p class="mb-0">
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
                        </p>
                    </div>
                </div>

                @if($invoice->description)
                    <div class="mb-3">
                        <label class="form-label fw-bold">وصف الفاتورة:</label>
                        <p class="mb-0">{{ $invoice->description }}</p>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">تاريخ الإنشاء:</label>
                        <p class="mb-0">{{ $invoice->created_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">آخر تحديث:</label>
                        <p class="mb-0">{{ $invoice->updated_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- معلومات المستلم -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    معلومات المستلم
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">اسم المستلم:</label>
                        <p class="mb-0 fs-5">{{ $invoice->recipient_name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رقم الحساب:</label>
                        <p class="mb-0 text-muted">{{ $invoice->recipient_account }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">اسم البنك:</label>
                        <p class="mb-0">{{ $invoice->bank_name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رمز SWIFT:</label>
                        <p class="mb-0">
                            @if($invoice->swift_code)
                                {{ $invoice->swift_code }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($invoice->iban)
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم IBAN:</label>
                        <p class="mb-0 font-monospace">{{ $invoice->iban }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($invoice->notes)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-sticky-note me-2"></i>
                        ملاحظات إضافية
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $invoice->notes }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- حالة الفاتورة -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    حالة الفاتورة
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    {!! $invoice->status_badge !!}
                </div>
                
                <div class="progress mb-3" style="height: 8px;">
                    @php
                        $progress = match($invoice->status) {
                            'scheduled' => 25,
                            'pending' => 50,
                            'processing' => 75,
                            'completed' => 100,
                            'failed' => 0,
                            'overdue' => 0,
                            'cancelled' => 0,
                            default => 0
                        };
                    @endphp
                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
                </div>

                <div class="small text-muted">
                    @switch($invoice->status)
                        @case('scheduled')
                            <i class="fas fa-clock me-1"></i>
                            الفاتورة مجدولة للمعالجة
                            @break
                        @case('pending')
                            <i class="fas fa-hourglass-half me-1"></i>
                            الفاتورة قيد الانتظار
                            @break
                        @case('processing')
                            <i class="fas fa-cogs me-1"></i>
                            الفاتورة قيد المعالجة
                            @break
                        @case('completed')
                            <i class="fas fa-check-circle me-1"></i>
                            تم إتمام الفاتورة بنجاح
                            @break
                        @case('failed')
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            فشل في إتمام الفاتورة
                            @break
                        @case('overdue')
                            <i class="fas fa-exclamation-circle me-1"></i>
                            الفاتورة متأخرة
                            @break
                        @case('cancelled')
                            <i class="fas fa-ban me-1"></i>
                            تم إلغاء الفاتورة
                            @break
                        @case('suspended')
                            <i class="fas fa-pause-circle me-1"></i>
                            الفاتورة معلقة
                            @break
                    @endswitch
                </div>
            </div>
        </div>

        <!-- معلومات الجدولة -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>
                    معلومات الجدولة
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">تاريخ الجدولة:</label>
                    <p class="mb-0">
                        @if($invoice->scheduled_date)
                            {{ $invoice->scheduled_date->format('Y-m-d H:i:s') }}
                        @else
                            <span class="text-muted">غير محدد</span>
                        @endif
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">المحاولة التالية:</label>
                    <p class="mb-0">
                        @if($invoice->next_payment_attempt)
                            {{ $invoice->next_payment_attempt_formatted }}
                        @else
                            <span class="text-muted">غير محدد</span>
                        @endif
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">عدد المحاولات:</label>
                    <p class="mb-0">
                        <span class="badge bg-secondary">{{ $invoice->payment_attempts }}</span>
                    </p>
                </div>

                @if($invoice->last_payment_attempt)
                    <div class="mb-0">
                        <label class="form-label fw-bold">آخر محاولة:</label>
                        <p class="mb-0">{{ $invoice->last_payment_attempt->format('Y-m-d H:i:s') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- معلومات إضافية -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات إضافية
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>
                        عرض جميع الفواتير
                    </a>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        فاتورة جديدة
                    </a>
                </div>
            </div>
        </div>

        <!-- نصائح -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    نصائح
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        احتفظ برقم الفاتورة للمتابعة
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        يمكن إلغاء الفاتورة قبل المعالجة
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        ستتم المعالجة تلقائياً كل 10 دقائق
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        للاستفسار تواصل مع الدعم الفني
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
