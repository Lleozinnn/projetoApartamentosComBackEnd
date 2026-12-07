<?php
require_once "../PHP/sessao.php";
exigirAdministrador();
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.usuario.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$usuarios = listarUsuarios($conn);

if ($usuarios === false) {
    die('Erro ao consultar usuários: ' . mysqli_error($conn));
}

$totalUsuarios = count($usuarios);
$totalAdministradores = 0;
$linhasUsuarios = '';

foreach ($usuarios as $usuario) {
    if ($usuario['nivel'] === 'ADMINISTRADOR') {
        $totalAdministradores++;
    }

    $nome = $usuario['nome'];
    $cpf = $usuario['cpf'];
    $nivel = $usuario['nivel'];
    $cpfUrl = $usuario['cpf'];

    $linhasUsuarios .= '<tr>
        <td>' . $nome . '</td>
        <td>' . $cpf . '</td>
        <td>' . $nivel . '</td>
        <td>
            <div class="admin-actions">
                <a class="admin-action-button" href="user-edit.php?cpf=' . $cpfUrl . '">Editar</a>
                <button class="admin-action-button admin-action-delete" type="button" disabled>Excluir</button>
            </div>
        </td>
    </tr>';
}

if ($linhasUsuarios === '') {
    $linhasUsuarios = '<tr>
        <td class="admin-empty-state" colspan="4">
            <strong>Nenhum usuário cadastrado</strong>
            <p>Quando houver usuários cadastrados, eles aparecerão nesta lista.</p>
        </td>
    </tr>';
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
    <title>Gerenciar usuários | Pinnacle</title>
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
                <a class="admin-logout" href="logout.php" aria-label="Sair" title="Sair">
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
                    <strong><?php echo $totalUsuarios; ?></strong>
                </article>
                <article class="admin-stat-card">
                    <span>Usuários</span>
                    <strong><?php echo $totalUsuarios - $totalAdministradores; ?></strong>
                </article>
                <article class="admin-stat-card">
                    <span>Administradores</span>
                    <strong><?php echo $totalAdministradores; ?></strong>
                </article>
            </div>

            <section class="admin-card">
                <div class="admin-card-heading">
                    <div>
                        <h2>Lista de usuários</h2>
                        <p>Usuários do sistema.</p>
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
                            <?php echo $linhasUsuarios; ?>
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
