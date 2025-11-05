<?php
require 'conexao.php'

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($nome == '' || $email === '') {
        echo "<p>Por Favor, preencha todos os campos<p>";
        exit;
    }

    try {
        $stmt = @pdo->prepare("INSERT INTO usuarios (nome, email) VALUES (:nome, :email)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        echo "<h2>Dados Recebidos:<h2>";
        echo "<p>Nome: $nome<p>";
        echo "<p>Email: $email<p>";
        echo "<a href='index.html'>Voltar</a>";
    } catch (PDOException $e) {
        echo "Erro ao inserir no banco: " . $e->getMessage();
}    } else {
        echo "<p> Nenhum dado recebido.<p>";
}
?>