# Catálogo de Produtos / E-commerce

Sistema web CRUD desenvolvido para a disciplina **Programação Web 2** (IFBA - Campus Ilhéus), com foco no gerenciamento de inventário e estoque de produtos de uma loja.

## Tecnologias Utilizadas

- **HTML5** e **CSS3**
- **PHP 8+**
- **MySQL / MariaDB** (extensão `mysqli` orientada a objetos)
- **Git / GitHub**

## Funcionalidades

- **Listagem (Read)**: Exibição de todos os produtos cadastrados em tabela com preço formatado, data e indicador visual de status (`Ativo` / `Inativo`).
- **Cadastro (Create)**: Formulário para inserção de novos produtos com validação dos campos no servidor.
- **Edição (Update)**: Formulário pré-preenchido para atualização de dados de um produto existente.
- **Exclusão (Delete)**: Remoção de produto com confirmação via JavaScript antes da execução.

## Estrutura de Arquivos

```
Catalogo/
├── .gitignore
├── README.md
├── conexao.php
├── index.php
├── cadastrar.php
├── salvar.php
├── editar.php
├── atualizar.php
├── excluir.php
├── css/
│   └── style.css
└── sql/
    └── db_catalogo.sql
```

## Instalação e Execução

1. **Banco de Dados**
   - Abra o phpMyAdmin ou terminal MySQL/MariaDB.
   - Importe ou execute o script [`sql/db_catalogo.sql`](sql/db_catalogo.sql) para criar o banco `db_catalogo`, a tabela `produtos` (com as 6 colunas exigidas) e os registros iniciais.

2. **Configuração de Conexão**
   - Por padrão, `conexao.php` conecta em `localhost` com usuário `root`, senha vazia e banco `db_catalogo`.
   - Caso utilize credenciais diferentes no ambiente local, defina as variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME`.

3. **Servidor Local**
   - Inicie o servidor embutido do PHP na raiz do projeto:
     ```bash
     php -S localhost:8000
     ```
   - Acesse `http://localhost:8000` no navegador.

## Equipe

- Integrante 1 (preencher nome completo)
- Integrante 2 (preencher nome completo)
- Integrante 3 (preencher nome completo)
- Integrante 4 (preencher nome completo)
- Integrante 5 (preencher nome completo)
