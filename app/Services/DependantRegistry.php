<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\Ward;

/**
 * The rules governing who a staff member may register as a dependant, and the number each one
 * is given.
 *
 * Caps: one spouse, four biological children and two wards — six dependants beyond the spouse.
 * Parents sit outside the caps. A deceased dependant frees their slot; a rejected registration
 * never occupied one.
 *
 * Numbering: the staff number plus a letter. The spouse takes "A"; a replacement spouse takes
 * "AA", and so on, so the spouse is always identifiable by an unbroken run of A's. Everyone else
 * takes the next letter from "B". Numbers are never reused, so a dependant's number identifies
 * them for good.
 */
class DependantRegistry
{
    /**
     * How many active dependants of each relationship a staff member may hold. A relationship
     * absent from this list is uncapped.
     *
     * @var array<string, int>
     */
    public const LIMITS = [
        Ward::RELATIONSHIP_SPOUSE => 1,
        Ward::RELATIONSHIP_CHILD => 4,
        Ward::RELATIONSHIP_WARD => 2,
    ];

    /** Children and wards together, which the individual caps already imply. */
    public const COMBINED_DEPENDANT_LIMIT = 6;

    /**
     * @var array<int, string>
     */
    private const COMBINED_RELATIONSHIPS = [Ward::RELATIONSHIP_CHILD, Ward::RELATIONSHIP_WARD];

    /**
     * Why the staff member may not register this relationship, or null if they may.
     */
    public function blockedReason(Staff $staff, string $relationship): ?string
    {
        $limit = self::LIMITS[$relationship] ?? null;

        if ($limit !== null && $this->countActive($staff, $relationship) >= $limit) {
            return $this->limitMessage($relationship, $limit);
        }

        if (in_array($relationship, self::COMBINED_RELATIONSHIPS, true)
            && $this->countActive($staff, self::COMBINED_RELATIONSHIPS) >= self::COMBINED_DEPENDANT_LIMIT) {
            return 'You have reached the maximum of '.self::COMBINED_DEPENDANT_LIMIT
                .' children and wards. Ask HR to update your records if a dependant has died.';
        }

        return null;
    }

    /**
     * Dependants of the given relationship(s) that count against a cap: registered, not rejected,
     * and still living.
     *
     * @param  string|array<int, string>  $relationship
     */
    public function countActive(Staff $staff, string|array $relationship): int
    {
        return $staff->wards()
            ->whereIn('relationship', (array) $relationship)
            ->where('status', '!=', Ward::STATUS_REJECTED)
            ->whereNull('deceased_on')
            ->count();
    }

    /**
     * How many more of each relationship the staff member may register.
     *
     * @return array<string, int>
     */
    public function remainingSlots(Staff $staff): array
    {
        $remaining = [];

        foreach (self::LIMITS as $relationship => $limit) {
            $remaining[$relationship] = max(0, $limit - $this->countActive($staff, $relationship));
        }

        $combined = max(0, self::COMBINED_DEPENDANT_LIMIT - $this->countActive($staff, self::COMBINED_RELATIONSHIPS));

        foreach (self::COMBINED_RELATIONSHIPS as $relationship) {
            $remaining[$relationship] = min($remaining[$relationship], $combined);
        }

        return $remaining;
    }

    /**
     * The number for a dependant about to be registered, e.g. "UCC/1234B".
     */
    public function nextNumberFor(Staff $staff, string $relationship): string
    {
        return $staff->staff_no.($relationship === Ward::RELATIONSHIP_SPOUSE
            ? $this->nextSpouseLetter($staff)
            : $this->nextDependantLetter($staff));
    }

    /**
     * A run of A's, one longer than the longest already held. Rejected registrations release
     * their number, so a mistyped first attempt does not push the real spouse to "AA".
     */
    private function nextSpouseLetter(Staff $staff): string
    {
        $longest = 0;

        foreach ($this->assignedLetters($staff) as $letter) {
            if ($this->isSpouseLetter($letter)) {
                $longest = max($longest, strlen($letter));
            }
        }

        return str_repeat('A', $longest + 1);
    }

    /**
     * The letter after the highest one in use, starting at "B". Taking the highest rather than
     * counting keeps numbers unique even once earlier registrations have been rejected and their
     * numbers released.
     */
    private function nextDependantLetter(Staff $staff): string
    {
        $letters = array_filter($this->assignedLetters($staff), fn (string $l) => ! $this->isSpouseLetter($l));

        if ($letters === []) {
            return 'B';
        }

        usort($letters, fn (string $a, string $b) => [strlen($a), $a] <=> [strlen($b), $b]);

        return $this->advance((string) end($letters));
    }

    /**
     * The next letter in sequence, skipping any run of A's — those belong to spouses, and PHP's
     * string increment turns "Z" into "AA".
     */
    private function advance(string $letter): string
    {
        do {
            $letter++;
        } while ($this->isSpouseLetter($letter));

        return $letter;
    }

    private function isSpouseLetter(string $letter): bool
    {
        return trim($letter, 'A') === '';
    }

    /**
     * Every letter currently held by this staff member's dependants, living or not. Rejected
     * registrations hold no number and so do not appear.
     *
     * @return array<int, string>
     */
    private function assignedLetters(Staff $staff): array
    {
        $prefixLength = strlen((string) $staff->staff_no);

        return $staff->wards()
            ->whereNotNull('dependant_no')
            ->pluck('dependant_no')
            ->map(fn (string $number) => substr($number, $prefixLength))
            ->filter(fn (string $letter) => $letter !== '')
            ->values()
            ->all();
    }

    private function limitMessage(string $relationship, int $limit): string
    {
        $noun = match ($relationship) {
            Ward::RELATIONSHIP_SPOUSE => 'spouse',
            Ward::RELATIONSHIP_CHILD => 'biological children',
            Ward::RELATIONSHIP_WARD => 'wards',
            default => $relationship,
        };

        if ($relationship === Ward::RELATIONSHIP_SPOUSE) {
            return 'You already have a registered spouse. If your spouse has died, ask HR to update your records before registering another.';
        }

        return "You have reached the maximum of {$limit} {$noun}. Ask HR to update your records if a dependant has died.";
    }
}
