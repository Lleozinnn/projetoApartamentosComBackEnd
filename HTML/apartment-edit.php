<?php
require_once "../PHP/sessao.php";
exigirAdministrador();
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";
require_once "../PHP/config.usuario.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$apartamentoId = isset($_GET['id']) ? $_GET['id'] : '';

if ($apartamentoId === '') {
    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('ID de apartamento inválido.'));
    exit;
}

$apartamento = buscarApartamentoPorId($conn, $apartamentoId);

if ($apartamento === false) {
    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Não foi possível consultar o apartamento.'));
    exit;
}

if ($apartamento === null) {
    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Apartamento não encontrado.'));
    exit;
}

$usuarios = listarUsuarios($conn);

if ($usuarios === false) {
    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Não foi possível consultar os usuários.'));
    exit;
}

$opcaoSelecionada = $apartamento['cpf_usuario'] === null || $apartamento['cpf_usuario'] === ''
    ? ' selected'
    : '';
$opcoesUsuarios = '<option value=""' . $opcaoSelecionada . '>Sem usuário associado</option>';

foreach ($usuarios as $usuario) {
    $opcaoSelecionada = $apartamento['cpf_usuario'] === $usuario['cpf'] ? ' selected' : '';
    $opcoesUsuarios .= '<option value="' . $usuario['cpf'] . '"' . $opcaoSelecionada . '>'
        . $usuario['nome'] . ' - ' . $usuario['cpf'] . '</option>';
}

$opcoesCategoria = '<option value="COMUM"'
    . ($apartamento['categoria'] === 'COMUM' ? ' selected' : '') . '>Comum</option>';
$opcoesCategoria .= '<option value="LUXO"'
    . ($apartamento['categoria'] === 'LUXO' ? ' selected' : '') . '>Luxo</option>';
$opcoesCategoria .= '<option value="PREMIUM"'
    . ($apartamento['categoria'] === 'PREMIUM' ? ' selected' : '') . '>Premium</option>';

$opcoesTipo = '<option value="VENDA"'
    . ($apartamento['tipo'] === 'VENDA' ? ' selected' : '') . '>Venda</option>';
$opcoesTipo .= '<option value="ALUGUEL"'
    . ($apartamento['tipo'] === 'ALUGUEL' ? ' selected' : '') . '>Aluguel</option>';

if (isset($_GET['acao']) && $_GET['acao'] === 'excluir') {
    if (!empty($apartamento['cpf_usuario'])) {
        header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Não foi possível excluir: o apartamento possui um usuário associado.'));
        exit;
    }

    if (deletarApartamento($conn, $apartamentoId)) {
        header('Location: apartment-list.php?tipo=sucesso&mensagem=' . urlencode('Apartamento excluído com sucesso.'));
        exit;
    }

    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Não foi possível excluir o apartamento.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['cpf_usuario'])
        || $_POST['cpf_usuario'] !== ''
            && !in_array($_POST['cpf_usuario'], array_column($usuarios, 'cpf'), true)) {
        header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Selecione um usuário válido.'));
        exit;
    }

    if (atualizarApartamento(
        $conn,
        $apartamentoId,
        $_POST['categoria'],
        $_POST['numero'],
        $_POST['valor'],
        $_POST['nome'],
        $_POST['localidade'],
        $_POST['tipo'],
        $_POST['cpf_usuario']
    )) {
        header('Location: apartment-list.php?tipo=sucesso&mensagem=' . urlencode('Apartamento atualizado com sucesso.'));
        exit;
    }

    header('Location: apartment-list.php?tipo=erro&mensagem=' . urlencode('Não foi possível atualizar o apartamento.'));
    exit;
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
    <title>Editar apartamento | Pinnacle</title>
</head>

<body>
    <?php
    mostrarHeader($paginaAtual, true);
    ?>
    <main class="admin-page">
        <aside class="admin-sidebar" aria-label="Navegação administrativa">
            <a class="admin-brand" href="apartment-list.php">
                <span class="admin-brand-mark">P</span>
                <span class="admin-brand-name">Pinnacle <small>Painel administrativo</small></span>
            </a>
            <p class="admin-nav-label">Gerenciamento</p>
            <nav class="admin-nav">
                <a href="apartment-list.php" class="is-active" aria-current="page">
                    <span class="admin-nav-icon">AP</span>
                    <span>Apartamentos</span>
                </a>
                <a href="apartment.php">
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
                    <p class="admin-eyebrow">Administração / Apartamentos / Edição</p>
                    <h1>Editar apartamento</h1>
                    <p>Atualize as informações do apartamento selecionado.</p>
                </div>
                <a class="admin-button admin-button-secondary" href="apartment-list.php">Voltar à lista</a>
            </div>

            <form class="admin-card" method="post" action="apartment-edit.php?id=<?php echo $apartamentoId; ?>">
                <div class="admin-card-heading">
                    <div>
                        <h2>Informações do imóvel</h2>
                        <p>Revise os dados do apartamento selecionado.</p>
                    </div>
                    <span class="admin-badge">ID: <?php echo $apartamentoId; ?></span>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="id">ID do apartamento</label>
                        <input type="text" id="id" name="id" value="<?php echo $apartamentoId; ?>" readonly>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="nome">Nome do apartamento</label>
                        <input type="text" id="nome" name="nome" maxlength="50"
                            value="<?php echo $apartamento['nome']; ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <?php echo $opcoesCategoria; ?>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="numero">Número do apartamento</label>
                        <input type="number" id="numero" name="numero" step="1"
                            value="<?php echo $apartamento['numero']; ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" min="0" max="99999.99" step="0.01"
                            value="<?php echo $apartamento['valor']; ?>" required>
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
                            value="<?php echo $apartamento['localidade']; ?>" required>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="cpf_usuario">Usuário associado <span>(opcional)</span></label>
                        <select id="cpf_usuario" name="cpf_usuario">
                            <?php echo $opcoesUsuarios; ?>
                        </select>
                        <small>Selecione um usuário ou deixe sem associação.</small>
                    </div>
                </div>

                <div class="admin-note">
                    As alterações serão salvas no banco de dados.
                </div>
                <div class="admin-form-actions">
                    <a class="admin-button admin-button-secondary" href="apartment-list.php">Cancelar</a>
                    <button class="admin-button admin-button-primary" type="submit">Salvar alterações</button>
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
