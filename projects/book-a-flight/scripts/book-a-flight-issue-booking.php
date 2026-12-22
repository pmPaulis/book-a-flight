<?php

declare(strict_types=1);

use ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases\IssueBookingReferenceUseCase;

$useCase = new IssueBookingReferenceUseCase();

return $useCase->execute(is_array($data ?? null) ? $data : []);
