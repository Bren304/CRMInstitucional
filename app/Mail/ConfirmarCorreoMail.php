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
        return $this->subject('Confirma tu correo')
                    ->view('emails.confirmar-correo') // ✅ Usa vista normal
                    ->with([
                        'nombre' => $this->preregistro->nombre_completo,
                        'urlConfirmacion' => $this->urlConfirmacion,
                    ]);

        // Enviar el PDF correspondiente
        $pdfPath = null;
        switch (strtolower(trim($this->preregistro->programa_interes))) {
            case '101597':
                $pdfPath = storage_path('app/public/programas/ingenieros.pdf');
                break;
            case '11007':
                $pdfPath = storage_path('app/public/programas/finanzas.pdf');
                break;
            // Agregar más casos según sea necesario
            default:
                $pdfPath = null;
                break;
        }

        if ($pdfPath && file_exists($pdfPath)) {
            $correo->attach($pdfPath, [
                'as' => basename($pdfPath),
                'mime' => 'application/pdf',
            ]);
        }

        return $correo;
    }
}
