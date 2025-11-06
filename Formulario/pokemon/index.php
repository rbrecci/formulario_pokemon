<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome">
        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo">
            <option value="Normal">Normal</option>
            <option value="Fogo">Fogo</option>
            <option value="Água">Água</option>
            <option value="Grama">Grama</option>
            <option value="Voador">Voador</option>
            <option value="Lutador">Lutador</option>
            <option value="Veneno">Veneno</option>
            <option value="Elétrico">Elétrico</option>
            <option value="Terra">Terra</option>
            <option value="Pedra">Pedra</option>
            <option value="Psíquico">Psíquico</option>
            <option value="Gelo">Gelo</option>
            <option value="Inseto">Inseto</option>
            <option value="Fantasma">Fantasma</option>
            <option value="Ferro">Ferro</option>
            <option value="Dragão">Dragão</option>
            <option value="Sombrio">Sombrio</option>
            <option value="Fada">Fada</option>
        </select>
        <label for=""></label>Cor: <input type="text" name="cor" id="cor">
        <label for=""></label>Estágio Evolutivo: <input type="number" name="estagio">

        <input type="submit" value="Enviar">
    </form>
    <table style="text-align: center;">
        <thead>
            <th>ID</th>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Cor</th>
            <th>Estágio Evolutivo</th>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["nome"] ?></td>
                    <td><?= $row["tipo"] ?></td>
                    <td><?= $row["cor"] ?></td>
                    <td><?= $row["estagio_ev"] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

<?php

include "connection.php";

$sql = "CREATE TABLE IF NOT EXISTS pokemon(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255),
    tipo ENUM('Normal', 'Fogo', 'Água', 'Grama',  'Voador', 'Lutador', 'Veneno', 'Elétrico', 'Terra', 'Pedra', 'Psíquico', 'Gelo', 'Inseto', 'Fantasma', 'Ferro', 'Dragão', 'Sombrio', 'Fada'),
    cor VARCHAR(25),
    estágio_ev ENUM(1, 2 , 3)
)";

$conn->query($sql);

if ($_SERVER ["REQUEST_METHOD"] == "POST"){

    // Rece e os valores enviados do formulário post no campo nome e idade
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];

    // Montar uma consulta sql para inserir os valores no banco
    $sql = "INSERT INTO pessoas (nome,idade) VALUES ('$nome', $idade)";
    // Executar a consulta no banco
    $conn->query($sql);
    echo "Dados inseridos com sucesso!<br>";
}else{
    echo "Digite os dados corretamente.";
}

$sql = "SELECT * FROM pessoas";
$result = $conn->query($sql);