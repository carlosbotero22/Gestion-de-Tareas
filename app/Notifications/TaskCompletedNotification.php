<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TaskCompletedNotification extends Notification
{
    use Queueable;

    public $task; 

    /**
     * Create a new notification instance.
     */
    public function __construct($task) // <--- 2. AQUÍ: Recibimos la tarea cuando se crea la notificación
    {
        $this->task = $task; // <--- 3. AQUÍ: Guardamos la tarea en la clase
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('¡Tarea Finalizada!')
            ->line('Has marcado la tarea "' . $this->task->titulo . '" como completada.')
            ->action('Ver mis tareas', url('/tasks'))
            ->line('¡Buen trabajo!');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}