<?php
include "conexao.php";

$mensagem = "";

// CADASTRAR LIVRO
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"]);
    $autor = trim($_POST["autor"]);
    $genero = $_POST["genero"];
    $status = $_POST["status"];

    // Verificar se a capa foi enviada
    if (isset($_FILES["capa"]) && $_FILES["capa"]["error"] == 0) {

        $extensao = strtolower(pathinfo($_FILES["capa"]["name"], PATHINFO_EXTENSION));
        $extensoesPermitidas = ["jpg", "jpeg", "png", "gif", "webp"];

        if (!in_array($extensao, $extensoesPermitidas)) {
            $mensagem = "Formato de imagem não permitido.";
        } elseif ($_FILES["capa"]["size"] > 5 * 1024 * 1024) {
            $mensagem = "A imagem deve ter no máximo 5 MB.";
        } else {

            // Criar pasta para armazenar as capas
            if (!is_dir("uploads")) {
                mkdir("uploads", 0775, true);
            }

            $nomeCapa = bin2hex(random_bytes(12)) . "." . $extensao;
            $destino = "uploads/" . $nomeCapa;

            if (move_uploaded_file($_FILES["capa"]["tmp_name"], $destino)) {

                // Inserir informações no banco
                $sql = "INSERT INTO tb_livros_certo
                        (titulo, autor, genero, capa, status)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conexao, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $titulo,
                    $autor,
                    $genero,
                    $nomeCapa,
                    $status
                );

                if (mysqli_stmt_execute($stmt)) {
                    $mensagem = "Livro cadastrado com sucesso!";
                } else {
                    $mensagem = "Erro ao cadastrar o livro.";
                    unlink($destino);
                }

                mysqli_stmt_close($stmt);

            } else {
                $mensagem = "Erro ao enviar a imagem.";
            }
        }

    } else {
        $mensagem = "Selecione uma capa para o livro.";
    }
}

// BUSCAR LIVROS CADASTRADOS
$sqlLivros = "SELECT titulo, autor, genero, capa, status
              FROM tb_livros_certo
              ORDER BY titulo ASC";

$resultado = mysqli_query($conexao, $sqlLivros);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BibliOS - Cadastro de Livros</title>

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
            max-width: 950px;
            margin: auto;
        }

        #livros {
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
            margin-bottom: 15px;
            padding-bottom: 18px;
            border-bottom: 1px solid #dce5ef;
        }

        h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            color: #173657;
            margin-top: 35px;
            margin-bottom: 20px;
        }

        .subtitulo {
            color: #718096;
            font-size: 14px;
            margin-bottom: 30px;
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
        select {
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

        input::placeholder {
            color: #9baabc;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #547da7;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(84, 125, 167, 0.12);
        }

        input[type="file"] {
            background-color: #f5f8fc;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            background-color: #e2ebf5;
            color: #244f7c;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            margin-right: 12px;
            cursor: pointer;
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

        .mensagem {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            background-color: #eaf1f8;
            color: #183b60;
            font-size: 14px;
        }

        .tabela-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border: 1px solid #e1e8f0;
            border-radius: 8px;
            overflow: hidden;
            font-size: 14px;
        }

        th {
            background-color: #183b60;
            color: white;
            text-align: left;
            padding: 16px;
            font-weight: 600;
            border: none;
        }

        td {
            padding: 15px 16px;
            border-bottom: 1px solid #e5eaf0;
            color: #40536a;
        }

        tbody tr:nth-child(even) {
            background-color: #f5f8fc;
        }

        tbody tr:hover {
            background-color: #eaf1f8;
        }

        tfoot td {
            background-color: #eaf0f7;
            color: #183b60;
            font-weight: 600;
            font-size: 13px;
            text-align: center;
        }

        .capa-livro {
            width: 55px;
            height: 75px;
            object-fit: cover;
            border-radius: 5px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            #livros {
                padding: 28px 22px;
            }

            h1 {
                font-size: 28px;
            }

            h3 {
                font-size: 23px;
            }

            button {
                width: 100%;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<main class="content">

<section id="livros">

    <h1>Cadastre um novo livro:</h1>

    <div class="container">

        <p class="subtitulo">
            Preencha os dados para cadastrar um novo livro.
        </p>

        <?php if ($mensagem != ""): ?>
            <div class="mensagem">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <form id="formLivro" method="POST" enctype="multipart/form-data">

            <label for="titulo">Título do livro</label>
            <input type="text" id="titulo" name="titulo"
                   placeholder="Digite o título do livro" required>

            <br><br>

            <label for="autor">Autor</label>
            <input type="text" id="autor" name="autor"
                   placeholder="Digite o nome do autor" required>

            <br><br>

            <label for="genero">Gênero</label>
            <select id="genero" name="genero" required>
                <option value="">Selecione o gênero</option>
                <option value="Ficção">Ficção</option>
                <option value="História">História</option>
                <option value="Poesia">Poesia</option>
                <option value="Romance">Romance</option>
                <option value="Fantasia">Fantasia</option>
                <option value="Suspense">Suspense</option>
                <option value="Biografia">Biografia</option>
                <option value="Outros">Outros</option>
            </select>

            <br><br>

            <label for="capa">Capa do livro</label>
            <input type="file" id="capa" name="capa"
                   accept=".jpg,.jpeg,.png,.gif,.webp" required>

            <br><br>

            <label for="status_livro">Status do livro</label>
            <select id="status_livro" name="status" required>
                <option value="">Selecione o status</option>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
            </select>

            <br><br>

            <button type="submit">Salvar</button>

        </form>

        <br><br>

        <h3>Livros já cadastrados</h3>

        <div class="tabela-container">

            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Gênero</th>
                        <th>Capa</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>

                        <?php while ($livro = mysqli_fetch_assoc($resultado)): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($livro["titulo"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($livro["autor"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($livro["genero"]); ?>
                                </td>

                                <td>
                                    <img class="capa-livro"
                                         src="uploads/<?php echo rawurlencode($livro["capa"]); ?>"
                                         alt="Capa do livro">
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($livro["status"]); ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                Nenhum livro cadastrado.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="5">
                            Tabela de livros cadastrados
                        </td>
                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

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