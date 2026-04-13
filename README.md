## InfityFree
utilize esse dominio para abrir o site: vitor-dutra.kesug.com

# Portal de Notícias Ambiental

Este é um sistema completo de Portal de Notícias desenvolvido em PHP, aplicando os conceitos de CRUD, autenticação de usuários, banco de dados relacional (MySQL), organização em camadas e interface web responsiva.

## Funcionalidades

### Autenticação de Usuários
- Cadastro de novos usuários
- Login com verificação
- Logout
- Edição de conta
- Exclusão de conta

### Notícias
- Criar notícias (apenas usuários logados)
- Editar e excluir notícias (somente o autor)
- Listagem pública
- Página individual da notícia

### Tema Ambiental
- Campo "impacto" (baixo, médio, alto)
- Destaque por cor nas notícias
- Página de alertas para notícias de alto impacto

## Estrutura do Projeto

- `index.php` - Página inicial com listagem de notícias
- `noticia.php` - Página individual da notícia
- `login.php` - Página de login
- `cadastro.php` - Página de cadastro
- `logout.php` - Logout
- `dashboard.php` - Painel do usuário logado
- `nova_noticia.php` - Criar nova notícia
- `editar_noticia.php` - Editar notícia
- `excluir_noticia.php` - Excluir notícia
- `editar_usuario.php` - Editar conta
- `excluir_usuario.php` - Excluir conta
- `alertas.php` - Alertas ambientais (notícias de alto impacto)
- `conexao.php` - Conexão com banco de dados
- `funcoes.php` - Funções auxiliares
- `verifica_login.php` - Verificação de login
- `style.css` - Estilos CSS
- `dump.sql` - Script SQL para criar banco e tabelas
- `images/` - Pasta para imagens

## Instalação

1. Configure um servidor web com PHP e MySQL (ex: XAMPP, WAMP).
2. Importe o `dump.sql` no MySQL para criar o banco de dados.
3. Copie os arquivos para o diretório raiz do servidor.
4. Acesse `index.php` no navegador.

## Tecnologias
- PHP
- MySQL
- HTML/CSS
- Bootstrap
- JavaScript (opcional)

## Responsividade
O layout é responsivo e funciona em dispositivos móveis e desktop.

## InfityFree
utilize esse dominio para abrir o site: vitor-dutra.kesug.com