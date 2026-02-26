<?php

include('protect.php');
include('./config/db.php');

// armazenar ID
$usuario_id = $_SESSION['id'];

$sql = "SELECT id, remetente, destinatario, assunto, texto, modificado, envio FROM email WHERE usuario_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>

    <div class="barra-lateral">
        <ul>
                <li><a href="#">Caixa de entrada</a></li>

                <div class="botao-escrever">
                    <button onclick="window.location.href='escrever.php'">Escrever</button>
                </div>
        </ul>
    </div>

    <div class="conteudo">
        <div class="barra-superior">
            <p>Bem vindo a caixa de entrada, <?php echo $_SESSION['nome']; ?></p>
            <button onclick="window.location.href='logout.php'">Sair</button>
        </div>

        <?php
            // emails do usuário
            while ($email = $result->fetch_assoc()) {
                echo "<a class='link-email' href='ver_email.php?id=" . $email['id'] . "'>
                        <div class='item-email'>
                            <span class='remetente'>" . htmlspecialchars($email['destinatario']) . "</span>
                            <span class='assunto'>" . htmlspecialchars($email['assunto']) . "</span>
                            <span class='data'>" . htmlspecialchars(date('d M Y', strtotime($email['envio']))) . "</span>
                        </div>
                    </a>";
            }
            
        ?>
        
    </div>

</body>
</html>