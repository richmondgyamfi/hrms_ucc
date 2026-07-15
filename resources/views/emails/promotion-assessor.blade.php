<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <p>Dear {{ $assessorName }},</p>

    <p>
        You have been invited to serve as an assessor for a staff promotion application at the
        University of Cape Coast. Your independent review is required before a decision is taken.
    </p>

    <p>
        Please use the secure link below to submit your assessment and recommendation:
    </p>

    <p>
        <a href="{{ $reviewUrl }}"
            style="display: inline-block; padding: 10px 18px; background: #1e3a8a; color: #ffffff; text-decoration: none; border-radius: 6px;">
            Submit your assessment
        </a>
    </p>

    <p style="font-size: 13px; color: #6b7280;">
        If the button does not work, copy and paste this URL into your browser:<br>
        {{ $reviewUrl }}
    </p>

    <p>Thank you for your service,<br>UCC Human Resource</p>
</body>
</html>
