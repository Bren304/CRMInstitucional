<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Preregistro;

class ConfirmarCorreoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $preregistro;
    public $urlConfirmacion;

    public function __construct(Preregistro $preregistro)
    {
        $this->preregistro = $preregistro;
        $this->urlConfirmacion = route('confirmar.correo', ['token' => $preregistro->token_confirmacion]);
    }

    public function build()
    {
        return $this->subject('Confirma tu preregistro')
                    ->view('emails.confirmar-correo') // ✅ Usa vista normal
                    ->with([
                        'nombre' => $this->preregistro->nombre_completo,
                        'urlConfirmacion' => $this->urlConfirmacion,
                    ]);
    }
}
