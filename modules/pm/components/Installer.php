<?php

declare(strict_types=1);

namespace app\modules\pm\components;

use app\modules\pm\models\Activity;
use app\modules\pm\models\Comment;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;
use Yii;
use yii\db\Connection;
use yii\helpers\FileHelper;

final class Installer
{
    public static function ensureInstalled(): void
    {
        FileHelper::createDirectory(Yii::getAlias('@app/modules/pm/data'));

        $db = Yii::$app->get('pmDb');
        $db->open();

        self::createTables($db);
        self::seed($db);
    }

    private static function createTables(Connection $db): void
    {
        if (!self::hasTable($db, TeamMember::tableName())) {
            $db->createCommand()->createTable(TeamMember::tableName(), [
                'id' => 'pk',
                'name' => 'string(160) NOT NULL',
                'role' => 'string(160) NOT NULL',
                'email' => 'string(160) NOT NULL',
                'phone' => 'string(160) NULL',
                'avatar_color' => 'string(16) NOT NULL DEFAULT "#2563eb"',
                'status' => 'string(32) NOT NULL DEFAULT "active"',
                'created_at' => 'integer NOT NULL',
                'updated_at' => 'integer NOT NULL',
            ])->execute();
            self::index($db, 'idx_pm_member_email', TeamMember::tableName(), 'email', true);
            self::index($db, 'idx_pm_member_status', TeamMember::tableName(), 'status');
        }

        if (!self::hasTable($db, Project::tableName())) {
            $db->createCommand()->createTable(Project::tableName(), [
                'id' => 'pk',
                'name' => 'string(160) NOT NULL',
                'client' => 'string(160) NULL',
                'description' => 'text NULL',
                'status' => 'string(32) NOT NULL DEFAULT "planning"',
                'priority' => 'string(32) NOT NULL DEFAULT "medium"',
                'start_date' => 'date NULL',
                'due_date' => 'date NULL',
                'budget' => 'decimal(12,2) NOT NULL DEFAULT 0',
                'progress' => 'integer NOT NULL DEFAULT 0',
                'created_at' => 'integer NOT NULL',
                'updated_at' => 'integer NOT NULL',
            ])->execute();
            self::index($db, 'idx_pm_project_status', Project::tableName(), 'status');
            self::index($db, 'idx_pm_project_due_date', Project::tableName(), 'due_date');
        }

        if (!self::hasTable($db, Task::tableName())) {
            $db->createCommand()->createTable(Task::tableName(), [
                'id' => 'pk',
                'project_id' => 'integer NOT NULL',
                'assigned_to' => 'integer NULL',
                'title' => 'string(180) NOT NULL',
                'description' => 'text NULL',
                'status' => 'string(32) NOT NULL DEFAULT "todo"',
                'priority' => 'string(32) NOT NULL DEFAULT "medium"',
                'start_date' => 'date NULL',
                'due_date' => 'date NULL',
                'estimate_hours' => 'decimal(8,2) NOT NULL DEFAULT 0',
                'spent_hours' => 'decimal(8,2) NOT NULL DEFAULT 0',
                'labels' => 'string(180) NULL',
                'sort_order' => 'integer NOT NULL DEFAULT 0',
                'completed_at' => 'integer NULL',
                'created_at' => 'integer NOT NULL',
                'updated_at' => 'integer NOT NULL',
            ])->execute();
            self::index($db, 'idx_pm_task_project', Task::tableName(), 'project_id');
            self::index($db, 'idx_pm_task_assignee', Task::tableName(), 'assigned_to');
            self::index($db, 'idx_pm_task_status', Task::tableName(), 'status');
            self::index($db, 'idx_pm_task_due_date', Task::tableName(), 'due_date');
        }

        if (!self::hasTable($db, Comment::tableName())) {
            $db->createCommand()->createTable(Comment::tableName(), [
                'id' => 'pk',
                'entity_type' => 'string(32) NOT NULL',
                'entity_id' => 'integer NOT NULL',
                'author_name' => 'string(120) NOT NULL',
                'body' => 'text NOT NULL',
                'created_at' => 'integer NOT NULL',
            ])->execute();
            self::index($db, 'idx_pm_comment_entity', Comment::tableName(), ['entity_type', 'entity_id']);
        }

        if (!self::hasTable($db, Activity::tableName())) {
            $db->createCommand()->createTable(Activity::tableName(), [
                'id' => 'pk',
                'entity_type' => 'string(40) NOT NULL',
                'entity_id' => 'integer NOT NULL',
                'action' => 'string(60) NOT NULL',
                'message' => 'text NOT NULL',
                'created_at' => 'integer NOT NULL',
            ])->execute();
            self::index($db, 'idx_pm_activity_entity', Activity::tableName(), ['entity_type', 'entity_id']);
            self::index($db, 'idx_pm_activity_created', Activity::tableName(), 'created_at');
        }
    }

    private static function seed(Connection $db): void
    {
        if ((int) TeamMember::find()->count() === 0) {
            $now = time();
            $db->createCommand()->batchInsert(TeamMember::tableName(), [
                'name',
                'role',
                'email',
                'phone',
                'avatar_color',
                'status',
                'created_at',
                'updated_at',
            ], [
                ['Narin Chai', 'Project Manager', 'narin@example.test', '081-000-1100', '#0f766e', TeamMember::STATUS_ACTIVE, $now, $now],
                ['Mali Saeng', 'UX Designer', 'mali@example.test', '081-000-2200', '#7c3aed', TeamMember::STATUS_ACTIVE, $now, $now],
                ['Krit Wong', 'Backend Developer', 'krit@example.test', '081-000-3300', '#2563eb', TeamMember::STATUS_ACTIVE, $now, $now],
                ['Pim Arun', 'QA Engineer', 'pim@example.test', '081-000-4400', '#d97706', TeamMember::STATUS_ACTIVE, $now, $now],
            ])->execute();
        }

        if ((int) Project::find()->count() > 0) {
            return;
        }

        $now = time();
        $members = TeamMember::find()->select(['id', 'email'])->indexBy('email')->column();

        $db->createCommand()->batchInsert(Project::tableName(), [
            'name',
            'client',
            'description',
            'status',
            'priority',
            'start_date',
            'due_date',
            'budget',
            'progress',
            'created_at',
            'updated_at',
        ], [
            [
                'Website Redesign',
                'Acme Retail',
                'Refresh the public website with a clearer content structure, responsive UI, and improved conversion path.',
                Project::STATUS_ACTIVE,
                Project::PRIORITY_HIGH,
                self::date(-12),
                self::date(28),
                180000,
                35,
                $now - 7200,
                $now - 900,
            ],
            [
                'Internal PM Rollout',
                'Operations',
                'Pilot project management workflows for planning, execution, reporting, and cross-team visibility.',
                Project::STATUS_PLANNING,
                Project::PRIORITY_MEDIUM,
                self::date(3),
                self::date(45),
                95000,
                10,
                $now - 6800,
                $now - 1200,
            ],
            [
                'Mobile QA Sprint',
                'Product Team',
                'Stabilize the mobile backlog before release candidate review.',
                Project::STATUS_ACTIVE,
                Project::PRIORITY_URGENT,
                self::date(-8),
                self::date(10),
                62000,
                70,
                $now - 6400,
                $now - 600,
            ],
        ])->execute();

        $projects = Project::find()->select(['id', 'name'])->indexBy('name')->column();

        $db->createCommand()->batchInsert(Task::tableName(), [
            'project_id',
            'assigned_to',
            'title',
            'description',
            'status',
            'priority',
            'start_date',
            'due_date',
            'estimate_hours',
            'spent_hours',
            'labels',
            'sort_order',
            'completed_at',
            'created_at',
            'updated_at',
        ], [
            [$projects['Website Redesign'], $members['mali@example.test'] ?? null, 'Map landing page wireframes', 'Create responsive wireframes for home and service pages.', Task::STATUS_DONE, Task::PRIORITY_HIGH, self::date(-10), self::date(-3), 10, 11, 'Design', 10, $now - 86400, $now - 6000, $now - 5400],
            [$projects['Website Redesign'], $members['krit@example.test'] ?? null, 'Build project pages', 'Implement project listing and detail page templates.', Task::STATUS_DOING, Task::PRIORITY_HIGH, self::date(-2), self::date(7), 18, 8, 'Frontend,Backend', 20, null, $now - 5000, $now - 800],
            [$projects['Website Redesign'], $members['narin@example.test'] ?? null, 'Review launch checklist', 'Confirm tracking, content owners, SEO metadata, and rollback plan.', Task::STATUS_REVIEW, Task::PRIORITY_MEDIUM, self::date(4), self::date(12), 6, 0, 'Launch', 30, null, $now - 4200, $now - 700],
            [$projects['Internal PM Rollout'], $members['narin@example.test'] ?? null, 'Define project intake workflow', 'Create stages, acceptance criteria, and handoff rules.', Task::STATUS_TODO, Task::PRIORITY_MEDIUM, self::date(3), self::date(15), 8, 0, 'Process', 10, null, $now - 4000, $now - 1400],
            [$projects['Internal PM Rollout'], $members['pim@example.test'] ?? null, 'Prepare UAT checklist', 'Build a checklist for pilot users to validate project/task operations.', Task::STATUS_BACKLOG, Task::PRIORITY_LOW, null, self::date(22), 5, 0, 'QA', 20, null, $now - 3600, $now - 1300],
            [$projects['Mobile QA Sprint'], $members['pim@example.test'] ?? null, 'Regression pass on checkout', 'Run checkout regression and capture blockers with reproducible notes.', Task::STATUS_DOING, Task::PRIORITY_URGENT, self::date(-2), self::date(2), 14, 6, 'QA,Mobile', 10, null, $now - 3500, $now - 300],
            [$projects['Mobile QA Sprint'], $members['krit@example.test'] ?? null, 'Fix API retry state', 'Resolve retry-state issue found in flaky mobile network tests.', Task::STATUS_TODO, Task::PRIORITY_HIGH, self::date(1), self::date(5), 8, 0, 'Backend', 20, null, $now - 3300, $now - 200],
        ])->execute();

        $firstTaskId = (int) Task::find()->select('id')->orderBy(['id' => SORT_ASC])->scalar();

        $db->createCommand()->batchInsert(Comment::tableName(), [
            'entity_type',
            'entity_id',
            'author_name',
            'body',
            'created_at',
        ], [
            [Comment::ENTITY_PROJECT, $projects['Website Redesign'], 'Narin', 'Kickoff completed. The next focus is moving the project pages into review.', $now - 3000],
            [Comment::ENTITY_TASK, $firstTaskId, 'Mali', 'Wireframes are ready for stakeholder review and can be reused for the service detail pages.', $now - 2500],
        ])->execute();

        $db->createCommand()->batchInsert(Activity::tableName(), [
            'entity_type',
            'entity_id',
            'action',
            'message',
            'created_at',
        ], [
            [Activity::ENTITY_PROJECT, $projects['Website Redesign'], 'created', 'Project created with initial delivery plan.', $now - 7200],
            [Activity::ENTITY_PROJECT, $projects['Website Redesign'], 'updated', 'Progress updated after design review.', $now - 900],
            [Activity::ENTITY_TASK, $firstTaskId, 'completed', 'Task marked as done.', $now - 86400],
        ])->execute();
    }

    private static function hasTable(Connection $db, string $tableName): bool
    {
        return $db->schema->getTableSchema($tableName, true) !== null;
    }

    private static function index(Connection $db, string $name, string $table, string|array $columns, bool $unique = false): void
    {
        $db->createCommand()->createIndex($name, $table, $columns, $unique)->execute();
    }

    private static function date(int $offsetDays): string
    {
        $prefix = $offsetDays >= 0 ? '+' : '';

        return date('Y-m-d', strtotime($prefix . $offsetDays . ' days'));
    }
}
