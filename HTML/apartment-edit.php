<?php
$apartamentoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$idValido = is_int($apartamentoId) && $apartamentoId > 0;
if (!$idValido) {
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
    <title>Editar apartamento | Pinnacle</title>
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
            <?php if ($idValido): ?>
            <div class="admin-heading">
                <div>
                    <p class="admin-eyebrow">Administração / Apartamentos / Edição</p>
                    <h1>Editar apartamento</h1>
                    <p>Atualize as informações de Residencial Horizonte.</p>
                </div>
                <a class="admin-button admin-button-secondary" href="apartment-list.php">Voltar à lista</a>
            </div>

            <form class="admin-card" method="post">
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
                        <input type="text" id="nome" name="nome" maxlength="50" value="Residencial Horizonte" required>
                    </div>
                    <div class="admin-field">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <option value="COMUM" selected>Comum</option>
                            <option value="LUXO">Luxo</option>
                            <option value="PREMIUM">Premium</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="numero">Número do apartamento</label>
                        <input type="number" id="numero" name="numero" step="1" value="12" required>
                    </div>
                    <div class="admin-field">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" min="0" max="99999.99" step="0.01"
                            value="28000.00" required>
                    </div>
                    <div class="admin-field">
                        <label for="tipo">Tipo de negociação</label>
                        <select id="tipo" name="tipo" required>
                            <option value="VENDA" selected>Venda</option>
                            <option value="ALUGUEL">Aluguel</option>
                        </select>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="localidade">Localidade</label>
                        <input type="text" id="localidade" name="localidade" maxlength="100" value="Santa Teresa"
                            required>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="cpf_usuario">CPF do usuário associado <span>(opcional)</span></label>
                        <input type="text" id="cpf_usuario" name="cpf_usuario" inputmode="numeric"
                            pattern="[0-9]{11}" maxlength="11" placeholder="11 dígitos, sem pontuação">
                        <small>Este exemplo não possui um usuário associado.</small>
                    </div>
                </div>

                <div class="admin-note">
                    Dados ilustrativos. As alterações ainda não são gravadas no banco de dados.
                </div>
                <div class="admin-form-actions">
                    <a class="admin-button admin-button-secondary" href="apartment-list.php">Cancelar</a>
                    <button class="admin-button admin-button-primary" type="submit">Salvar alterações</button>
                </div>
            </form>
            <?php else: ?>
            <section class="admin-card">
                <div class="admin-note" role="alert">
                    Não foi informado um ID de apartamento válido. Selecione um apartamento na listagem para editá-lo.
                </div>
                <div class="admin-form-actions">
                    <a class="admin-button admin-button-primary" href="apartment-list.php">Voltar à lista</a>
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
