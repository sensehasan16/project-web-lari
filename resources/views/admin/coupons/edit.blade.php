@extends('layouts.admin')

@section('title', 'Edit Coupon')
@section('header_title', 'Coupons')

@section('content')
    <div class="mb-4">
        <h2 class="font-weight-bold text-dark mb-1" style="letter-spacing: -0.5px;">Edit Coupon: <code class="text-success">{{ $coupon->code }}</code></h2>
        <p class="text-muted small mb-0">Modify coupon validation constraints, values, or active status.</p>
    </div>

    <div class="card border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="code" class="font-weight-bold text-dark small">Coupon Code</label>
                        <input type="text" name="code" id="code"
                               class="form-control text-uppercase @error('code') is-invalid @enderror"
                               placeholder="e.g. DISCOUNT10, GORUN50"
                               value="{{ old('code', $coupon->code) }}" required style="border-radius: 6px;">
                        @error('code') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="discount_type" class="font-weight-bold text-dark small">Discount Type</label>
                        <select name="discount_type" id="discount_type" class="form-control @error('discount_type') is-invalid @enderror" required style="border-radius: 6px;">
                            <option value="flat" {{ old('discount_type', $coupon->discount_type) === 'flat' ? 'selected' : '' }}>Flat Amount (Rp)</option>
                            <option value="percent" {{ old('discount_type', $coupon->discount_type) === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                        </select>
                        @error('discount_type') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row mt-2">
                    <div class="form-group col-md-6">
                        <label for="discount_value" class="font-weight-bold text-dark small">Discount Value</label>
                        <input type="number" min="0" step="any" name="discount_value" id="discount_value"
                               class="form-control @error('discount_value') is-invalid @enderror"
                               placeholder="e.g. 50000 or 10"
                               value="{{ old('discount_value', (float) $coupon->discount_value) }}" required style="border-radius: 6px;">
                        @error('discount_value') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group col-md-6 d-flex align-items-end">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="is_active">Activate Coupon</label>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-2">
                    <label for="description" class="font-weight-bold text-dark small">Description (Optional)</label>
                    <input type="text" name="description" id="description"
                           class="form-control @error('description') is-invalid @enderror"
                           placeholder="Describe the coupon, e.g. Special Discount for Early Bird"
                           value="{{ old('description', $coupon->description) }}" style="border-radius: 6px;">
                    @error('description') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                </div>

                <div class="form-row mt-2">
                    <div class="form-group col-md-6">
                        <label for="valid_from" class="font-weight-bold text-dark small">Valid From (Optional)</label>
                        <input type="date" name="valid_from" id="valid_from"
                               class="form-control @error('valid_from') is-invalid @enderror"
                               value="{{ old('valid_from', $coupon->valid_from ? $coupon->valid_from->format('Y-m-d') : '') }}" style="border-radius: 6px;">
                        @error('valid_from') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="valid_until" class="font-weight-bold text-dark small">Valid Until (Optional)</label>
                        <input type="date" name="valid_until" id="valid_until"
                               class="form-control @error('valid_until') is-invalid @enderror"
                               value="{{ old('valid_until', $coupon->valid_until ? $coupon->valid_until->format('Y-m-d') : '') }}" style="border-radius: 6px;">
                        @error('valid_until') <span class="invalid-feedback font-weight-bold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-brand mr-2"><i class="fas fa-save mr-1"></i> Update Coupon</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-light font-weight-bold text-muted px-4 py-2" style="border-radius: 6px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
