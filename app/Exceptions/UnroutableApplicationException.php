<?php

namespace App\Exceptions;

use App\Models\Staff;
use RuntimeException;

/**
 * Thrown when an application cannot be routed because the org data it depends on is missing.
 * Submission is blocked rather than silently falling back to an approver-less chain.
 */
class UnroutableApplicationException extends RuntimeException
{
    public static function staffHasNoDepartment(Staff $staff): self
    {
        return new self(
            "Staff #{$staff->staff_no} is not attached to a department, so an approval chain cannot be built. Ask HR to set the staff member's department."
        );
    }

    /**
     * The message to show the applicant, who cannot fix the underlying data themselves.
     */
    public function userMessage(): string
    {
        return 'Your staff profile is not attached to a department, so this request cannot be routed for approval. Please contact HR.';
    }
}
