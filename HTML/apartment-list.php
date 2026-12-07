<?php
// Verifica o acesso administrativo e carrega as funções usadas nesta página.
require_once "../PHP/sessao.php";
exigirAdministrador();
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";

// Guarda o nome da página e prepara as variáveis para possíveis mensagens.
$paginaAtual = basename($_SERVER['PHP_SELF']);
$mensagem = '';
$tipoMensagem = '';

// Mostra apenas mensagens reconhecidas, enviadas após uma ação na listagem.
if (isset($_GET['tipo'], $_GET['mensagem'])) {
    if ($_GET['tipo'] === 'sucesso' || $_GET['tipo'] === 'erro') {
        $tipoMensagem = $_GET['tipo'];
        $mensagem = $_GET['mensagem'];
    }
}

// Busca os imóveis que serão exibidos na tabela e interrompe se a consulta falhar.
$apartamentos = listarApartamentos($conn);

if ($apartamentos === false) {
    die('Erro ao consultar apartamentos: ' . mysqli_error($conn));
}

// Monta o HTML das linhas da tabela a partir dos apartamentos encontrados.
$linhasApartamentos = '';

foreach ($apartamentos as $apartamento) {
    $id = $apartamento['id'];
    $podeExcluir = $apartamento['pode_excluir'];
    $nome = $apartamento['nome'];
    $numero = $apartamento['numero'];
    $categoria = $apartamento['categoria'];
    $tipo = $apartamento['tipo'];
    $localidade = $apartamento['localidade'];
    $valor = $apartamento['valor'];
    $cpfUsuario = $apartamento['cpf_usuario'] ? $apartamento['cpf_usuario'] : 'Não associado';

    // Impede a exclusão quando o imóvel está associado a um usuário.
    if ($podeExcluir) {
        $botaoExcluir = '<a class="admin-action-button admin-action-delete" href="apartment-edit.php?acao=excluir&id=' . $id . '">Excluir</a>';
    } else {
        $botaoExcluir = '<button class="admin-action-button admin-action-delete" type="button" disabled title="Não é possível excluir: há um usuário associado.">Excluir</button>';
    }

    // Junta os dados do imóvel e as ações em uma linha da tabela.
    $linhasApartamentos .= '<tr>
        <td>' . $id . '</td>
        <td>' . $nome . '</td>
        <td>' . $numero . '</td>
        <td>' . $categoria . '</td>
        <td>' . $tipo . '</td>
        <td>' . $localidade . '</td>
        <td>R$ ' . $valor . '</td>
        <td>' . $cpfUsuario . '</td>
        <td>
            <div class="admin-actions">
                <a class="admin-action-button" href="apartment-edit.php?id=' . $id . '">Editar</a>
                ' . $botaoExcluir . '
            </div>
        </td>
    </tr>';
}

// Exibe uma mensagem no lugar das linhas quando ainda não há imóveis cadastrados.
if ($linhasApartamentos === '') {
    $linhasApartamentos = '<tr>
        <td class="admin-empty-state" colspan="9">
            <strong>Nenhum apartamento cadastrado</strong>
            <p>Quando houver imóveis cadastrados, eles aparecerão nesta lista.</p>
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
    <title>Apartamentos cadastrados | Pinnacle</title>
</head>

<body>
    <?php
    // Exibe o cabeçalho compartilhado e marca esta página como administrativa.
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
                    <p class="admin-eyebrow">Administração / Apartamentos</p>
                    <h1>Apartamentos cadastrados</h1>
                    <p>Consulte os imóveis e acesse as ações disponíveis.</p>
                </div>
                <a class="admin-button admin-button-primary" href="apartment.php">Cadastrar apartamento</a>
            </div>

            <?php
            // Exibe o retorno da última ação e escolhe a cor de acordo com o resultado.
            if ($mensagem !== ''):
            ?>
                <div id="mensagem-retorno"
                    class="alert alert-<?php echo $tipoMensagem === 'sucesso' ? 'success' : 'danger'; ?> alert-dismissible fade show"
                    role="alert">
                    <?php echo $mensagem; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endif; ?>

            <section class="admin-card">
                <div class="admin-card-heading">
                    <div>
                        <h2>Lista de apartamentos</h2>
                        <p>Imóveis cadastrados no banco de dados.</p>
                    </div>
                    <label class="admin-search">
                        <span class="visually-hidden">Buscar apartamento</span>
                        <input type="search" placeholder="Buscar por nome ou localidade" disabled>
                    </label>
                </div>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Apartamento</th>
                                <th scope="col">Número</th>
                                <th scope="col">Categoria</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Localidade</th>
                                <th scope="col">Valor</th>
                                <th scope="col">Usuário</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Insere as linhas HTML preparadas para os apartamentos.
                            echo $linhasApartamentos;
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </section>
    </main>
    <?php
    // Exibe o rodapé compartilhado do site.
    mostrarFooter();
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        const mensagemRetorno = document.getElementById('mensagem-retorno');
        if (mensagemRetorno) {
            setTimeout(function () {
                mensagemRetorno.remove();
            }, 10000);
        }
    </script>
</body>

</html>
