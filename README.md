# EquipShare

Plataforma Web para gestão e partilha de equipamentos de uma instituição: catálogo e pesquisa, reservas, empréstimos, devoluções, indisponibilidades (manutenção, avarias) e dashboard.

Projeto de Programação Web · Licenciatura em Informática · FCT – Universidade dos Açores · 2026/2027
Grupo: António Reis e Tomás Pacheco

**Site:** https://equipshare-production-czfb1m.laravel.cloud/

### Conta de administrador (para avaliação)

No site, carregue em **Entrar** e, na página do Auth0, use **Continue with Google** com esta conta:

| | |
|---|---|
| Email | equipshare1@gmail.com |
| Palavra-passe | equipshare123% |

## Funcionalidades

- **Catálogo público** com pesquisa por nome ou n.º de série e filtros por categoria e estado (combinados), com 12 equipamentos por página.
- **Reservas:** o utilizador pede um período; o administrador aprova, rejeita ou cancela; as datas são verificadas contra reservas aprovadas, empréstimos em aberto e indisponibilidades.
- **Empréstimos e devoluções:** a reserva aprovada converte-se em empréstimo no levantamento; a devolução regista a condição e quem recebeu, e uma devolução danificada abre uma indisponibilidade.
- **Estado do equipamento calculado** a partir dos registos (disponível, emprestado, em manutenção, retirado).
- **Alertas de devolução** por email 24 h antes do prazo e quando o empréstimo fica em atraso, e na página "As minhas reservas".
- **Dashboard** da gestão com métricas e ocupação por categoria.
- **Login pelo Auth0** (incluindo verificação em dois passos) e três perfis: Utilizador, Gestor/Técnico e Administrador.
- **API RESTful** em `/api` (33 rotas JSON com API Resources).

## Perfis

| Perfil | Pode |
|---|---|
| Visitante | Ver a página inicial, o catálogo e o detalhe dos equipamentos |
| Utilizador | Pedir reservas e ver as suas reservas, empréstimos, histórico e alertas; editar o perfil |
| Gestor/Técnico | O mesmo, mais registar devoluções e gerir indisponibilidades |
| Administrador | Tudo, incluindo equipamentos, aprovação de reservas, empréstimos, utilizadores e dashboard |

## Tecnologias

- PHP 8.2+ e Laravel 12 (Eloquent, Migrations, Factories, Seeders, Form Requests, API Resources, Gates)
- MySQL (produção) e SQLite (desenvolvimento e testes)
- Blade, Bootstrap 5.3 e Bootstrap Icons
- Auth0 (Laravel Socialite) para autenticação e Laravel Sanctum para a API
- Laravel Cloud (alojamento, base de dados, bucket de imagens e scheduler)
- PHPUnit e GitHub Actions

## Instalação local

Requisitos: PHP 8.2+, Composer e uma aplicação no Auth0.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

No `.env`, preencha as variáveis do Auth0:

```dotenv
AUTH0_DOMAIN=
AUTH0_CLIENT_ID=
AUTH0_CLIENT_SECRET=
# Opcional: sincronização de perfis e remoção de contas no Auth0
AUTH0_MANAGEMENT_CLIENT_ID=
AUTH0_MANAGEMENT_CLIENT_SECRET=
```

No Auth0, registe `http://localhost:8000/auth/callback` em *Allowed Callback URLs* e `http://localhost:8000` em *Allowed Logout URLs*.

Para dar o perfil de administrador a uma conta (depois de essa pessoa entrar uma vez pelo Auth0):

```bash
php artisan equipshare:admin email@exemplo.com
```

### Tarefas agendadas

Os comandos `loans:mark-overdue` (marca os empréstimos em atraso) e `loans:send-reminders` (envia os avisos de devolução) correm de hora a hora. Localmente:

```bash
php artisan schedule:work
```

Com `MAIL_MAILER=log`, os emails não são enviados e ficam em `storage/logs/laravel.log`.

## Testes

```bash
php artisan test
```

Os testes usam SQLite em memória e simulam o Auth0. Correm também no GitHub Actions em cada pull request e em cada push para o `main`.
