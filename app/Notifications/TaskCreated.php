<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskCreated extends Notification
{
    use Queueable;

    protected $task;

    /**
     * Recibimos la tarea en el constructor
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Decimos que el canal de envío es el correo (mail)
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Aquí es donde personalizamos el diseño del correo
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Nueva Tarea Asignada: ' . $this->task->titulo)
                    ->greeting('¡Hola ' . $notifiable->name . '!')
                    ->line('Se ha registrado una nueva tarea en tu panel de control.')
                    ->line('**Título:** ' . $this->task->titulo)
                    ->line('**Fecha de Vencimiento:** ' . $this->task->fecha_vencimiento)
                    ->action('Ver mis tareas', url('/tasks'))
                    ->line('¡Gracias por usar nuestra aplicación de gestión!');
    }
}