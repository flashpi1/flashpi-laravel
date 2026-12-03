<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

/**
 * `export.failed`: Flashpi could not build the export; its `failureCode` says why, and another
 * export of the same dates can be created. `data` is the Export.
 */
final class ExportFailed extends ExportWebhookEvent
{
    public const TYPE = 'export.failed';
}
