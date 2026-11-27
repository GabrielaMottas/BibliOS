
<?php

include "conexao.php";

// Buscar leitores cadastrados
$sqlLeitores = "SELECT id_leitor, nome
                FROM tb_leitores_certo
                ORDER BY nome ASC";

$resultadoLeitores = mysqli_query($conexao, $sqlLeitores);

if (!$resultadoLeitores) {
    die("Erro ao buscar leitores: " . mysqli_error($conexao));
}


// Buscar livros cadastrados
$sqlLivros = "SELECT titulo
              FROM tb_livros_certo
              ORDER BY titulo ASC";

$resultadoLivros = mysqli_query($conexao, $sqlLivros);

if (!$resultadoLivros) {
    die("Erro ao buscar livros: " . mysqli_error($conexao));
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BibliOS - Empréstimo de Livros</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background-color: #f3f6fa;
            font-family: 'DM Sans', sans-serif;
            color: #24364b;
        }

        .content {
            max-width: 850px;
            margin: auto;
        }

        #emprestimos {
            background-color: #ffffff;
            padding: 45px 55px;
            border-radius: 14px;
            border: 1px solid #e1e8f0;
            box-shadow: 0 8px 30px rgba(16, 39, 68, 0.06);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
            color: #173657;
            margin-top: 0;
            margin-bottom: 30px;
            padding-bottom: 18px;
            border-bottom: 1px solid #dce5ef;
        }

        form {
            width: 100%;
        }

        label {
            display: block;
            color: #294766;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            display: block;
            width: 100%;
            padding: 13px 15px;
            background-color: #fafcff;
            border: 1px solid #d5e0eb;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #24364b;
            transition: 0.2s;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        textarea::placeholder {
            color: #9baabc;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #547da7;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(84, 125, 167, 0.12);
        }

        button {
            background-color: #183b60;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 30px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background-color: #315e8a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(24, 59, 96, 0.15);
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            #emprestimos {
                padding: 28px 22px;
            }

            h1 {
                font-size: 28px;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<main class="content">

    <section id="emprestimos">

        <h1>Faça seu empréstimo:</h1>

        <form action="arquivo.php" method="POST">

            <!-- SELECIONAR LEITOR -->
            <label for="pessoa">Selecionar pessoa:</label>

            <select id="pessoa" name="pessoa" required>

                <option value="">Selecione um leitor</option>

                <?php
                while ($leitor = mysqli_fetch_assoc($resultadoLeitores)) {
                ?>

                    <option value="<?php echo htmlspecialchars($leitor['nome']); ?>">
                        <?php echo htmlspecialchars($leitor['nome']); ?>
                    </option>

                <?php
                }
                ?>

            </select>

            <br><br>

            <!-- SELECIONAR LIVRO -->
            <label for="livro_emprestimo">Selecionar livro:</label>

            <select id="livro_emprestimo" name="livro" required>

                <option value="">Selecione um livro</option>

                <?php
                while ($livro = mysqli_fetch_assoc($resultadoLivros)) {
                ?>

                    <option value="<?php echo htmlspecialchars($livro['titulo']); ?>">
                        <?php echo htmlspecialchars($livro['titulo']); ?>
                    </option>

                <?php
                }
                ?>

            </select>

            <br><br>

            <!-- DATA DE SAÍDA -->
            <label for="data_saida">Data de saída:</label>

            <input type="date" id="data_saida"
                   name="data_saida" required>

            <br><br>

            <!-- DATA PREVISTA -->
            <label for="data_prevista">Data prevista de devolução:</label>

            <input type="date" id="data_prevista"
                   name="data_prevista" required>

            <br><br>

            <!-- OBSERVAÇÃO -->
            <label for="obs_saida">Observação de saída:</label>

            <textarea id="obs_saida" name="obs_saida"
                      rows="4" cols="40"
                      placeholder="Observações sobre o empréstimo"></textarea>

            <br><br>

            <button type="submit">Confirmar empréstimo</button>

        </form>

        <br>

        <div style="text-align: center; margin: 30px 0;">

            <button type="button"
                onclick="window.location.href='BibliOS2certo.html'"
                style="background-color: #cce1f9; color: #173657; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">

                Voltar ao início

            </button>

        </div>

    </section>

</main>

</body>
</html>
