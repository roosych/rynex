{{-- Booking form fields shared by /book-service, service pages and the home page.
     Brands, ZIP codes and services come from the admin; loaded here when the page didn't pass them. --}}
@php
    $brands   ??= \App\Models\Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
    $zipCodes ??= \App\Models\ZipCode::where('is_active', true)->orderBy('sort_order')->orderBy('code')->get();
    $services ??= \App\Models\Service::where('is_active', true)->orderBy('sort_order')->get();
@endphp
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<style>
    .contact-info { padding: 60px 0 30px; }
    .book-appointment { padding: 80px 0; margin-bottom: 100px; }
    .contact-info-item {
        background: var(--white-color); border-radius: 16px; padding: 24px 22px; margin-bottom: 16px;
        display: flex; align-items: flex-start; gap: 18px;
        box-shadow: 0 4px 28px rgba(0,0,0,0.07); border-bottom: 3px solid var(--accent-color);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .contact-info-item:hover { transform: translateY(-4px); box-shadow: 0 10px 40px rgba(0,0,0,0.13); }
    .contact-info-item .icon-box { background: var(--accent-color); border-radius: 12px; width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; }
    .contact-info-item .icon-box img { width: 100%; max-width: 24px; filter: brightness(0) invert(1); }
    .contact-info-content h3 { color: var(--accent-color); font-size: 18px; font-weight: 700; text-transform: capitalize; margin-bottom: 6px; }
    .contact-info-content p { color: var(--text-color); margin: 0 0 3px; font-size: 0.95rem; }
    .contact-info-content p a { color: var(--text-color); transition: color 0.25s ease; }
    .contact-info-content p a:hover { color: var(--accent-color); }

    /* Success modal */
    .booking-modal-overlay {
        display: none;
        position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,0.55);
        align-items: center; justify-content: center;
        padding: 20px;
    }
    .booking-modal-overlay.is-open { display: flex; }
    .booking-modal-box {
        background: var(--white-color, #fff);
        border-radius: 20px;
        padding: 48px 40px 40px;
        max-width: 440px; width: 100%;
        text-align: center;
        box-shadow: 0 24px 80px rgba(0,0,0,0.18);
        animation: modalIn 0.35s cubic-bezier(.34,1.56,.64,1) both;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.85) translateY(30px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .booking-modal-icon {
        width: 72px; height: 72px;
        margin: 0 auto 24px;
        color: var(--accent-color, #e63946);
    }
    .booking-modal-icon svg { width: 100%; height: 100%; }
    .booking-modal-box h3 {
        font-size: 1.6rem; font-weight: 700;
        color: var(--heading-color, #1a1a2e);
        margin-bottom: 12px;
    }
    .booking-modal-box p {
        color: var(--text-color, #555);
        line-height: 1.65;
        margin-bottom: 28px;
    }
    .booking-modal-close { display: inline-flex; }

    /* Select2 — точное соответствие .book-appointment-form .form-control */
    .select2-container { width: 100% !important; }

    .select2-container--default .select2-selection--single {
        height: auto;
        padding: 17px 44px 17px 20px;
        border: 1px solid var(--divider-color);
        border-radius: 14px;
        background-color: var(--white-color);
        font-size: 16px;
        font-weight: 400;
        line-height: 1.5em;
        color: var(--text-color);
        opacity: 0.5;
        box-shadow: none;
        outline: none;
        transition: opacity 0.2s, border-color 0.2s;
    }
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        opacity: 1;
        border-color: var(--accent-color);
    }
    /* Если значение выбрано — убираем приглушение */
    .select2-container--default.select2-container--below .select2-selection--single:not(:has(.select2-selection__placeholder)),
    .select2-container--default.select2-container--above .select2-selection--single:not(:has(.select2-selection__placeholder)) {
        opacity: 1;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 1.5em;
        padding: 0;
        color: var(--text-color);
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: var(--text-color);
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        top: 0;
        right: 18px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: var(--text-color) transparent transparent transparent;
        opacity: 0.5;
    }
    .select2-container--default.select2-container--open .select2-selection__arrow b {
        border-color: transparent transparent var(--accent-color) transparent;
        opacity: 1;
    }

    /* Dropdown */
    .select2-dropdown {
        border: 1px solid var(--divider-color);
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.10);
        overflow: hidden;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 10px 12px 6px;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        padding: 10px 14px;
        border: 1px solid var(--divider-color);
        border-radius: 8px;
        font-size: 15px;
        color: var(--text-color);
        outline: none;
        width: 100%;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--accent-color);
    }
    .select2-results__options {
        max-height: 220px;
    }
    .select2-container--default .select2-results__option {
        padding: 10px 16px;
        font-size: 15px;
        color: var(--text-color);
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--accent-color);
        color: #fff;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: rgba(0,0,0,0.04);
        color: var(--accent-color);
        font-weight: 500;
    }
</style>
@endpush

@if ($errors->any())
<div class="booking-form-alert" role="alert">
    <strong>We couldn't send your request. Please fix:</strong>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<form id="appointmentForm" action="{{ route('booking.store') }}" method="POST" data-toggle="validator">
    @csrf
    @include('partials.spam-trap', ['hpId' => $hpId ?? 'booking'])
    <div class="row">
        <div class="form-group col-md-6 mb-4">
            <input type="text" name="name" class="form-control" placeholder="Full Name Here" value="{{ old('name') }}" required data-required-error="Please enter your name.">
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-6 mb-4">
            <input type="text" id="phone_input" name="phone" class="form-control" placeholder="(555) 555-5555" value="{{ old('phone') }}" required data-required-error="Please enter your phone number.">
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-6 mb-4">
            <select id="brand_select" name="brand" class="form-control" required data-required-error="Please select a brand.">
                <option value="" disabled selected>Select brand</option>
                @foreach($brands as $brand)
                <option value="{{ $brand->name }}" {{ old('brand') == $brand->name ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
                @endforeach
            </select>
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-6 mb-4">
            <select id="service_select" name="service" class="form-control" required data-required-error="Please select an appliance.">
                <option value="" disabled selected>Select appliance</option>
                @foreach($services as $svc)
                <option value="{{ $svc->title }}" {{ old('service') == $svc->title ? 'selected' : '' }}>{{ $svc->title }}</option>
                @endforeach
                <option value="Other Appliance" {{ old('service') == 'Other Appliance' ? 'selected' : '' }}>Other Appliance</option>
            </select>
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-6 mb-4">
            <select id="zip_code_select" name="zip_code" class="form-control" required data-required-error="Please select your ZIP code.">
                <option value="" disabled selected>Select ZIP Code</option>
                @foreach($zipCodes as $zip)
                <option value="{{ $zip->code }}" {{ old('zip_code') == $zip->code ? 'selected' : '' }}>
                    {{ $zip->code }}{{ $zip->neighborhood ? ' — ' . $zip->neighborhood : '' }}
                </option>
                @endforeach
            </select>
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-6 mb-4">
            <input type="text" id="date_input" name="date" class="form-control" placeholder="MM/DD/YYYY" value="{{ old('date') }}" required data-required-error="Please choose a preferred date." autocomplete="off">
            <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-md-12 mb-5">
            <textarea name="message" class="form-control" rows="4" placeholder="Describe the issue with your appliance...">{{ old('message') }}</textarea>
        </div>
        <div class="col-md-12">
            <button type="submit" class="btn-default"><span>send request</span></button>
        </div>
    </div>
</form>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/inputmask@5.0.9/dist/inputmask.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Open success modal if present
    var modal = document.getElementById('booking-success-modal');
    if (modal) {
        modal.classList.add('is-open');
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.classList.remove('is-open');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') modal.classList.remove('is-open');
        });
    }

    // Phone mask — US format (555) 555-5555
    Inputmask('(999) 999-9999').mask(document.getElementById('phone_input'));

    // Date picker — US format MM/DD/YYYY, consistent regardless of browser/OS locale
    flatpickr('#date_input', {
        dateFormat: 'm/d/Y',
        minDate: 'today',
        disableMobile: true,
    });

    $('#service_select').select2({
        placeholder: 'Select appliance',
        minimumResultsForSearch: Infinity,
        width: '100%',
        dropdownParent: $('#service_select').parent(),
    });

    $('#brand_select').select2({
        placeholder: 'Select brand',
        width: '100%',
        dropdownParent: $('#brand_select').parent(),
    });

    $('#zip_code_select').select2({
        placeholder: 'Select ZIP Code',
        width: '100%',
        dropdownParent: $('#zip_code_select').parent(),
    });
});
</script>
@endpush
