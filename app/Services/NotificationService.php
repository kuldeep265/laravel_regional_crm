<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function send(
        int    $userId,
        string $type,
        string $title,
        string $message,
        string $link = null,
        array  $data = []
    ): void {
        $user = User::find($userId);
        if (!$user || !$user->is_active) return;

        Notification::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
            'data'    => $data ?: null,
        ]);
    }

    public static function sendToMany(array $userIds, string $type, string $title, string $message, string $link = null, array $data = []): void
    {
        foreach (array_unique($userIds) as $userId) {
            self::send($userId, $type, $title, $message, $link, $data);
        }
    }

    // ── Lead notifications ────────────────────────────────────────────────

    public static function leadAssigned(int $assignedTo, string $leadTitle, int $leadId, int $assignedBy): void
    {
        if ($assignedTo === $assignedBy) return;
        self::send(
            $assignedTo, 'info',
            __('messages.notif_lead_assigned_title'),
            __('messages.notif_lead_assigned_msg', ['title' => $leadTitle]),
            route('leads.show', $leadId)
        );
    }

    public static function leadConverted(int $createdBy, int $assignedTo, string $leadTitle, int $dealId): void
    {
        foreach (array_unique(array_filter([$createdBy, $assignedTo])) as $userId) {
            self::send(
                $userId, 'success',
                __('messages.notif_lead_converted_title'),
                __('messages.notif_lead_converted_msg', ['title' => $leadTitle]),
                route('deals.show', $dealId)
            );
        }
    }

    public static function leadStatusChanged(int $assignedTo, int $updatedBy, string $leadTitle, string $newStatus, int $leadId): void
    {
        if ($assignedTo === $updatedBy) return;
        self::send(
            $assignedTo, 'info',
            __('messages.notif_lead_status_title'),
            __('messages.notif_lead_status_msg', ['title' => $leadTitle, 'status' => __('app.status.' . $newStatus)]),
            route('leads.show', $leadId)
        );
    }

    // ── Deal notifications ────────────────────────────────────────────────

    public static function dealAssigned(int $assignedTo, string $dealTitle, int $dealId, int $assignedBy): void
    {
        if ($assignedTo === $assignedBy) return;
        self::send(
            $assignedTo, 'info',
            __('messages.notif_deal_assigned_title'),
            __('messages.notif_deal_assigned_msg', ['title' => $dealTitle]),
            route('deals.show', $dealId)
        );
    }

    public static function dealStageChanged(int $assignedTo, int $updatedBy, string $dealTitle, string $newStage, int $dealId): void
    {
        if ($assignedTo === $updatedBy) return;
        self::send(
            $assignedTo, 'info',
            __('messages.notif_deal_stage_title'),
            __('messages.notif_deal_stage_msg', ['title' => $dealTitle, 'stage' => __('app.stages.' . $newStage)]),
            route('deals.show', $dealId)
        );
    }

    public static function dealWon(int $assignedTo, int $createdBy, string $dealTitle, int $dealId): void
    {
        foreach (array_unique(array_filter([$assignedTo, $createdBy])) as $userId) {
            self::send(
                $userId, 'success',
                __('messages.notif_deal_won_title'),
                __('messages.notif_deal_won_msg', ['title' => $dealTitle]),
                route('deals.show', $dealId)
            );
        }
    }

    public static function dealLost(int $assignedTo, int $updatedBy, string $dealTitle, int $dealId): void
    {
        if ($assignedTo === $updatedBy) return;
        self::send(
            $assignedTo, 'warning',
            __('messages.notif_deal_lost_title'),
            __('messages.notif_deal_lost_msg', ['title' => $dealTitle]),
            route('deals.show', $dealId)
        );
    }

    // ── Task notifications ────────────────────────────────────────────────

    public static function taskAssigned(int $assignedTo, string $taskTitle, int $taskId, int $assignedBy, string $dueDate = null): void
    {
        if ($assignedTo === $assignedBy) return;
        $duePart = $dueDate ? ' ' . __('app.tasks.due_date') . ': ' . $dueDate . '.' : '';
        self::send(
            $assignedTo, 'info',
            __('messages.notif_task_assigned_title'),
            __('messages.notif_task_assigned_msg', ['title' => $taskTitle, 'due' => $duePart]),
            route('tasks.edit', $taskId)
        );
    }

    public static function taskDueSoon(int $assignedTo, string $taskTitle, int $taskId, string $dueDate): void
    {
        self::send(
            $assignedTo, 'warning',
            __('messages.notif_task_due_title'),
            __('messages.notif_task_due_msg', ['title' => $taskTitle, 'date' => $dueDate]),
            route('tasks.edit', $taskId)
        );
    }

    public static function taskOverdue(int $assignedTo, string $taskTitle, int $taskId, string $dueDate): void
    {
        self::send(
            $assignedTo, 'danger',
            __('messages.notif_task_overdue_title'),
            __('messages.notif_task_overdue_msg', ['title' => $taskTitle, 'date' => $dueDate]),
            route('tasks.edit', $taskId)
        );
    }

    public static function taskCompleted(int $createdBy, int $completedBy, string $taskTitle, int $taskId): void
    {
        if ($createdBy === $completedBy) return;
        self::send(
            $createdBy, 'success',
            __('messages.notif_task_completed_title'),
            __('messages.notif_task_completed_msg', ['title' => $taskTitle]),
            route('tasks.edit', $taskId)
        );
    }

    // ── Customer notifications ────────────────────────────────────────────

    public static function customerAssigned(int $assignedTo, string $customerName, int $customerId, int $assignedBy): void
    {
        if ($assignedTo === $assignedBy) return;
        self::send(
            $assignedTo, 'info',
            __('messages.notif_customer_assigned_title'),
            __('messages.notif_customer_assigned_msg', ['name' => $customerName]),
            route('customers.show', $customerId)
        );
    }
}
