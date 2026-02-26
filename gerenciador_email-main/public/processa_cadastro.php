<?php
include('./config/db.php'); // Inclua seu arquivo de configuração do banco de dados

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Captura os dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Verificar se o e-mail já está cadastrado
    $sql = "SELECT id FROM usuario WHERE email = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Se o e-mail já estiver cadastrado
        echo "Este e-mail já está cadastrado.";
    } else {
        // Inserir o novo usuário no banco de dados
        $sql = "INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senha);

        if ($stmt->execute()) {
            echo "Cadastro realizado com sucesso! <a href='login.php'>Faça login</a>";
        } else {
            echo "Erro ao cadastrar usuário. Por favor, tente novamente.";
        }
    }

    $stmt->close();
    $mysqli->close();
} else {
    // Redirecionar para a página de cadastro se o acesso não for POST
    header("Location: cadastro.php");
    exit();
}
?>
