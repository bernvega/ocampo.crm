<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserRegisteredNotification extends Notification
{
    /*

        Remover esto para hacer el envío asincrono

        use Queueable;

    */

    public User $newUser;    
    
    /**
     * Create a new notification instance.
     */
    public function __construct(User $newUser)
    {
        $this->newUser = $newUser;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {

        $emailText = $this->newUser->email ?? 'No proporcionado';

        return (new MailMessage)
            ->subject('Nuevo usuario registrado - Pendiente de aprobación')
            ->greeting('Hola, Administrador.')
            ->line('Un nuevo usuario se ha registrado en el sitio y requiere tu autorización.')
            ->line('**Usuario:** ' . $this->newUser->username)
            ->line('**Correo:** ' . $emailText)
            ->action('Ir al Panel de Administración', url('/admin/users'))
            ->line('Por favor, revisa su perfil para concederle o denegarle el acceso.');

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
