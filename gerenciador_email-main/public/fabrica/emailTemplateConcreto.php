<?php
include_once 'Email.php'; // Inclua a interface Email

class emailTemplateConcreto implements Email {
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
        // Implementação do envio de um e-mail com template
        // Aqui você não precisa exibir nada
    }

    public function preencherTemplate($template) {
        return str_replace(
            ['{destinatario}', '{remetente}', '{assunto}', '{texto}'],
            [$this->destinatario, $this->remetente, $this->assunto, $this->texto],
            $template
        );
    }

    public function getTemplate() {
        return "
            Prezado(a) {destinatario},

            Esperamos que esta mensagem o(a) encontre bem.

            Você recebeu um novo e-mail de {remetente} com o assunto: {assunto}.

            Segue abaixo o conteúdo da mensagem:

            ------------------------------------------------------
            {texto}
            ------------------------------------------------------

            Caso tenha alguma dúvida ou precise de mais informações, não hesite em entrar em contato.

            Atenciosamente,
            {remetente}
        ";
    }
}
?>
