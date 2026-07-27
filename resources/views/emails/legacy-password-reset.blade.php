<p>Dear {{ $name }},</p>

<p>We received a request to reset the password for your University of Cape Coast HR account.</p>

<p>
    <a href="{{ $resetUrl }}"
        style="display:inline-block;padding:10px 18px;background:#1a237e;color:#fff;text-decoration:none;border-radius:6px">
        Reset your password
    </a>
</p>

<p>Or paste this link into your browser:<br>{{ $resetUrl }}</p>

<p>This link expires in 60 minutes and can be used once. If you did not request a reset, you can ignore this email —
    your password will not change.</p>

<p>University of Cape Coast — Human Resource</p>
