<?php

declare(strict_types=1);

namespace Flashpi\Laravel\Events;

use Flashpi\Types\ApiTypes;

/**
 * An event about a bulk export of an issuer's documents (the SDK's ExportEventType). `data` is
 * the Export as the API returned it when the event happened, never a link to its ZIP: ask
 * Flashpi::exports()->downloadLink() for one.
 *
 * A base class for typing, never dispatched itself: Laravel does not run its listeners (see
 * WebhookEvent).
 *
 * @phpstan-import-type Export from ApiTypes
 *
 * @extends WebhookEvent<Export>
 */
abstract class ExportWebhookEvent extends WebhookEvent {}
