<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

/**
 * `certificate.expired`: the certificate expired, on its `validUntil`, and no longer signs, and
 * the issuer has no other certificate that lasts longer. `data` is the Certificate.
 */
final class CertificateExpired extends CertificateWebhookEvent
{
    public const TYPE = 'certificate.expired';
}
