<?php
require_once "../PHP/sessao.php";
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.usuario.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$mensagem = isset($_GET['mensagem']) ? $_GET['mensagem'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cpf'], $_POST['senha'])
        && $_POST['cpf'] !== ''
        && $_POST['senha'] !== '') {
        $usuario = buscarUsuarioPorCpf($conn, $_POST['cpf']);

        if ($usuario && isset($usuario['senha']) && md5($_POST['senha']) === $usuario['senha']) {
            $_SESSION['usuario'] = [
                'cpf' => $usuario['cpf'],
                'nome' => $usuario['nome'],
                'nivel' => $usuario['nivel']
            ];

            if (isset($_SESSION['apartamento_pendente'])) {
                $apartamentoId = $_SESSION['apartamento_pendente'];
                unset($_SESSION['apartamento_pendente']);
                header('Location: interesse-apartamento.php?id=' . urlencode($apartamentoId));
                exit;
            }

            if ($usuario['nivel'] === 'ADMINISTRADOR') {
                header('Location: apartment-list.php');
            } else {
                header('Location: rental.php?preco=todos');
            }
            exit;
        }

        $mensagem = $usuario === false
            ? 'Não foi possível consultar sua conta. Tente novamente.'
            : 'CPF ou senha incorretos.';
    } else {
        $mensagem = 'Informe o CPF e a senha.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/login.css">
    <title>Entrar na conta Habitare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    mostrarHeader($paginaAtual);
    ?>
    <main>
        <video src="../assets/videos/video_login.mp4" autoplay muted loop></video>
        <?php if ($mensagem !== ''): ?>
            <div class="login-alert alert alert-danger" role="alert">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
        <section>
            <img src="../assets/pictures/foto-login.jpg" alt="">
            <article>
                <h1>Log-in</h1>
                <p>Entre com sua conta Habitare para prosseguir com a locação</p>
            </article>

            <form method="post">
                <div>
                    <label for="cpf">CPF:</label>
                    <input type="text" placeholder="Informe os 11 dígitos do CPF" required
                        pattern="[0-9]{11}" inputmode="numeric" maxlength="11" name="cpf" id="cpf">
                </div>
                <div>
                    <label for="senha">Senha:</label>
                    <input type="password" placeholder="Informe sua senha Habitare" required
                        name="senha" id="senha">
                </div>
                <button id="btEntrar" type="submit">Entrar</button>
                <a href="register.php">Não possuo a conta Habitare</a>
            </form>
        </section>

    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>