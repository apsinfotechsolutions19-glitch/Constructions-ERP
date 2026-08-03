<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkflowStageNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Project $project,
        private readonly string $message
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Workflow update for {$this->project->project_name}")
            ->line($this->message)
            ->action('Open Project', route('projects.show', $this->project))
            ->line('Construction approval workflow notification.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_name' => $this->project->project_name,
            'project_number' => $this->project->project_number,
            'status' => $this->project->status,
            'message' => $this->message,
        ];
    }
}
