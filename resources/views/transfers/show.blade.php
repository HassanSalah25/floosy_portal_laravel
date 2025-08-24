@extends('layouts.app')

@section('title', 'تفاصيل التحويل')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-eye me-2"></i>
        تفاصيل التحويل
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للتحويلات
        </a>
        @if(in_array($transfer->status, ['pending', 'processing']))
            <form method="POST" action="{{ route('transfers.cancel', $transfer) }}" 
                  class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا التحويل؟')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-times me-2"></i>
                    إلغاء التحويل
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- تفاصيل التحويل -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات التحويل
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رقم المرجع:</label>
                        <p class="mb-0">
                            <span class="badge bg-primary fs-6">{{ $transfer->reference_number }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">الحالة:</label>
                        <p class="mb-0">{!! $transfer->status_badge !!}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">المبلغ:</label>
                        <p class="mb-0 fs-5 text-primary">
                            {{ number_format($transfer->amount, 2) }} {{ $transfer->currency }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رسوم المعالجة:</label>
                        <p class="mb-0 text-muted">
                            {{ number_format($transfer->processing_fee, 2) }} {{ $transfer->currency }}
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">إجمالي المبلغ:</label>
                        <p class="mb-0 fs-5 fw-bold text-success">
                            {{ number_format($transfer->total_amount, 2) }} {{ $transfer->currency }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">تاريخ التحويل:</label>
                        <p class="mb-0">
                            @if($transfer->transfer_date)
                                {{ $transfer->transfer_date->format('Y-m-d H:i') }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($transfer->description)
                    <div class="mb-3">
                        <label class="form-label fw-bold">وصف التحويل:</label>
                        <p class="mb-0">{{ $transfer->description }}</p>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">تاريخ الإنشاء:</label>
                        <p class="mb-0">{{ $transfer->created_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">آخر تحديث:</label>
                        <p class="mb-0">{{ $transfer->updated_at->format('Y-m-d H:i:s') }}</p>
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
                        <p class="mb-0 fs-5">{{ $transfer->recipient_name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رقم الحساب:</label>
                        <p class="mb-0 text-muted">{{ $transfer->recipient_account }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">اسم البنك:</label>
                        <p class="mb-0">{{ $transfer->bank_name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">رمز SWIFT:</label>
                        <p class="mb-0">
                            @if($transfer->swift_code)
                                {{ $transfer->swift_code }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($transfer->iban)
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم IBAN:</label>
                        <p class="mb-0 font-monospace">{{ $transfer->iban }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($transfer->notes)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-sticky-note me-2"></i>
                        ملاحظات إضافية
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $transfer->notes }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- حالة التحويل -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    حالة التحويل
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    {!! $transfer->status_badge !!}
                </div>
                
                <div class="progress mb-3" style="height: 8px;">
                    @php
                        $progress = match($transfer->status) {
                            'pending' => 25,
                            'processing' => 75,
                            'completed' => 100,
                            'failed' => 0,
                            'cancelled' => 0,
                            default => 0
                        };
                    @endphp
                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
                </div>

                <div class="small text-muted">
                    @switch($transfer->status)
                        @case('pending')
                            <i class="fas fa-clock me-1"></i>
                            التحويل قيد الانتظار للمراجعة
                            @break
                        @case('processing')
                            <i class="fas fa-cogs me-1"></i>
                            التحويل قيد المعالجة
                            @break
                        @case('completed')
                            <i class="fas fa-check-circle me-1"></i>
                            تم إتمام التحويل بنجاح
                            @break
                        @case('failed')
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            فشل في إتمام التحويل
                            @break
                        @case('cancelled')
                            <i class="fas fa-ban me-1"></i>
                            تم إلغاء التحويل
                            @break
                    @endswitch
                </div>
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
                    <a href="{{ route('transfers.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>
                        عرض جميع التحويلات
                    </a>
                    <a href="{{ route('transfers.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        تحويل جديد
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
                        احتفظ برقم المرجع للمتابعة
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        يمكن إلغاء التحويل قبل المعالجة
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        مدة المعالجة 1-3 أيام عمل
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
