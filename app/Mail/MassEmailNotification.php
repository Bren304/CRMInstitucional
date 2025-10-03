<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class MassEmailNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $archivo;

    public function __construct($data, $archivo = null)
    {
        $this->data = $data;
        $this->archivo = $archivo;
    }

    public function build()
    {
        $email = $this->subject($this->data['asunto'])
                      ->view('emails.mass_email')
                      ->with(['cuerpo' => $this->data['cuerpo']]);

        
        if ($this->archivo) {
            $email->attachFromStorage(
                $this->archivo,
                basename($this->archivo),
                ['mime' => Storage::mimeType($this->archivo)]
            );
        }

        return $email;
    }
}
