<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

/**
 * `export.completed`: the export's ZIP is ready. Flashpi::exports()->downloadLink() gives a link
 * to it that works for 5 minutes (fetch it without the API key), until the export expires 7 days
 * later. `data` is the Export.
 */
final class ExportCompleted extends ExportWebhookEvent
{
    public const TYPE = 'export.completed';
}
