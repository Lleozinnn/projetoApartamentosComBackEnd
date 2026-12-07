# Habitare — Apartamentos

Aplicação web para consultar apartamentos disponíveis para venda e aluguel e administrar os cadastros de imóveis e usuários. O projeto é desenvolvido e mantido individualmente.

## Funcionalidades

### Área pública

- Consultar apartamentos disponíveis.
- Visualizar informações dos imóveis, como categoria, valor e localidade.
- Criar uma conta usando CPF e senha; o cadastro verifica se o CPF já está registrado.
- Entrar na conta e demonstrar interesse em um apartamento.
- Consultar os apartamentos associados à própria conta.

### Área administrativa

- Cadastrar, editar e excluir apartamentos.
- Associar apartamentos a usuários e atualizar sua disponibilidade.
- Consultar, cadastrar, editar e excluir usuários.
- Ao excluir um usuário, liberar os apartamentos associados.

## Tecnologias

- PHP
- MySQL com `mysqli`
- HTML5 e CSS3
- JavaScript
- Bootstrap 5

## Executar localmente

1. Instale e inicie o Apache e o MySQL pelo XAMPP.
2. Importe [`sql/schema.sql`](./sql/schema.sql) no MySQL para criar o banco e as tabelas.
3. Confira as configurações de conexão em [`PHP/conexao.php`](./PHP/conexao.php) e ajuste-as para o seu ambiente.
4. Acesse `http://localhost/projetoApartamentosComBackEnd/HTML/index.php` pelo navegador.

## Estrutura

```text
projetoApartamentosComBackEnd/
├── HTML/       # Páginas públicas e administrativas
├── PHP/        # Conexão, sessão e funções de acesso a dados
├── assets/     # Imagens, ícones, vídeos e outros recursos
├── css/        # Estilos das páginas
├── js/         # Scripts do projeto
├── sql/        # Esquema e dados iniciais do banco
└── README.md
```
