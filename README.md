# 🏢 Projeto Apartamentos

![Status](https://img.shields.io/badge/Status-Em%20Evolu%C3%A7%C3%A3o%20(2%C2%BA%20Per%C3%ADodo)-blue)
![Curso](https://img.shields.io/badge/IFES-Sistemas%20para%20Internet-green)
![Tecnologias](https://img.shields.io/badge/Stack-HTML5%20%7C%20CSS3%20%7C%20JavaScript-yellow)

Sistema web para gerenciamento, divulgação e consulta de apartamentos destinados à venda e locação, desenvolvido originalmente como **Trabalho Interdisciplinar do 1º período** do curso de **Tecnologia em Sistemas para Internet (TSI)** no **IFES — Campus Santa Teresa**, e atualmente em evolução contínua no **2º período**.

---

## 📌 Sobre o Projeto

O **Projeto Apartamentos** centraliza o controle de imóveis disponíveis e oferece uma navegação intuitiva tanto para visitantes interessados quanto para administradores responsáveis pela gestão do catálogo e do estoque interno.

A primeira entrega consolidou os fundamentos de desenvolvimento front-end, manipulação do DOM, persistência no navegador (`Local Storage`) e colaboração em equipe com controle de versão. No 2º período, o repositório passa a servir como base para a expansão arquitetural e implementação de novos requisitos acadêmicos.

---

## 🔄 Evolução e Versionamento

Este repositório mantém o histórico unificado do projeto ao longo dos semestres:

* **`v1.0` (1º Período — Concluído):** Aplicação client-side desenvolvida com HTML5, CSS3 e JavaScript puro, utilizando `Local Storage` para persistência de dados e controle de sessão administrativa.
* **`v2.0` (2º Período — Em desenvolvimento):** Evolução do sistema com foco na integração dos novos conteúdos do semestre *(ex.: refatoração modular, modelagem de dados e novas funcionalidades — atualizar conforme o escopo da equipe)*.

---

## ✨ Funcionalidades

### Área Pública (Usuários)
* **Listagem de imóveis:** Exibição organizada dos apartamentos disponíveis para venda e aluguel.
* **Pesquisa e filtragem:** Busca dinâmica por características e disponibilidade dos imóveis.
* **Detalhes do apartamento:** Visualização completa de informações, fotos e especificações de cada unidade.
* **Interface responsiva:** Layout adaptado para acesso em computadores, tablets e smartphones.

### Área Administrativa
* **Controle de acesso:** Autenticação básica para proteção das rotas e ações de gerenciamento.
* **Gestão de apartamentos:** Cadastro, edição e controle dos imóveis exibidos no sistema.
* **Controle de estoque:** Cadastro e gerenciamento de produtos e insumos vinculados à administração.
* **Persistência local (v1.0):** Armazenamento de dados diretamente no navegador via `Local Storage`.

---

## 🛠️ Tecnologias e Ferramentas

| Categoria | Tecnologias |
| :--- | :--- |
| **Front-end** | HTML5, CSS3, JavaScript (ES6+) |
| **Armazenamento (v1.0)** | Web Storage API (`Local Storage`) |
| **Versionamento** | Git e GitHub |
| **Gestão de Tarefas** | Trello |

---

## 📂 Estrutura de Diretórios

```text
projetoApartamentos/
├── css/          # Folhas de estilo e regras de responsividade
├── img/          # Imagens dos imóveis, ícones e recursos visuais
├── js/           # Lógica da aplicação, filtros, autenticação e Local Storage
├── pages/        # Páginas internas (detalhes, login e painel administrativo)
├── index.php     # Página inicial e vitrine principal de apartamentos
└── README.md     # Documentação do projeto