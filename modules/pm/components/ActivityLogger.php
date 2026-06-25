<?php

declare(strict_types=1);

namespace app\modules\pm\components;

use app\modules\pm\models\Activity;
use Throwable;

final class ActivityLogger
{
    public static function log(string $entityType, int $entityId, string $action, string $message): void
    {
        try {
            $activity = new Activity([
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'action' => $action,
                'message' => $message,
            ]);
            $activity->save(false);
        } catch (Throwable) {
            // Activity history should never block the primary action.
        }
    }
}
