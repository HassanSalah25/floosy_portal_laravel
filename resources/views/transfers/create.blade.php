@extends('layouts.app')

@section('title', 'تحويل جديد')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-plus me-2"></i>
        تحويل جديد
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للتحويلات
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    تفاصيل التحويل
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('transfers.store') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">المبلغ <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="1" max="1000000" 
                                       class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" required>
                                <span class="input-group-text">ريال</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="currency" class="form-label">العملة <span class="text-danger">*</span></label>
                            <select class="form-select @error('currency') is-invalid @enderror" 
                                    id="currency" name="currency" required>
                                <option value="">اختر العملة</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency }}" {{ old('currency') == $currency ? 'selected' : '' }}>
                                        {{ $currency }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="recipient_name" class="form-label">اسم المستلم <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" 
                                   id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" required>
                            @error('recipient_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="recipient_account" class="form-label">رقم الحساب <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('recipient_account') is-invalid @enderror" 
                                   id="recipient_account" name="recipient_account" value="{{ old('recipient_account') }}" required>
                            @error('recipient_account')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="bank_name" class="form-label">اسم البنك <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                   id="bank_name" name="bank_name" value="{{ old('bank_name') }}" required>
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="swift_code" class="form-label">رمز SWIFT</label>
                            <input type="text" class="form-control @error('swift_code') is-invalid @enderror" 
                                   id="swift_code" name="swift_code" value="{{ old('swift_code') }}" 
                                   maxlength="11" placeholder="مثال: CHASUS33">
                            @error('swift_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="iban" class="form-label">رقم IBAN</label>
                            <input type="text" class="form-control @error('iban') is-invalid @enderror" 
                                   id="iban" name="iban" value="{{ old('iban') }}" 
                                   maxlength="34" placeholder="مثال: SA0380000000608010167519">
                            @error('iban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="transfer_date" class="form-label">تاريخ التحويل</label>
                            <input type="date" class="form-control @error('transfer_date') is-invalid @enderror" 
                                   id="transfer_date" name="transfer_date" value="{{ old('transfer_date') }}">
                            @error('transfer_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">اتركه فارغاً للتحويل خلال يومين</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">وصف التحويل</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="وصف مختصر للتحويل (اختياري)">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>
                            إنشاء التحويل
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>
                    تحويل محفظة إلى محفظة
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('transfers.wallet') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="w_amount" class="form-label">المبلغ <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="1" max="1000000"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       id="w_amount" name="amount" value="{{ old('amount') }}" required>
                                <span class="input-group-text">ريال</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="w_currency" class="form-label">العملة <span class="text-danger">*</span></label>
                            <select class="form-select @error('currency') is-invalid @enderror"
                                    id="w_currency" name="currency" required>
                                <option value="">اختر العملة</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency }}" {{ old('currency') == $currency ? 'selected' : '' }}>
                                        {{ $currency }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="to_user_id" class="form-label">معرف المستخدم المستلم</label>
                            <input type="number" class="form-control @error('to_user_id') is-invalid @enderror"
                                   id="to_user_id" name="to_user_id" value="{{ old('to_user_id') }}"
                                   placeholder="مثال: 42">
                            @error('to_user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="to_email" class="form-label">بريد المستخدم المستلم</label>
                            <input type="email" class="form-control @error('to_email') is-invalid @enderror"
                                   id="to_email" name="to_email" value="{{ old('to_email') }}"
                                   placeholder="user@example.com">
                            @error('to_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">حدد أحد الحقلين: المعرف أو البريد فقط</small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>
                            تنفيذ تحويل المحفظة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات مهمة
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-wallet me-2"></i>رصيد الحساب</h6>
                    <h4 class="text-primary">{{ number_format(auth()->user()->account_balance, 2) }} ريال</h4>
                </div>

                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>ملاحظات</h6>
                    <ul class="mb-0 small">
                        <li>رسوم المعالجة: 2% من المبلغ</li>
                        <li>سيتم خصم المبلغ + الرسوم من رصيدك</li>
                        <li>يمكن إلغاء التحويل قبل المعالجة</li>
                        <li>مدة المعالجة: 1-3 أيام عمل</li>
                    </ul>
                </div>

                <div class="alert alert-success">
                    <h6><i class="fas fa-shield-alt me-2"></i>الأمان</h6>
                    <p class="mb-0 small">جميع التحويلات محمية ومشفرة بأحدث تقنيات الأمان</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
