<?php
require_once "../PHP/sessao.php";
exigirAdministrador();

$opcoesCategoria = '<option value="" selected disabled>Selecione uma categoria</option>';
$opcoesCategoria .= '<option value="COMUM">Comum</option>';
$opcoesCategoria .= '<option value="LUXO">Luxo</option>';
$opcoesCategoria .= '<option value="PREMIUM">Premium</option>';

$opcoesTipo = '<option value="" selected disabled>Selecione o tipo</option>';
$opcoesTipo .= '<option value="VENDA">Venda</option>';
$opcoesTipo .= '<option value="ALUGUEL">Aluguel</option>';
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
    include "../PHP/config.php";
    $paginaAtual = basename($_SERVER['PHP_SELF']);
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
                        <input type="text" id="nome" name="nome" maxlength="50" required>
                    </div>
                    <div class="admin-field">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <?php echo $opcoesCategoria; ?>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="numero">Número do apartamento</label>
                        <input type="number" id="numero" name="numero" step="1" required>
                    </div>
                    <div class="admin-field">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" min="0" max="99999.99" step="0.01" required>
                    </div>
                    <div class="admin-field">
                        <label for="tipo">Tipo de negociação</label>
                        <select id="tipo" name="tipo" required>
                            <?php echo $opcoesTipo; ?>
                        </select>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="localidade">Localidade</label>
                        <input type="text" id="localidade" name="localidade" maxlength="100" required>
                    </div>
                    <div class="admin-field admin-field-wide">
                        <label for="cpf_usuario">CPF do usuário associado <span>(opcional)</span></label>
                        <input type="text" id="cpf_usuario" name="cpf_usuario" inputmode="numeric"
                            pattern="[0-9]{11}" maxlength="11" placeholder="11 dígitos, sem pontuação">
                        <small>Deixe em branco para cadastrar o apartamento sem associação.</small>
                    </div>
                </div>

                <div class="admin-note">
                    Esta tela é apenas a estrutura visual; o cadastro ainda não está conectado ao banco de dados.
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