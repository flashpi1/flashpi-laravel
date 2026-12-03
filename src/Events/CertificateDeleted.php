<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

/**
 * `certificate.deleted`: the certificate was deleted: its .p12 and password are erased and it
 * never signs again; its public data (subject, serial number, fingerprint, validity) stays.
 * `data` is the Certificate, with the status `deleted` and its `deletedAt`.
 */
final class CertificateDeleted extends CertificateWebhookEvent
{
    public const TYPE = 'certificate.deleted';
}
