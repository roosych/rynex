{{-- Invisible anti-spam fields for public forms (checked in BookingController::isSpam):
     a honeypot humans never see or fill, and an encrypted render time so forms posted
     faster than a person can type are dropped. --}}
<div class="form-hp" aria-hidden="true">
    <label for="contact_ref_{{ $hpId ?? 'f' }}">Leave this field empty</label>
    <input type="text" id="contact_ref_{{ $hpId ?? 'f' }}" name="contact_ref" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="form_ts" value="{{ encrypt(now()->timestamp) }}">
