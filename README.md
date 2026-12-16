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
- Email por SMTP (Laravel Notifications) para os avisos de devolução
- PHPUnit e GitHub Actions

## Testes

Os testes (PHPUnit, de funcionalidade e unitários) correm automaticamente no GitHub Actions, no workflow [`.github/workflows/testes.yml`](.github/workflows/testes.yml), em cada pull request e em cada push para o `main`. Usam SQLite em memória e simulam o Auth0, por isso não dependem de serviços externos.
