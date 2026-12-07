<?php
require_once "../PHP/sessao.php";
exigirAdministrador();
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";
require_once "../PHP/config.usuario.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$mensagem = '';
$tipoMensagem = '';
$usuarios = listarUsuarios($conn);

if ($usuarios === false) {
    die('Erro ao consultar usuários: ' . mysqli_error($conn));
}

$nome = isset($_POST['nome']) ? $_POST['nome'] : '';
$categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
$numero = isset($_POST['numero']) ? $_POST['numero'] : '';
$valor = isset($_POST['valor']) ? $_POST['valor'] : '';
$localidade = isset($_POST['localidade']) ? $_POST['localidade'] : '';
$tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
$cpfUsuario = isset($_POST['cpf_usuario']) ? $_POST['cpf_usuario'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nome'], $_POST['categoria'], $_POST['numero'], $_POST['valor'], $_POST['localidade'], $_POST['tipo'], $_POST['cpf_usuario'])
        && $nome !== ''
        && in_array($categoria, ['COMUM', 'LUXO', 'PREMIUM'], true)
        && is_numeric($numero)
        && filter_var($numero, FILTER_VALIDATE_INT) !== false
        && $numero > 0
        && is_numeric($valor)
        && $valor >= 0
        && $valor <= 99999.99
        && $localidade !== ''
        && in_array($tipo, ['VENDA', 'ALUGUEL'], true)
        && ($cpfUsuario === '' || in_array($cpfUsuario, array_column($usuarios, 'cpf'), true))) {
        if (criarApartamento($conn, $categoria, $numero, $valor, $nome, $localidade, $tipo, $cpfUsuario)) {
            header('Location: apartment-list.php?tipo=sucesso&mensagem=' . urlencode('Apartamento cadastrado com sucesso.'));
            exit;
        }

        $mensagem = 'Não foi possível cadastrar o apartamento.';
        $tipoMensagem = 'danger';
    } else {
        $mensagem = 'Preencha os campos corretamente e selecione um usuário válido.';
        $tipoMensagem = 'danger';
    }
}

$opcoesCategoria = '<option value="" disabled' . ($categoria === '' ? ' selected' : '') . '>Selecione uma categoria</option>';
$opcoesCategoria .= '<option value="COMUM"' . ($categoria === 'COMUM' ? ' selected' : '') . '>Comum</option>';
$opcoesCategoria .= '<option value="LUXO"' . ($categoria === 'LUXO' ? ' selected' : '') . '>Luxo</option>';
$opcoesCategoria .= '<option value="PREMIUM"' . ($categoria === 'PREMIUM' ? ' selected' : '') . '>Premium</option>';

$opcoesTipo = '<option value="" disabled' . ($tipo === '' ? ' selected' : '') . '>Selecione o tipo</option>';
$opcoesTipo .= '<option value="VENDA"' . ($tipo === 'VENDA' ? ' selected' : '') . '>Venda</option>';
$opcoesTipo .= '<option value="ALUGUEL"' . ($tipo === 'ALUGUEL' ? ' selected' : '') . '>Aluguel</option>';

$opcaoSelecionada = $cpfUsuario === '' ? ' selected' : '';
$opcoesUsuarios = '<option value=""' . $opcaoSelecionada . '>Sem usuário associado</option>';

foreach ($usuarios as $usuario) {
    $opcaoSelecionada = $cpfUsuario === $usuario['cpf'] ? ' selected' : '';
    $opcoesUsuarios .= '<option value="' . $usuario['cpf'] . '"' . $opcaoSelecionada . '>'
        . $usuario['nome'] . ' - ' . $usuario['cpf'] . '</option>';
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
    <link rel="stylesheet" href="../css/admin.css">
    <title>Cadastro de Apartamento</title>
</head>

<body>
    <?php
    mostrarHeader($paginaAtual);
    ?>
    <main class="admin-page">
        <aside class="admin-sidebar" aria-label="Navegação administrativa">
            <a class="admin-brand" href="apartment-list.php">
                <span class="admin-brand-mark">P</span>
                <span class="admin-brand-name">Pinnacle <small>Painel administrativo</small></span>
            </a>
            <p class="admin-nav-label">Gerenciamento</p>
            <nav class="admin-nav">
                <a href="apartment-list.php">
                    <span class="admin-nav-icon">AP</span>
                    <span>Apartamentos</span>
                </a>
                <a href="apartment.php" class="is-active" aria-current="page">
                    <span class="admin-nav-icon">+</span>
                    <span>Cadastrar imóvel</span>
                </a>
                <a href="users.php">
                    <span class="admin-nav-icon">US</span>
                    <span>Usuários</span>
                </a>
            </nav>
            <div class="admin-sidebar-footer">
                <span class="admin-avatar">A</span>
                <div class="admin-user-copy"><strong>Administrador</strong><small>Área de gestão</small></div>
                <a class="admin-logout" href="logout.php" aria-label="Sair" title="Sair">
                    <img src="../assets/icons/logout.svg" alt="">
                </a>
            </div>
        </aside>

        <section class="admin-content">
            <div class="admin-heading">
                <div>
                    <p class="admin-eyebrow">Administração / Apartamentos</p>
                    <h1>Cadastrar apartamento</h1>
                    <p>Cadastre um imóvel e associe-o a um usuário, se necessário.</p>
                </div>
                <a class="admin-button admin-button-secondary" href="apartment-list.php">Ver apartamentos</a>
            </div>

            <form class="admin-card" method="post">
                <div class="admin-card-heading">
                    <div>
                        <h2>Novo apartamento</h2>
                        <p>Preencha os campos de acordo com os dados do imóvel.</p>
                    </div>
                    <span class="admin-badge">Cadastro</span>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field admin-field-wide">
                        <label for="nome">Nome do apartamento</label>
                        <input type="text" id="nome" name="nome" maxlength="50"
                            value="<?php echo $nome; ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <?php echo $opcoesCategoria; ?>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="numero">Número do apartamento</label>
                        <input type="number" id="numero" name="numero" min="1" step="1"
                            value="<?php echo $numero; ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" min="0" max="99999.99" step="0.01"
                            value="<?php echo $valor; ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="tipo">Tipo de negociação</label>
                        <select id="tipo" name="tipo" required>
                            <?php echo $opcoesTipo; ?>
                        </select>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="localidade">Localidade</label>
                        <input type="text" id="localidade" name="localidade" maxlength="100"
                            value="<?php echo $localidade; ?>" required>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="cpf_usuario">Usuário associado <span>(opcional)</span></label>
                        <select id="cpf_usuario" name="cpf_usuario">
                            <?php echo $opcoesUsuarios; ?>
                        </select>
                        <small>Selecione um usuário ou deixe sem associação.</small>
                    </div>
                </div>

                <?php if ($mensagem !== ''): ?>
                    <div class="alert alert-<?php echo $tipoMensagem; ?>" role="alert">
                        <?php echo $mensagem; ?>
                    </div>
                <?php endif; ?>

                <div class="admin-note">
                    O apartamento será cadastrado como disponível.
                </div>
                <div class="admin-form-actions">
                    <button class="admin-button admin-button-secondary" type="reset">Limpar campos</button>
                    <button class="admin-button admin-button-primary" type="submit">Cadastrar apartamento</button>
                </div>
            </form>

        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>