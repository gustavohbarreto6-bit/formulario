<?php
// 1. Conexão MySQL
$servername = "localhost";
$username = "root";
$password = "Senai@118";
$dbname = "jogadores"; 
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2. Criar tabela Jogadores
$sqlCreate = "CREATE TABLE IF NOT EXISTS Jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    nacionalidade VARCHAR(100) NOT NULL,
    idade INT NOT NULL,
    numero INT NOT NULL
)";
$conn->query($sqlCreate);

// 3. Excluir jogador se solicitado
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmtDel = $conn->prepare("DELETE FROM Jogadores WHERE id = ?");
    $stmtDel->bind_param("i", $delete_id);
    $stmtDel->execute();
    $stmtDel->close();
}

// 4. Inserção de dados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $nacionalidade = trim($_POST["nacionalidade"]);
    $idade = intval($_POST["idade"]);
    $numero = intval($_POST["numero"]);

    if ($nome == "" || $nacionalidade == "" || $idade <= 0 || $numero <= 0) {
        echo "<p style='color:red;'>Preencha os campos corretamente.</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO Jogadores (nome, nacionalidade, idade, numero) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $nome, $nacionalidade, $idade, $numero);

        if ($stmt->execute()) {
            $ultimo_id = $conn->insert_id;
            $sqlSelect = "SELECT * FROM Jogadores WHERE id = $ultimo_id";
            $res = $conn->query($sqlSelect);
            $jogador = $res->fetch_assoc();
            echo "<p style='color:green;'>Jogador inserido com sucesso!</p>";
            echo "Último registro: ID: {$jogador['id']} | Nome: {$jogador['nome']} | Nacionalidade: {$jogador['nacionalidade']} | Idade: {$jogador['idade']} | Número: {$jogador['numero']}<br>";
        } else {
            echo "<p style='color:red;'>Erro ao inserir: " . $conn->error . "</p>";
        }
        $stmt->close();
    }
}

// 5. Formulário
echo '
<h3>Adicionar novo jogador ao BID</h3>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Nacionalidade: <input type="text" name="nacionalidade" required><br>
    Idade: <input type="number" name="idade" required><br>
    Número: <input type="number" name="numero" required><br>
    <input type="submit" value="Enviar">
</form>
<hr>
';

// 6. Lista de jogadores
echo "<h3>Jogadores cadastrados</h3>";
$sqlAll = "SELECT * FROM Jogadores";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>
            <tr><th>ID</th>
            <th>Nome</th>
            <th>Nacionalidade</th>
            <th>Idade</th>
            <th>Número</th>
            <th>Ações</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nome"]."</td>
                <td>".$row["nacionalidade"]."</td>
                <td>".$row["idade"]."</td>
                <td>".$row["numero"]."</td>
                <td><a href='?delete_id=".$row["id"]."' onclick='return confirm(\"Deseja realmente excluir?\");'>Excluir</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum jogador cadastrado.<br>";
}

// 7. Contagem total
$sqlCount = "SELECT COUNT(*) AS total FROM Jogadores";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br>Total de jogadores cadastrados: " . $linhaCount['total'] . "<br>";

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BID COPA DO MUNDO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>