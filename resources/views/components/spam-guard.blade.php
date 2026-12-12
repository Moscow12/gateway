{{-- Anti-spam fields: a honeypot that bots fill in, plus a signed render timestamp. See App\Support\SpamGuard. --}}
<div aria-hidden="true" style="position:absolute!important;left:-10000px!important;top:auto!important;width:1px!important;height:1px!important;overflow:hidden!important;">
    <label for="{{ \App\Support\SpamGuard::HONEYPOT_FIELD }}">Leave this field empty</label>
    <input type="text" id="{{ \App\Support\SpamGuard::HONEYPOT_FIELD }}" name="{{ \App\Support\SpamGuard::HONEYPOT_FIELD }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Support\SpamGuard::TOKEN_FIELD }}" value="{{ \App\Support\SpamGuard::token() }}">
