<?php
include('protect.php'); // Garante que a sessão esteja ativa e o usuário logado
include('./config/db.php');
include_once './fabrica/emailSimplesCreator.php';
include_once './fabrica/emailTemplateCreator.php';

if (!isset($_SESSION['email'])) {
    die("Erro: O email do usuário não está definido.");
}

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $remetente = $_SESSION['email'];
    $destinatario = $_POST['destinatario'];
    $assunto = $_POST['assunto'];
    $texto = $_POST['texto'];
    $usuario_id = $_SESSION['id'];
    $envio = date('Y-m-d H:i:s');
    $modificado = 0;
    $tipo_email = $_POST['tipo_email'];
    $template = null;

    // Decide qual fábrica usar com base no tipo de e-mail
    if ($tipo_email === 'template') {
        $emailCreator = new emailTemplateCreator(); // Para e-mail com template
        $tipo_email = 'template'; // Atualiza o tipo para o banco de dados
        $emailTemplate = $emailCreator->criarEmail($remetente, $destinatario, $assunto, $texto);
        if ($emailTemplate instanceof emailTemplateConcreto) {
            $template = $emailTemplate->preencherTemplate($emailTemplate->getTemplate()); // Preenche o template
        } else {
            echo "<script>alert('Tipo de e-mail não é do tipo esperado.');</script>";
            exit;
        }
    } else {
        $emailCreator = new emailSimplesCreator(); // Para e-mail simples
        $tipo_email = 'simples'; // Atualiza o tipo para o banco de dados
    }

    // Usa a fábrica para criar e enviar o e-mail
    $emailCreator->enviarEmail($remetente, $destinatario, $assunto, $texto);

    // Insere o e-mail no banco de dados
    $sql = "INSERT INTO email (remetente, destinatario, assunto, texto, envio, usuario_id, modificado, tipo, template) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sssssisss", $remetente, $destinatario, $assunto, $texto, $envio, $usuario_id, $modificado, $tipo_email, $template);

    if ($stmt->execute()) {
        echo "<script>alert('Email enviado com sucesso!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Erro ao enviar o email.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escrever Email</title>
    <link rel="stylesheet" href="./css/escrever.css">
</head>
<body>
    <div class="container">
        <h2>Escrever Email</h2>
        <form action="escrever.php" method="POST">
            <label for="destinatario">Destinatário</label>
            <input type="email" id="destinatario" name="destinatario" required>

            <label for="assunto">Assunto</label>
            <input type="text" id="assunto" name="assunto" required>

            <label for="texto">Mensagem</label>
            <textarea name="texto" id="texto" rows="8" required></textarea>

            <label for="tipo_email">Tipo de Email</label>
            <select name="tipo_email" id="tipo_email">
                <option value="simples">Simples</option>
                <option value="template">Com Template</option>
            </select>

            <button type="submit">Enviar</button>
        </form>

        <a href="index.php" class="btn-voltar">Voltar</a>
    </div>
</body>
</html>
