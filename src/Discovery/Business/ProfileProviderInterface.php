<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Business;

use Sylius\UcpPlugin\Model\Profile;

interface ProfileProviderInterface
{
    public function getProfile(): Profile;
}
