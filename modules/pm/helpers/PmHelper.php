<?php

declare(strict_types=1);

namespace app\modules\pm\helpers;

use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use Yii;
use yii\helpers\Html;

final class PmHelper
{
    public static function projectStatusBadge(string $status): string
    {
        return self::badge(Project::statuses()[$status] ?? $status, match ($status) {
            Project::STATUS_ACTIVE => 'text-bg-success',
            Project::STATUS_PLANNING => 'text-bg-info',
            Project::STATUS_ON_HOLD => 'text-bg-warning',
            Project::STATUS_COMPLETED => 'text-bg-primary',
            Project::STATUS_CANCELED => 'text-bg-secondary',
            default => 'text-bg-light',
        });
    }

    public static function taskStatusBadge(string $status): string
    {
        return self::badge(Task::statuses()[$status] ?? $status, match ($status) {
            Task::STATUS_BACKLOG => 'text-bg-secondary',
            Task::STATUS_TODO => 'text-bg-info',
            Task::STATUS_DOING => 'text-bg-warning',
            Task::STATUS_REVIEW => 'text-bg-primary',
            Task::STATUS_DONE => 'text-bg-success',
            default => 'text-bg-light',
        });
    }

    public static function priorityBadge(string $priority): string
    {
        return self::badge(Project::priorities()[$priority] ?? $priority, match ($priority) {
            Project::PRIORITY_LOW => 'text-bg-secondary',
            Project::PRIORITY_MEDIUM => 'text-bg-info',
            Project::PRIORITY_HIGH => 'text-bg-warning',
            Project::PRIORITY_URGENT => 'text-bg-danger',
            default => 'text-bg-light',
        });
    }

    public static function money(float|int|string|null $amount): string
    {
        return Yii::$app->formatter->asCurrency((float) $amount, 'THB');
    }

    public static function date(?string $date): string
    {
        return $date ? Yii::$app->formatter->asDate($date, 'medium') : '-';
    }

    public static function datetime(int|string|null $timestamp): string
    {
        return $timestamp ? Yii::$app->formatter->asDatetime((int) $timestamp, 'short') : '-';
    }

    public static function assigneeAvatar(?string $name, ?string $color): string
    {
        if (!$name) {
            return Html::tag('span', '-', ['class' => 'text-body-secondary']);
        }

        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = strtoupper(substr($parts[0] ?? $name, 0, 1) . substr($parts[1] ?? '', 0, 1));

        return Html::tag(
            'span',
            Html::encode($initials),
            [
                'class' => 'pm-avatar',
                'style' => 'background-color:' . Html::encode($color ?: '#2563eb'),
                'title' => $name,
            ],
        );
    }

    public static function dueTone(?string $date, string $status): string
    {
        if (!$date || $status === Task::STATUS_DONE) {
            return 'text-body-secondary';
        }

        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+7 days'));

        if ($date < $today) {
            return 'text-danger fw-semibold';
        }

        if ($date <= $soon) {
            return 'text-warning fw-semibold';
        }

        return 'text-body-secondary';
    }

    public static function progressClass(int $progress): string
    {
        return match (true) {
            $progress >= 80 => 'bg-success',
            $progress >= 50 => 'bg-primary',
            $progress >= 25 => 'bg-warning',
            default => 'bg-danger',
        };
    }

    private static function badge(string $label, string $class): string
    {
        return Html::tag('span', Html::encode($label), ['class' => 'badge ' . $class]);
    }
}
