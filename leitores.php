
<?php
include "conexao.php";

$mensagem = "";

// CADASTRAR LEITOR
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email_usuario"]);
    $telefone = trim($_POST["telefone"]);
    $data_nasc = $_POST["data_nasc"];
    $status = $_POST["status"];

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {

        $extensao = strtolower(
            pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION)
        );

        $extensoesPermitidas = ["jpg", "jpeg", "png"];

        $tiposPermitidos = ["image/jpeg", "image/png"];

        $arquivoTemporario = $_FILES["foto"]["tmp_name"];
        $tipoArquivo = mime_content_type($arquivoTemporario);

        if (
            !in_array($extensao, $extensoesPermitidas) ||
            !in_array($tipoArquivo, $tiposPermitidos)
        ) {
            $mensagem = "Formato de imagem não permitido.";

        } elseif ($_FILES["foto"]["size"] > 5 * 1024 * 1024) {

            $mensagem = "A foto deve ter no máximo 5 MB.";

        } else {

            if (!is_dir("uploads_leitores")) {
                mkdir("uploads_leitores", 0775, true);
            }

            $nomeFoto = bin2hex(random_bytes(12)) . "." . $extensao;
            $destino = "uploads_leitores/" . $nomeFoto;

            if (move_uploaded_file($arquivoTemporario, $destino)) {

                $sql = "INSERT INTO tb_leitores_certo
                        (nome, email_usuario, telefone, data_nasc, foto, status)
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conexao, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssss",
                        $nome,
                        $email,
                        $telefone,
                        $data_nasc,
                        $nomeFoto,
                        $status
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        $mensagem = "Leitor cadastrado com sucesso!";
                    } else {
                        $mensagem = "Erro ao cadastrar leitor.";
                        unlink($destino);
                    }

                    mysqli_stmt_close($stmt);

                } else {
                    $mensagem = "Erro ao preparar o cadastro.";
                    unlink($destino);
                }

            } else {
                $mensagem = "Erro ao enviar a foto.";
            }
        }

    } else {
        $mensagem = "Selecione uma foto para o leitor.";
    }
}
// PESQUISAR LEITOR PELO NOME
$resultadoPesquisa = null;
$nomePesquisa = "";

if (isset($_GET["pesquisar"])) {
    $nomePesquisa = trim($_GET["nome"] ?? "");

    if ($nomePesquisa !== "") {
        $sql = "SELECT id_leitor, nome, email_usuario, telefone,
                       data_nasc, foto, status
                FROM tb_leitores_certo
                WHERE nome LIKE ?
                ORDER BY nome ASC";

        $stmtPesquisa = mysqli_prepare($conexao, $sql);

        if ($stmtPesquisa) {
            $busca = "%" . $nomePesquisa . "%";
            mysqli_stmt_bind_param($stmtPesquisa, "s", $busca);
            mysqli_stmt_execute($stmtPesquisa);
            $resultadoPesquisa = mysqli_stmt_get_result($stmtPesquisa);
        } else {
            $mensagemPesquisa = "Não foi possível preparar a pesquisa.";
        }
    } else {
        $mensagemPesquisa = "Digite o nome de um leitor para pesquisar.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BibliOS - Cadastro de Leitores</title>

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

        #leitores {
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

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            #leitores {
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
    <section id="leitores">

    
        <h1>Faça seu cadastro:</h1>

        

        <?php if ($mensagem != ""): ?>
    <div style="background:#eaf1f8; color:#183b60; padding:15px; border-radius:8px; margin-bottom:20px;">
        <?php echo htmlspecialchars($mensagem); ?>
    </div>
<?php endif; ?>

        <form action="leitores.php" method="POST" enctype="multipart/form-data">

            <label for="nome">Digite seu nome completo:</label>
            <input type="text" name="nome" id="nome"
                   placeholder="Digite o seu nome" required>

            <br><br>

            <label for="email">Digite o seu email:</label>
            <input type="email" name="email_usuario" id="email"
                   placeholder="Digite o seu email" required>

            <br><br>

            <label for="telefone">Digite o telefone:</label>
            <input type="tel" name="telefone" id="telefone"
                   placeholder="Digite o telefone"
                   pattern="[0-9]{10,11}" required>

            <br><br>

            <label for="data_nasc">Data de nascimento:</label>
            <input type="date" name="data_nasc" id="data_nasc" required>

            <br><br>

            <label for="foto">Foto 3x4:</label>
            <input type="file" id="foto" name="foto"
                   accept="image/*" required>

            <br><br>

            <label for="status_leitor">Status do leitor:</label>
            <select id="status_leitor" name="status" required>
                <option value="">Selecione o status</option>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
            </select>

            <br><br><br>

            <button type="submit">Cadastrar leitor</button>

        </form>
        <br>
        <!-- ÁREA DE LEITORES CADASTRADOS -->
        <div class="area-pesquisa" style="margin-top: 25px;">

            <button type="button" id="btnLeitores">
                Leitores cadastrados
            </button>

            <div id="pesquisaLeitores" style="display: none; margin-top: 25px;">

                <h2>Pesquisar leitor</h2>

                <form action="leitores.php#pesquisaLeitores" method="GET">
                    <label for="nomePesquisa">Nome do leitor:</label>
                    <input
                        type="text"
                        id="nomePesquisa"
                        name="nome"
                        placeholder="Digite o nome do leitor"
                        value="<?php echo htmlspecialchars($nomePesquisa, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <input type="hidden" name="pesquisar" value="1">

                    <br><br>
                    <button type="submit">Pesquisar</button>
                </form>

                <?php if (isset($_GET["pesquisar"])): ?>
                    <div style="margin-top: 25px;">
                        <?php if (!empty($mensagemPesquisa)): ?>
                            <p><?php echo htmlspecialchars($mensagemPesquisa); ?></p>

                        <?php elseif ($resultadoPesquisa && mysqli_num_rows($resultadoPesquisa) > 0): ?>
                            <h3>Resultado da pesquisa</h3>

                            <div style="width:100%; overflow-x:auto;">
                                <table style="width:100%; border-collapse:collapse; margin-top:15px; font-size:14px;">
                                    <thead>
                                        <tr style="background:#183b60; color:white;">
                                            <th style="padding:12px; text-align:left;">Foto</th>
                                            <th style="padding:12px; text-align:left;">Nome</th>
                                            <th style="padding:12px; text-align:left;">E-mail</th>
                                            <th style="padding:12px; text-align:left;">Telefone</th>
                                            <th style="padding:12px; text-align:left;">Nascimento</th>
                                            <th style="padding:12px; text-align:left;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($leitor = mysqli_fetch_assoc($resultadoPesquisa)): ?>
                                            <tr>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php if (!empty($leitor["foto"])): ?>
                                                        <img
                                                            src="uploads_leitores/<?php echo rawurlencode($leitor["foto"]); ?>"
                                                            alt="Foto de <?php echo htmlspecialchars($leitor["nome"]); ?>"
                                                            style="width:55px; height:65px; object-fit:cover; border-radius:7px;"
                                                        >
                                                    <?php else: ?>
                                                        Sem foto
                                                    <?php endif; ?>
                                                </td>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php echo htmlspecialchars($leitor["nome"]); ?>
                                                </td>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php echo htmlspecialchars($leitor["email_usuario"]); ?>
                                                </td>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php echo htmlspecialchars($leitor["telefone"]); ?>
                                                </td>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php echo htmlspecialchars($leitor["data_nasc"]); ?>
                                                </td>
                                                <td style="padding:12px; border-bottom:1px solid #e1e8f0;">
                                                    <?php echo htmlspecialchars($leitor["status"]); ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                        <?php else: ?>
                            <p style="padding:12px; background:#fff4e5; border-radius:8px; color:#805500;">
                                Nenhum leitor encontrado com esse nome.
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<br><br>
<div style="text-align: center; margin: 30px 0;">
    <button type="button" onclick="window.location.href='BibliOS2certo.html'"
    style="background-color: #cce1f9; color: #173657; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
        Voltar ao início
    </button>
    </section>
</main>
<script>
document.getElementById("btnLeitores").addEventListener("click", function() {

    const area = document.getElementById("pesquisaLeitores");

    if (area.style.display === "none") {
        area.style.display = "block";
    } else {
        area.style.display = "none";
    }

});

// Mantém a área de pesquisa aberta depois que o PHP retorna os resultados.
if (new URLSearchParams(window.location.search).has("pesquisar")) {
    document.getElementById("pesquisaLeitores").style.display = "block";
}
</script>
</body>
</html>
