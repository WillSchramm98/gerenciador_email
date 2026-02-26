<?php
include_once 'Email.php';

class emailSimplesConcreto implements Email {
    private $remetente;
    private $destinatario;
    private $assunto;
    private $texto;

    public function __construct($remetente, $destinatario, $assunto, $texto) {
        $this->remetente = $remetente;
        $this->destinatario = $destinatario;
        $this->assunto = $assunto;
        $this->texto = $texto;
    }

    public function enviar() {
        // Implementação do envio de um e-mail simples
        echo "Enviando e-mail simples para {$this->destinatario}...\n";
        // Código de envio real
    }
}
?>
