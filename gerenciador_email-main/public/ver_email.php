<?php
include('protect.php');
include('./config/db.php');
include_once './fabrica/emailSimplesCreator.php'; // Fábrica de e-mail simples
include_once './fabrica/emailTemplateCreator.php';

// Verificar se o ID do e-mail foi passado via GET
if (isset($_GET['id'])) {
    $email_id = $_GET['id'];

    // Buscar o e-mail no banco de dados pelo ID
    $sql = "SELECT remetente, destinatario, assunto, texto, tipo, template FROM email WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $email_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $email = $result->fetch_assoc();
} else {
    echo "ID do e-mail não fornecido.";
    exit;
}

// Excluir o e-mail
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['excluir'])) {
    $sql = "DELETE FROM email WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $email_id);
    $stmt->execute();

    // Redirecionar para a página principal após exclusão
    header("Location: index.php");
    exit;
}

// Atualizar o e-mail
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['salvar'])) {
    $remetente = $_POST['remetente'];
    $destinatario = $_POST['destinatario'];
    $assunto = $_POST['assunto'];
    $texto = $_POST['texto'];
    $tipo_email = $_POST['tipo_email'];
    $template = null;

    // Se o tipo de e-mail for 'template', criar uma fábrica de template e preencher o template
    if ($tipo_email === 'template') {
        $emailCreator = new emailTemplateCreator(); // Fábrica de e-mails com template
        $emailTemplate = $emailCreator->criarEmail($remetente, $destinatario, $assunto, $texto);
        
        if ($emailTemplate instanceof emailTemplateConcreto) {
            $template = $emailTemplate->preencherTemplate($emailTemplate->getTemplate()); // Preenche o template com o novo texto
        } else {
            echo "<script>alert('Erro ao criar o template de e-mail.');</script>";
            exit;
        }
        
        // Atualiza o banco de dados com o novo template
        $sql = "UPDATE email SET remetente = ?, destinatario = ?, assunto = ?, texto = ?, template = ?, tipo = ?, modificado = NOW() WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssssi", $remetente, $destinatario, $assunto, $texto, $template, $tipo_email, $email_id);
        
    } else {
        // Se o tipo de e-mail for 'simples', criar uma fábrica de e-mail simples
        $emailCreator = new emailSimplesCreator();
        
        // Atualiza o banco de dados sem template
        $sql = "UPDATE email SET remetente = ?, destinatario = ?, assunto = ?, texto = ?, tipo = ?, modificado = NOW() WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssssi", $remetente, $destinatario, $assunto, $texto, $tipo_email, $email_id);
    }

    $stmt->execute();

    // Redirecionar para a página principal após salvar
    header("Location: ver_email.php?id=$email_id&status=sucesso");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Email</title>
    <link rel="stylesheet" href="./css/ver_email.css">
</head>
<body>

    <div class="conteudo">
        <h1>Visualizar Email</h1>

        <!-- Botão de Voltar -->
        <a href="index.php" class="botao-voltar">Voltar para Caixa de Entrada</a>

        <?php if ($email): ?>
            <!-- Exibir mensagem de sucesso se o e-mail for atualizado -->
            <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
                <p style="color: green;">E-mail atualizado com sucesso!</p>
            <?php endif; ?>

            <!-- Área de exibição do texto da mensagem -->
            <div class="email-mensagem">
                <h2>Mensagem do E-mail:</h2>
                <?php if ($email['tipo'] === 'template'): ?>
                    <p><?php echo nl2br(htmlspecialchars($email['template'])); ?></p> <!-- Exibe o template -->
                <?php else: ?>
                    <p><?php echo nl2br(htmlspecialchars($email['texto'])); ?></p> <!-- Exibe o texto normal -->
                <?php endif; ?>
            </div>

            <!-- Formulário de edição do e-mail -->
            <form method="POST">
                <label for="remetente">Remetente:</label>
                <input type="text" id="remetente" name="remetente" value="<?php echo htmlspecialchars($email['remetente']); ?>" required>

                <label for="destinatario">Destinatário:</label>
                <input type="text" id="destinatario" name="destinatario" value="<?php echo htmlspecialchars($email['destinatario']); ?>" required>

                <label for="assunto">Assunto:</label>
                <input type="text" id="assunto" name="assunto" value="<?php echo htmlspecialchars($email['assunto']); ?>" required>

                <label for="texto">Texto do E-mail:</label>
                <textarea id="texto" name="texto" rows="8" required><?php echo htmlspecialchars($email['texto']); ?></textarea>

                <label for="tipo_email">Tipo de Email</label>
                <select name="tipo_email" id="tipo_email">
                    <option value="simples" <?php echo $email['tipo'] === 'simples' ? 'selected' : ''; ?>>Simples</option>
                    <option value="template" <?php echo $email['tipo'] === 'template' ? 'selected' : ''; ?>>Com Template</option>
                </select>

                <div class="acoes">
                    <button type="submit" name="salvar">Salvar Alterações</button>
                    <button type="submit" name="excluir" onclick="return confirm('Tem certeza que deseja excluir este e-mail?');" style="background-color: red;">Excluir E-mail</button>
                </div>
            </form>
        <?php else: ?>
            <p>E-mail não encontrado.</p>
        <?php endif; ?>
    </div>

</body>
</html>
