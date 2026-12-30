<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

/**
 * `certificate.expiring`: the certificate expires soon, on its `validUntil`: raised 30 days and 7
 * days before, unless the issuer has another certificate that lasts longer. `data` is the
 * Certificate.
 */
final class CertificateExpiring extends CertificateWebhookEvent
{
    public const TYPE = 'certificate.expiring';
}
