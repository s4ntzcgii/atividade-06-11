<?php
// 1. Criar conexão MySQL com mysqli
$servername = "localhost";
$username = "root";
$password = "Senai@118";
$dbname = "atv";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2. Criar tabela "Esmaltes"
$sql = "CREATE TABLE IF NOT EXISTS Esmaltes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(255),
    cor VARCHAR(255),
    quantidade INT
)";
$conn->query($sql);

// Adicionar CSS para tornar colorido
echo '<style>
    body {
        background-color: #ffe6f0; /* Fundo rosa claro */
        font-family: Arial, sans-serif;
        color: #333;
    }
    h3 {
        color: #d63384; /* Rosa escuro */
    }
    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    input[type="text"], input[type="number"] {
        padding: 8px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 200px;
    }
    input[type="submit"] {
        background-color: #ff69b4; /* Rosa vibrante */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #ff1493; /* Rosa mais escuro no hover */
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #ffb6c1; /* Rosa claro para cabeçalhos */
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #ffe4e1; /* Rosa muito claro no hover */
    }
</style>';

// 3. Formulário para marca, cor e quantidade
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo '
    <form method="POST">
        Marca: <input type="text" name="marca"><br>
        Cor: <input type="text" name="cor"><br>
        Quantidade: <input type="number" name="quantidade" min="1"><br>
        <input type="submit" value="Enviar">
    </form>
    ';
}

// 4. Receber dados via POST e 5. Inserir dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST["marca"];
    $cor = $_POST["cor"];
    $quantidade = $_POST["quantidade"];

    if ($marca == "" || $cor == "" || $quantidade == "" || $quantidade <= 0) {
        echo "Preencha os campos corretamente.<br>";
    } else {
        $sqlInsert = "INSERT INTO Esmaltes (marca, cor, quantidade) VALUES ('$marca', '$cor', $quantidade)";
        if ($conn->query($sqlInsert) === TRUE) {
            echo "Esmalte inserido com sucesso!<br>";

            // 7. Mostrar último registro inserido
            $ultimo_id = $conn->insert_id;
            $sqlSelect = "SELECT * FROM Esmaltes WHERE id = $ultimo_id";
            $resultado = $conn->query($sqlSelect);
            $esmalte = $resultado->fetch_assoc();
            echo "ID: ".$esmalte['id']." Marca: ".$esmalte['marca']." Cor: ".$esmalte['cor']." Quantidade: ".$esmalte['quantidade']."<br>";
        } else {
            echo "Erro ao inserir: " . $conn->error . "<br>";
        }
    }
}

// 8 e 9. Listar todos os esmaltes em tabela simples
echo "<h3>Esmaltes cadastrados</h3>";
$sqlAll = "SELECT * FROM Esmaltes";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Marca</th><th>Cor</th><th>Quantidade</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["marca"]."</td>
                <td>".$row["cor"]."</td>
                <td>".$row["quantidade"]."</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum esmalte cadastrado.<br>";
}
echo "<h3>Esmaltes ordenados pela cor</h3>";
$sqlOrder = "SELECT * FROM Esmaltes ORDER BY cor";
$resOrder = $conn->query($sqlOrder);
if ($resOrder->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Marca</th><th>Cor</th><th>Quantidade</th></tr>";
    while ($row = $resOrder->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["marca"]."</td>
                <td>".$row["cor"]."</td>
                <td>".$row["quantidade"]."</td>
            </tr>";
    }
    echo "</table>";
}

// 14. Contar esmaltes cadastrados e somar quantidades
$sqlCount = "SELECT COUNT(*) AS total_registros, SUM(quantidade) AS total_quantidade FROM Esmaltes";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br>Total de esmaltes cadastrados: " . $linhaCount['total_registros'] . "<br>";
echo "Total de unidades: " . $linhaCount['total_quantidade'] . "<br>";
// 17. Fechar conexão
$conn->close();
?>