<?php
abstract class emailCreator {
    // Factory Method: Cada criador define como os produtos (e-mails) serão criados
    abstract public function criarEmail($remetente, $destinatario, $assunto, $texto): Email;

    // Método para enviar o email criado
    public function enviarEmail($remetente, $destinatario, $assunto, $texto) {
        $email = $this->criarEmail($remetente, $destinatario, $assunto, $texto);
        $email->enviar(); // Chama o método enviar do produto
    }
}
?>
