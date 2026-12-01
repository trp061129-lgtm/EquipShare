CLAUDE.md - Plataforma Web para Partilha de Equipamentos

Este ficheiro fornece o contexto, requisitos, arquitetura e diretrizes de desenvolvimento para o projeto de Programação Web (Licenciatura em Informática, FCT - Universidade dos Açores, Ano Letivo 2026/2027).

1. Visão Geral do Projeto

Aplicação Web para gestão e partilha de equipamentos numa instituição, permitindo a utilização temporária de recursos pelos utilizadores. O sistema gere o ciclo de vida completo dos equipamentos: disponibilidade, consulta/pesquisa, reservas, empréstimos, devoluções e indisponibilidades.

2. Stack Tecnológica Obrigatória

Backend: PHP com Framework Laravel

Base de Dados: MySQL

ORM: Eloquent ORM (uso obrigatório de Migrations, Factories e Seeders)

Frontend: Blade Templates (Laravel) com TailwindCSS ou Bootstrap (interface responsiva e consistente)

API: API RESTful integrada em Laravel (operações CRUD completas sobre os recursos)

3. Requisitos Funcionais Principais

Gestão de Utilizadores e Perfis (RBAC): Diferentes tipos de utilizadores (ex: Administrador, Gestor/Técnico, Utilizador/Requisitante) com responsabilidades e permissões distintas.

Catálogo e Pesquisa de Equipamentos: Consulta, filtragem e pesquisa de recursos existentes, com verificação do estado de disponibilidade em tempo real.

Ciclo de Utilização (Core Business):

Criação e gestão de Reservas.

Registo de Empréstimos (levantamento) e Devoluções.

Gestão de estados e Indisponibilidades (ex: manutenção, avaria, em uso).

Dashboard: Área de painel principal com métricas e visão geral sobre os recursos disponíveis, taxas de utilização e histórico/reservas associadas a cada utilizador.

API RESTful: Endpoints JSON para operações CRUD sobre as entidades principais do sistema.

4. Arquitetura, Convenções e Regras de Desenvolvimento

Estrutura de Dados: Toda a criação e alteração de tabelas deve ser feita exclusivamente via database/migrations.

Dados de Teste: Devem existir Factories e Seeders funcionais para popular a base de dados com cenários realistas (utilizadores de vários perfis, equipamentos, reservas e empréstimos).

Boas Práticas Laravel:

Utilizar Form Requests para validação de dados (tanto na Web como na API).

Utilizar API Resources para formatar as respostas JSON da API RESTful.

Definir claramente as relações Eloquent (hasMany, belongsTo, belongsToMany, etc.) nos Modelos.

Utilizar Gates para controlo de acessos entre os diferentes tipos de utilizadores.

5. Marcos e Entregas (Roadmap)

Modelos Eloquent completos com relações.

Factories e Seeders.

Lógica de negócio (reservas, empréstimos, devoluções, dashboard).

Interface Web responsiva (TailwindCSS ou Bootstrap).

API RESTful (CRUD).

2 Factor Authentication

Alertas de devoluções

Assistente de IA

Testes das funcionalidades (unit, integration, regression, system)

6. Documentação e Entregáveis Complementares

Além do código-fonte no repositório Laravel, é necessário manter atualizado para submissão:

Documento PDF com análise do problema, requisitos, modelo de domínio, modelo relacional da BD e decisões de implementação (1º Entrega PW.docx).