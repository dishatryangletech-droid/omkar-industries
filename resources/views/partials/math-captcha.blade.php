@php
    $captchaKey = $captchaKey ?? 'default';
    $captchaQuestion = \App\Support\MathCaptcha::getQuestion($captchaKey);
    $captchaId = 'captcha_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $captchaKey);
@endphp

{{-- Honeypot field (hidden from humans, traps automated bots) --}}
<div style="position: absolute; left: -9999px; top: -9999px; height: 0; overflow: hidden;" aria-hidden="true">
    <label for="{{ $captchaId }}_hp">Website</label>
    <input type="text" id="{{ $captchaId }}_hp" name="website_url" value="" tabindex="-1" autocomplete="off">
</div>

<div class="math-captcha-box mb-3 p-3 rounded border" style="background: #f8f9fa;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label for="{{ $captchaId }}_input" class="form-label mb-0 fw-semibold" style="color: #222; font-size: 0.92rem;">
            Security Check: <span id="{{ $captchaId }}_question" class="text-danger fw-bold">{{ $captchaQuestion }}</span> <span class="text-danger">*</span>
        </label>
        <button type="button"
                class="btn btn-sm btn-outline-secondary py-0 px-2"
                onclick="refreshMathCaptcha('{{ $captchaKey }}', '{{ $captchaId }}')"
                title="Refresh security question"
                style="font-size: 0.78rem;">
            &#x21bb; Refresh
        </button>
    </div>
    <input type="number"
           id="{{ $captchaId }}_input"
           name="captcha_answer"
           class="form-control @error('captcha_answer') is-invalid @enderror"
           placeholder="Enter answer"
           min="0"
           max="100"
           inputmode="numeric"
           required>
    @error('captcha_answer')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
    @enderror
</div>

@once
<script>
function refreshMathCaptcha(key, idPrefix) {
    fetch('{{ url("/captcha/refresh") }}/' + encodeURIComponent(key), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data && data.question) {
            var qEl = document.getElementById(idPrefix + '_question');
            var iEl = document.getElementById(idPrefix + '_input');
            if (qEl) qEl.textContent = data.question;
            if (iEl) { iEl.value = ''; iEl.focus(); }
        }
    })
    .catch(function() {});
}
</script>
@endonce
