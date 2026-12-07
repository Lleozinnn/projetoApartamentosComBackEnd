<?php
require_once "../PHP/sessao.php";
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.usuario.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$mensagem = '';
$tipoMensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nome'], $_POST['cpf'], $_POST['senha'])
        && $_POST['nome'] !== ''
        && $_POST['cpf'] !== ''
        && $_POST['senha'] !== '') {
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $senha = md5($_POST['senha']);
        $cpfCadastrado = verificarCpfCadastrado($conn, $cpf);

        if ($cpfCadastrado === null) {
            $mensagem = 'Não foi possível verificar o CPF. Tente novamente.';
            $tipoMensagem = 'danger';
        } elseif ($cpfCadastrado) {
            $mensagem = 'Este CPF já está cadastrado. Faça login ou informe outro CPF.';
            $tipoMensagem = 'danger';
        } elseif (criarUsuario($conn, $nome, $cpf, 'USUARIO', $senha)) {
            $mensagem = 'Cadastro realizado com sucesso. Você já pode entrar.';
            $tipoMensagem = 'success';
        } else {
            $mensagem = 'Não foi possível realizar o cadastro. Tente novamente.';
            $tipoMensagem = 'danger';
        }
    } else {
        $mensagem = 'Preencha todos os campos para realizar o cadastro.';
        $tipoMensagem = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <title>Cadastrar</title>
    <link rel="stylesheet" href="../css/register.css">
</head>

<body>
    <?php
    mostrarHeader($paginaAtual);
    ?>
    <main>
        <video class="register-background" src="../assets/videos/jardim_cadastro.mp4"
            muted autoplay loop playsinline aria-hidden="true"></video>
        <section>
            <img src="../assets/pictures/jardim_cadastro.jpg" alt="Habitare Apartamentos">
            <article>
                <h1>Cadastre-se</h1>
                <p>Preencha o formulário a seguir e realize seu cadastro em instantes</p>
            </article>

            <form method="post">
                <?php if ($mensagem !== ''): ?>
                    <div class="register-alert alert alert-<?php echo $tipoMensagem; ?>" role="alert">
                        <?php echo $mensagem; ?>
                    </div>
                <?php endif; ?>
                <fieldset class="personalData">
                    <legend>Dados do usuário</legend>
                    <div class="field-name">
                        <label for="nome">Nome:</label>
                        <input id="nome" type="text" placeholder="Digite o nome" required name="nome" maxlength="100">
                    </div>
                    <div>
                        <label for="cpf">CPF:</label>
                        <input id="cpf" type="text" placeholder="Digite os 11 dígitos" required name="cpf"
                            inputmode="numeric" pattern="[0-9]{11}" maxlength="11">
                    </div>
                    <div>
                        <label for="senha">Senha:</label>
                        <input id="senha" type="password" placeholder="Crie uma senha" required name="senha"
                            minlength="5" maxlength="50">
                    </div>
                    <div class="role-default">
                        <span>Nível atribuído automaticamente</span>
                        <strong>USUARIO</strong>
                        <small>Novos cadastros recebem o perfil de usuário.</small>
                        <input type="hidden" name="nivel" value="USUARIO">
                    </div>
                </fieldset>
                <button type="submit">Cadastrar</button>
                <a href="login.php">Já tenho a conta Habitare</a>
                
            </form>
        </section>
    </main>
    <?php mostrarFooter(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>