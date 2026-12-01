<?php

namespace App\Mail;

use App\Models\Mensaje;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NuevoMensaje extends Mailable
{
    public function __construct(public Mensaje $mensaje) {}

    public function envelope(): Envelope
    {
        $replyTo = filter_var($this->mensaje->contacto, FILTER_VALIDATE_EMAIL) ? [new Address($this->mensaje->contacto, $this->mensaje->nombre)] : [];

        return new Envelope(subject: 'Nuevo mensaje del sitio: ' . $this->mensaje->nombre, replyTo: $replyTo);
    }

    public function content(): Content
    {
        return new Content(view: 'correo.nuevo-mensaje');
    }
}
