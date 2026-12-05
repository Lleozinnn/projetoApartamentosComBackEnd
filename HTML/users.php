<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Gerenciar usuários | Pinnacle</title>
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
            <div class="admin-heading">
                <div>
                    <p class="admin-eyebrow">Administração / Usuários</p>
                    <h1>Usuários cadastrados</h1>
                    <p>Consulte os cadastros e gerencie os níveis de acesso.</p>
                </div>
                <a class="admin-button admin-button-primary" href="register.php">Cadastrar usuário</a>
            </div>

            <div class="admin-stats" aria-label="Resumo de usuários">
                <article class="admin-stat-card">
                    <span>Total de usuários</span>
                    <strong>—</strong>
                </article>
                <article class="admin-stat-card">
                    <span>Usuários</span>
                    <strong>—</strong>
                </article>
                <article class="admin-stat-card">
                    <span>Administradores</span>
                    <strong>—</strong>
                </article>
            </div>

            <section class="admin-card">
                <div class="admin-card-heading">
                    <div>
                        <h2>Lista de usuários</h2>
                        <p>Prévia visual com dados ilustrativos. A listagem ainda não consulta o banco.</p>
                    </div>
                    <label class="admin-search">
                        <span class="visually-hidden">Buscar usuário</span>
                        <input type="search" placeholder="Buscar por nome ou CPF" disabled>
                    </label>
                </div>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">Nome</th>
                                <th scope="col">CPF</th>
                                <th scope="col">Nível</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Usuário exemplo</td>
                                <td>000.000.000-00</td>
                                <td>USUARIO</td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="admin-action-button" href="user-edit.php?cpf=00000000000">Editar</a>
                                        <button class="admin-action-button admin-action-delete" type="button" disabled>Excluir</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
