# Quero Script, Sou Sapo

Plataforma online de quadrinhos feita em Laravel: os leitores leem a HQ **SouSapo** capítulo a capítulo, publicam suas próprias artes numa galeria da comunidade e conversam num fórum em tempo real feito com Livewire.

Trabalho de Conclusão de Curso (TCC) do **Técnico em Informática para Internet integrado ao Ensino Médio** da **ETEC Prof. Idio Zucchi** (Bebedouro/SP), desenvolvido em equipe em 2021.

> Projeto acadêmico, mantido aqui como registro. O código reflete o que a equipe sabia e o prazo que tinha na época.

## Funcionalidades

**Área pública**
- **Página inicial** com os capítulos mais recentes e os últimos tópicos do fórum.
- **Quadrinhos**: lista de capítulos publicados, cada um com capa.
- **Galeria de artes da comunidade**, com busca por título.
- **Fórum** (componente Livewire): tópicos paginados, filtro por categoria e busca por título sem recarregar a página.
- **Sobre**: apresentação da equipe e da história do projeto.

**Usuário autenticado** (cadastro e login com `laravel/ui`)
- **Leitor de capítulos** em formato de livro folheável (flipbook com turn.js).
- **Fórum**: criar tópicos com categoria, curtir/descurtir e responder tópicos.
- **Artes**: enviar uma arte (título, descrição e imagem) para a galeria e removê-la depois.
- **Minha conta**: editar nome, nick, bio e e-mail, escolher um avatar entre imagens predefinidas e ver a própria galeria.

**Painel administrativo** (`/admin`, só para usuários com `is_admin`, interface com AdminLTE)
- Dashboard com a lista de usuários.
- CRUD de **capítulos** (nome, número, quantidade de páginas e upload da capa).
- CRUD de **páginas** dos capítulos (upload da imagem de cada página).
- CRUD de **categorias** do fórum.
- As exclusões de capítulos, páginas e artes são lógicas (campo `status`), não apagam o registro.

## Stack

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 7.3+ / 8.0 |
| Framework | Laravel 8 (travado em 8.73 no `composer.lock`) |
| Componentes reativos | Livewire 2.8 |
| Autenticação | laravel/ui 3.3 |
| Painel admin | jeroennoten/laravel-adminlte 3.7 |
| Leitor de HQ | turn.js (via `rudrarajiv/flipbooklaravel`) |
| Front-end | Blade, Bootstrap, Bootstrap Icons, Sass, jQuery |
| Build de assets | Laravel Mix 6 |
| Banco de dados | MySQL |

## Modelo de dados

```
users ──< tweets (tópicos do fórum) ──< respostas
  │           └──< likes >── users
  └──< artes

chapters ──< pages
categorias (categorias do fórum; o tópico guarda o nome da categoria)
```

- **User**: nome, nick, bio, e-mail, avatar e `is_admin`. Tem tópicos, curtidas, respostas e artes.
- **Tweet** (tópico do fórum): título, conteúdo e categoria; pertence a um usuário e tem curtidas e respostas.
- **Like**: liga um usuário a um tópico.
- **Resposta**: comentário de um usuário num tópico.
- **Arte**: título, descrição, imagem e status; pertence a um usuário.
- **Chapter**: nome, número, quantidade de páginas, capa e status.
- **Page**: número da página, imagem e status; pertence a um capítulo.
- **Categoria**: título da categoria do fórum.

## Como rodar localmente

Pré-requisitos: PHP 7.3 ou 8.0 (Laravel 8), Composer, Node.js/npm e MySQL.

```bash
# 1. Dependências
composer install
npm install
npm run dev

# 2. Ambiente
cp .env.example .env
php artisan key:generate
# edite DB_DATABASE, DB_USERNAME e DB_PASSWORD no .env e crie o banco no MySQL
# para as capas e páginas da HQ, defina FILESYSTEM_DRIVER=public

# 3. Banco de dados
php artisan migrate
php artisan db:seed --class=UserSeeder   # cria um admin e um usuário de teste (credenciais no seeder)
# opcional: php artisan db:seed --class=TesteSeeder (admin + categoria, tópico e resposta de exemplo)

# 4. Arquivos enviados (capas e páginas)
php artisan storage:link

# 5. Servidor
php artisan serve
```

Acesse `http://localhost:8000`. O painel fica em `/admin` (entre com o usuário admin do seeder).

## Estrutura principal

- `routes/web.php`: rotas públicas, autenticadas e do admin.
- `app/Http/Controllers`: páginas (home, quadrinhos, artes, respostas, conta) e `Admin/` (dashboard, capítulos, páginas, categorias).
- `app/Http/Livewire/ShowTweets.php` e `resources/views/livewire/show-tweets.blade.php`: o fórum.
- `app/Models`: modelos Eloquent.
- `database/migrations` e `database/seeders`: esquema e dados de teste.
- `resources/views/pages`: telas do site; `resources/views/admin`: telas do painel.

## Minha participação

Liderei a **programação e a arquitetura** do projeto e fiz a **coordenação técnica da equipe**:

- arquitetura e desenvolvimento em Laravel e Livewire: rotas, controllers, models, migrations e telas;
- o leitor de capítulos, o fórum, a galeria de artes, a área do usuário e o painel administrativo;
- modelagem do banco de dados (MySQL);
- coordenação dos colegas Kayky e Victor, que desenvolveram partes do código sob a minha coordenação.

A parte escrita do TCC (monografia) e as artes do projeto foram feitas por outros integrantes da equipe.

## Licença

MIT (veja `LICENSE`).
