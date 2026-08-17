{{-- Partial ini dipakai bersama oleh create.blade.php & edit.blade.php --}}

<div class="form-group">
    <label for="name">Nama Event</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $event->name ?? '') }}" required>
    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea name="description" id="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description ?? '') }}</textarea>
    @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="event_date">Tanggal &amp; Waktu</label>
        <input type="datetime-local" name="event_date" id="event_date"
               class="form-control @error('event_date') is-invalid @enderror"
               value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required>
        @error('event_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    <div class="form-group col-md-4">
        <label for="max_quota">Kuota Maksimal</label>
        <input type="number" min="1" name="max_quota" id="max_quota"
               class="form-control @error('max_quota') is-invalid @enderror"
               value="{{ old('max_quota', $event->max_quota ?? '') }}" required>
        @error('max_quota') <span class="invalid-feedback">{{ $message }}</span> @enderror
        <small class="form-text text-muted">
            Kuota awal pembuatan event.
        </small>
    </div>

    <div class="form-group col-md-4">
        <label for="price">Harga Pendaftaran (Rp)</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Rp</span>
            </div>
            <input type="number" min="0" step="1000" name="price" id="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', isset($event) ? (int) $event->price : '') }}" placeholder="Contoh: 150000" required>
        </div>
        @error('price') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
        <small class="form-text text-muted">Nominal tanpa pemisah ribuan.</small>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="city_id">Kota</label>
        <select name="city_id" id="city_id" class="form-control @error('city_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kota --</option>
            @foreach ($cities as $city)
                <option value="{{ $city->id }}"
                    {{ (int) old('city_id', $event->city_id ?? '') === $city->id ? 'selected' : '' }}>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
        @error('city_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    <div class="form-group col-md-6">
        <label for="category_id">Jenis Event</label>
        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Event --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ (int) old('category_id', $event->category_id ?? '') === $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>
</div>

<div class="card mb-4 border-light shadow-sm">
    <div class="card-header bg-light">
        <h6 class="mb-0 font-weight-bold"><i class="fas fa-ticket-alt mr-1"></i> Kupon yang Berlaku</h6>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse ($coupons as $coupon)
                <div class="col-md-3 col-sm-6 mb-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" 
                               id="coupon_{{ $coupon->id }}" 
                               name="coupons[]" 
                               value="{{ $coupon->id }}"
                               {{ (isset($event) && $event->coupons->contains($coupon->id)) || (is_array(old('coupons')) && in_array($coupon->id, old('coupons'))) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="coupon_{{ $coupon->id }}">
                            <code class="text-primary font-weight-bold">{{ $coupon->code }}</code> 
                            <span class="text-muted small">
                                ({{ $coupon->discount_type === 'percent' ? $coupon->discount_value.'%' : 'Rp '.number_format($coupon->discount_value, 0, ',', '.') }})
                            </span>
                        </label>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted mb-0 small">Belum ada kupon aktif yang terdaftar. <a href="{{ route('admin.coupons.create') }}" target="_blank">Buat kupon baru <i class="fas fa-external-link-alt ml-1"></i></a></p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@if (isset($event))
    <div class="form-group">
        <label for="remaining_quota">Sisa Kuota</label>
        <input type="number" min="0" name="remaining_quota" id="remaining_quota"
               class="form-control @error('remaining_quota') is-invalid @enderror"
               value="{{ old('remaining_quota', $event->remaining_quota) }}" required>
        @error('remaining_quota') <span class="invalid-feedback">{{ $message }}</span> @enderror
        <small class="form-text text-muted">Hanya bisa disesuaikan saat mengedit event yang sudah ada.</small>
    </div>
@endif
