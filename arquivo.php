
<?php

include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pessoa = trim($_POST["pessoa"]);
    $livro = trim($_POST["livro"]);
    $data_saida = $_POST["data_saida"];
    $data_prevista = $_POST["data_prevista"];
    $obs_saida = trim($_POST["obs_saida"]);

    if (
        empty($pessoa) ||
        empty($livro) ||
        empty($data_saida) ||
        empty($data_prevista)
    ) {
        die("Preencha todos os campos obrigatórios.");
    }

    if ($data_prevista < $data_saida) {
        die("A data prevista de devolução não pode ser anterior à data de saída.");
    }

    $sql = "INSERT INTO tb_emprestimos
            (pessoa, livro, data_saida, data_prevista, obs_saida)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar cadastro: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $pessoa,
        $livro,
        $data_saida,
        $data_prevista,
        $obs_saida
    );

    if (mysqli_stmt_execute($stmt)) {

        $sucesso = true;

    } else {

        $erro = mysqli_stmt_error($stmt);

    }

    mysqli_stmt_close($stmt);

} else {

    header("Location: emprestimos.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BibliOS - Confirmação de Empréstimo</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: #f3f6fa;
            font-family: 'DM Sans', sans-serif;
            color: #24364b;
        }

        .container {
            width: 100%;
            max-width: 520px;
        }

        .card {
            background: #ffffff;
            padding: 55px 45px;
            border-radius: 16px;
            border: 1px solid #e1e8f0;
            box-shadow: 0 10px 35px rgba(16, 39, 68, 0.07);
            text-align: center;
        }

        .icone {
            width: 76px;
            height: 76px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e7f1fa;
            border-radius: 50%;
            color: #245781;
            font-size: 38px;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #173657;
            font-weight: 600;
            margin: 0 0 15px;
        }

        .descricao {
            font-size: 15px;
            line-height: 1.7;
            color: #718096;
            margin: 0 0 30px;
        }

        .linha {
            width: 55px;
            height: 3px;
            background: #c4d8eb;
            border-radius: 5px;
            margin: 0 auto 30px;
        }

        .botao {
            display: inline-block;
            width: 100%;
            padding: 15px 25px;
            background: #183b60;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            transition: 0.25s;
        }

        .botao:hover {
            background: #315e8a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(24, 59, 96, 0.15);
        }

        .rodape {
            margin-top: 28px;
            font-size: 12px;
            color: #a0adbc;
        }

        .erro {
            color: #a83232;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 600px) {

            .card {
                padding: 40px 25px;
            }

            h1 {
                font-size: 26px;
            }

        }

    </style>

</head>

<body>

    <main class="container">

        <section class="card">

            <?php if (isset($sucesso) && $sucesso): ?>

                <div class="icone">
                    ✓
                </div>

                <h1>Empréstimo cadastrado com sucesso!</h1>

                <div class="linha"></div>

                <p class="descricao">
                    O empréstimo foi registrado no BibliOS.
                
                </p>

                <a href="BibliOS2certo.html" class="botao">
                    Voltar ao início
                </a>

            <?php else: ?>

                <div class="icone">!</div>

                <h1>Não foi possível concluir o cadastro</h1>

                <div class="linha"></div>

                <p class="erro">
                    <?php echo htmlspecialchars($erro ?? "Ocorreu um erro inesperado."); ?>
                </p>

                <a href="emprestimos.php" class="botao">
                    Voltar aos empréstimos
                </a>

            <?php endif; ?>

        </section>

        <div class="rodape">
            BibliOS · Sistema de gerenciamento de biblioteca
        </div>

    </main>

</body>
</html>
