<?php

declare(strict_types=1);

namespace ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases;

/**
 * Issues a unique booking reference (PNR) and marks the booking as confirmed.
 */
final class IssueBookingReferenceUseCase
{
    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function execute(array $data): array
    {
        $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        $data['bookingReference'] = 'BAF-' . $code;
        $data['bookingStatus'] = 'CONFIRMED';
        $data['issuedAt'] = gmdate('Y-m-d\TH:i:s\Z');

        return $data;
    }
}
