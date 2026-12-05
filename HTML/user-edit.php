<?php
$cpfUsuario = filter_input(INPUT_GET, 'cpf', FILTER_UNSAFE_RAW);
$cpfValido = is_string($cpfUsuario) && preg_match('/\A[0-9]{11}\z/', $cpfUsuario) === 1;
if (!$cpfValido) {
    http_response_code(400);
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
    <title>Editar usuário | Pinnacle</title>
</head>

<body>
    <?php
    include "../PHP/config.php";
    $paginaAtual = basename($_SERVER['PHP_SELF']);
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
                <a href="apartment-list.php">
                    <span class="admin-nav-icon">AP</span>
                    <span>Apartamentos</span>
                </a>
                <a href="apartment.php">
                    <span class="admin-nav-icon">+</span>
                    <span>Cadastrar imóvel</span>
                </a>
                <a href="users.php" class="is-active" aria-current="page">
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
            <?php if ($cpfValido): ?>
            <div class="admin-heading">
                <div>
                    <p class="admin-eyebrow">Administração / Usuários</p>
                    <h1>Editar usuário</h1>
                    <p>Atualize os dados da conta e o nível de acesso.</p>
                </div>
                <a class="admin-button admin-button-secondary" href="users.php">Voltar à lista</a>
            </div>

            <form class="admin-card" method="post"
                action="user-edit.php?cpf=<?php echo rawurlencode($cpfUsuario); ?>">
                <div class="admin-card-heading">
                    <div>
                        <h2>Informações da conta</h2>
                        <p>Dados ilustrativos da conta selecionada.</p>
                    </div>
                    <span class="admin-badge">CPF: <?php echo htmlspecialchars($cpfUsuario, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field admin-field-wide">
                        <label for="nome">Nome</label>
                        <input id="nome" name="nome" type="text" maxlength="100" value="Usuário exemplo" required>
                    </div>
                    <div class="admin-field">
                        <label for="cpf">CPF</label>
                        <input id="cpf" name="cpf" type="text"
                            value="<?php echo htmlspecialchars($cpfUsuario, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                        <small>CPF ilustrativo. O CPF é a chave de identificação e não pode ser alterado aqui.</small>
                    </div>
                    <div class="admin-field">
                        <label for="nivel">Nível de acesso</label>
                        <select id="nivel" name="nivel" required>
                            <option value="USUARIO" selected>Usuário</option>
                            <option value="ADMINISTRADOR">Administrador</option>
                        </select>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="senha">Nova senha (opcional)</label>
                        <input id="senha" name="senha" type="password" maxlength="50" minlength="5"
                            autocomplete="new-password" placeholder="Deixe vazio para manter a senha atual">
                        <small>O tratamento seguro da senha será implementado junto ao backend.</small>
                    </div>
                </div>

                <div class="admin-note">
                    Dados ilustrativos. As alterações ainda não são gravadas no banco de dados.
                </div>
                <div class="admin-form-actions">
                    <a class="admin-button admin-button-secondary" href="users.php">Cancelar</a>
                    <button class="admin-button admin-button-primary" type="submit">Salvar alterações</button>
                </div>
            </form>
            <?php else: ?>
            <section class="admin-card">
                <div class="admin-note" role="alert">
                    Não foi informado um CPF válido. Selecione um usuário na listagem para editá-lo.
                </div>
                <div class="admin-form-actions">
                    <a class="admin-button admin-button-primary" href="users.php">Voltar à lista</a>
                </div>
            </section>
            <?php endif; ?>
        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
