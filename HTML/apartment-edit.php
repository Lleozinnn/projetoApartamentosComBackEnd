<?php
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";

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
                <a class="admin-logout" href="login.php" aria-label="Sair" title="Sair">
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
                            value="<?php echo htmlspecialchars($apartamento['nome'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <option value="COMUM" <?php echo $apartamento['categoria'] === 'COMUM' ? 'selected' : ''; ?>>Comum</option>
                            <option value="LUXO" <?php echo $apartamento['categoria'] === 'LUXO' ? 'selected' : ''; ?>>Luxo</option>
                            <option value="PREMIUM" <?php echo $apartamento['categoria'] === 'PREMIUM' ? 'selected' : ''; ?>>Premium</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="numero">Número do apartamento</label>
                        <input type="number" id="numero" name="numero" step="1"
                            value="<?php echo htmlspecialchars($apartamento['numero'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" min="0" max="99999.99" step="0.01"
                            value="<?php echo htmlspecialchars($apartamento['valor'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="tipo">Tipo de negociação</label>
                        <select id="tipo" name="tipo" required>
                            <option value="VENDA" <?php echo $apartamento['tipo'] === 'VENDA' ? 'selected' : ''; ?>>Venda</option>
                            <option value="ALUGUEL" <?php echo $apartamento['tipo'] === 'ALUGUEL' ? 'selected' : ''; ?>>Aluguel</option>
                        </select>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="localidade">Localidade</label>
                        <input type="text" id="localidade" name="localidade" maxlength="100"
                            value="<?php echo htmlspecialchars($apartamento['localidade'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="cpf_usuario">CPF do usuário associado <span>(opcional)</span></label>
                        <input type="text" id="cpf_usuario" name="cpf_usuario" inputmode="numeric"
                            pattern="[0-9]{11}" maxlength="11" placeholder="11 dígitos, sem pontuação"
                            value="<?php echo htmlspecialchars($apartamento['cpf_usuario'], ENT_QUOTES, 'UTF-8'); ?>">
                        <small>Deixe em branco para remover a associação ao usuário.</small>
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
