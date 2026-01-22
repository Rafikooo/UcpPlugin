<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

/**
 * UCP response status values.
 */
enum ResponseStatus: string
{
    case RequiresEscalation = 'requires_escalation';
    // Add other statuses as needed from spec
}
