# Equovali - Site e Sistema de Gestão (Projeto de Extensão)

Aplicação web desenvolvida como parte do Projeto de Extensão da disciplina de **Programação Web I**, do curso de **Sistemas de Informação** (Unidavi - Centro Universitário para o Desenvolvimento do Alto Vale do Itajaí).

## Propósito
Entregar à **Equovali** (associação de equoterapia de Rio do Sul/SC, sem fins lucrativos) um site público e um painel administrativo simples, para divulgar o trabalho, mostrar os próximos eventos e receber ofertas de apoio, sem depender de planilhas ou apenas do Instagram.

## Funcionalidades

**Site público** (`public/`)
- [x] Página inicial com apresentação, "O que fazemos", eventos e contatos
- [x] Dados lidos do banco: entidade, contatos, conteúdos do "O que fazemos" e eventos
- [x] Evento principal em destaque e demais eventos em carrossel
- [x] Seção "Como ajudar" (doar valor, ser voluntário, doar itens e outra forma) gravando em `apoios`
- [ ] Texto da apresentação ainda fixo no `index.php`

**Painel administrativo** (`source/admin/`)
- [x] Login e logout, com senha em hash e sessão com tempo de inatividade
- [x] Proteção das páginas do painel (`access.php`)
- [x] Perfis `admin` e `editor` (apenas admin gerencia usuários)
- [x] Página inicial do painel com totais de apoios (valores, voluntários e itens), últimos apoios, próximos eventos e quantidade de conteúdos
- [x] Cadastros com listar, criar, editar e excluir: **eventos, contatos, conteúdos, usuários e apoios**
- [x] Listas com busca, ordenação e paginação (DataTables)
- [x] Edição dos dados da **entidade** (registro único)

## Tecnologias
- **Back-end:** PHP 8+ puro, PDO com consultas preparadas
- **Front-end:** HTML5, CSS3, Bootstrap 5 (local) e JavaScript puro
- **Painel:** DataTables e jQuery (locais, em `public/assets/datatables/`) para as listas
- **Banco de dados:** MySQL
- **Ambiente local:** XAMPP (Apache + MySQL)

## Como executar localmente
1. Clone o repositório dentro da pasta `htdocs` do XAMPP:
   ```bash
   git clone https://github.com/DevMireski/sig-social-php.git
   ```
2. Inicie o **Apache** e o **MySQL** no XAMPP.
3. Crie o banco `sig_social` e importe o arquivo `database/schema.sql` pelo phpMyAdmin.
4. Copie `env.example.php` para `env.php` e ajuste usuário e senha do banco, se for diferente do padrão.
5. Crie o primeiro usuário administrador. Gere o hash da senha:
   ```bash
   php -r "echo password_hash('sua-senha', PASSWORD_DEFAULT);"
   ```
   e cadastre no banco:
   ```sql
   INSERT INTO usuarios (nome, email, senha_hash, perfil)
   VALUES ('Administrador', 'admin@exemplo.com', 'COLE-O-HASH-AQUI', 'admin');
   ```
6. Acesse:
   - Site: `http://localhost/sig-social-php/public/`
   - Painel: `http://localhost/sig-social-php/public/login.php`

## Banco de dados
Tabelas: `entidade`, `usuarios`, `contatos`, `eventos`, `apoios` e `conteudos`. O sistema atende uma única entidade, por isso não há tabela de endereços ou de empresas separadas.