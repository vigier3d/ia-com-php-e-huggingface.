<?php
// ?? PROCESSA REQUISIÇÃO AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'] ?? '';
    $profissao = $_POST['profissao'] ?? '';

    $apiKey = "hf_LGZNkgyiKFDLzaYdUkMRxSHkHajKbS"; // ?? coloque aqui

    $url = "https://router.huggingface.co/v1/chat/completions";

    // ?? Prompt inteligente
    $payload = [
        "model" => "google/gemma-4-31B-it",
        "messages" => [
            [
                "role" => "user",
                "content" => "Crie 5 usernames curtos, sem espaços, usando '$nome' e '$profissao'. Liste um por linha."
            ]
        ],
        "max_tokens" => 80,
        "temperature" => 0.8
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $apiKey",
            "Content-Type: application/json"
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        echo json_encode(["error" => curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    curl_close($ch);

    // ?? Converte resposta
    $data = json_decode($response, true);

    // ?? Pega texto da IA
    $texto = $data['choices'][0]['message']['content'] ?? '';

    echo json_encode(["resultado" => $texto]);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Gerador de Username IA</title>

<style>
body {
    font-family: Arial;
    background: #0f172a;
    color: white;
    text-align: center;
    padding: 50px;
}

.container {
    background: #1e293b;
    padding: 30px;
    border-radius: 10px;
    width: 320px;
    margin: auto;
}

input {
    width: 90%;
    padding: 10px;
    margin: 10px;
    border-radius: 5px;
    border: none;
}

button {
    background: #22c55e;
    border: none;
    padding: 10px;
    width: 100%;
    color: white;
    cursor: pointer;
}

.sugestao {
    background: #334155;
    margin: 5px;
    padding: 8px;
    border-radius: 5px;
}
</style>

</head>
<body>

<div class="container">
    <h2>Gerador IA ??</h2>

    <input type="text" id="nome" placeholder="Seu nome">
    <input type="text" id="profissao" placeholder="Profissão">

    <button onclick="gerar()">Gerar Username</button>

    <div id="resultado"></div>
</div>

<script>
function gerar() {

    let nome = document.getElementById("nome").value;
    let profissao = document.getElementById("profissao").value;

    if (!nome || !profissao) {
        alert("Preencha os campos!");
        return;
    }

    document.getElementById("resultado").innerHTML = "Gerando...";

    let formData = new FormData();
    formData.append("nome", nome);
    formData.append("profissao", profissao);

    fetch("", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if (data.error) {
            document.getElementById("resultado").innerHTML = "Erro: " + data.error;
            return;
        }

        let lista = data.resultado.split("\n").filter(l => l.trim() !== "");

        let html = "<h4>Sugestões:</h4>";

        lista.forEach(item => {
            html += `<div class="sugestao">${item}</div>`;
        });

        document.getElementById("resultado").innerHTML = html;

    })
    .catch(() => {
        document.getElementById("resultado").innerHTML = "Erro na conexão";
    });
}
</script>

</body>
</html>

