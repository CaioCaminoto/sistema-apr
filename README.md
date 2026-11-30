<div align="center">

# 🛡️ Sistema APR

### Sistema de Gestão e Emissão de Análise Preliminar de Risco

**SENAI Americana — Desenvolvimento de Sistemas**

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

<br>

![Tests](https://img.shields.io/badge/Testes-189%20Aprovados-success?style=flat-square)
![Assertions](https://img.shields.io/badge/Asserções-1379-success?style=flat-square)
![Failures](https://img.shields.io/badge/Falhas-0-success?style=flat-square)
![Security](https://img.shields.io/badge/Plano%20de%20Auditoria-70%25-blue?style=flat-square)
![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-orange?style=flat-square)

**Última atualização: 30/11/2026**

</div>

---

## 📖 Sobre o projeto

O **Sistema APR** é uma aplicação web desenvolvida no contexto do curso técnico de Desenvolvimento de Sistemas do SENAI Americana, com o objetivo de digitalizar, organizar e automatizar o processo de elaboração de Análises Preliminares de Risco (APR).

A plataforma permite que usuários autenticados cadastrem clientes, consultem um catálogo de riscos previamente estabelecido, organizem as etapas de uma atividade, identifiquem os executantes e emitam documentos para impressão ou exportação em PDF.

O sistema busca reduzir o preenchimento repetitivo de documentos, facilitar a organização das informações e melhorar a integridade, a segurança e a rastreabilidade dos registros.

O desenvolvimento prioriza:

- Segurança da informação.
- Integridade dos dados.
- Arquitetura organizada.
- Automação de processos.
- Testes automatizados.
- Manutenibilidade.
- Escalabilidade.
- Experiência do usuário.

> Este sistema possui finalidade educacional. Os riscos identificados e as medidas de controle registrados nas APRs devem ser revisados por profissionais qualificados antes de sua utilização em atividades reais.

---

## 📑 Sumário

- [Objetivos](#-objetivos)
- [Funcionalidades](#-funcionalidades)
- [Tecnologias utilizadas](#-tecnologias-utilizadas)
- [Arquitetura do sistema](#-arquitetura-do-sistema)
- [Estrutura do projeto](#-estrutura-do-projeto)
- [Banco de dados](#-banco-de-dados)
- [API REST](#-api-rest)
- [Segurança da aplicação](#-segurança-da-aplicação)
- [Segurança do PostgreSQL](#-segurança-do-postgresql)
- [Transações e concorrência](#-transações-e-concorrência)
- [Automação e manutenção](#-automação-e-manutenção)
- [Testes automatizados](#-testes-automatizados)
- [Auditorias de segurança](#-auditorias-de-segurança)
- [Instalação e configuração](#-instalação-e-configuração)
- [Roadmap](#-roadmap)
- [Estado atual](#-estado-atual)
- [Desenvolvedor](#-desenvolvedor)

---

## 🎯 Objetivos

### Objetivo geral

Desenvolver uma plataforma web para gerenciamento e emissão de Análises Preliminares de Risco, proporcionando maior organização, agilidade e segurança no tratamento das informações.

### Objetivos específicos

- Digitalizar o processo de elaboração de APRs.
- Centralizar o gerenciamento de documentos.
- Automatizar o preenchimento de informações.
- Disponibilizar um catálogo padronizado de riscos.
- Facilitar o cadastro e gerenciamento de clientes.
- Implementar autenticação e autorização de usuários.
- Garantir o isolamento dos registros entre usuários.
- Proteger informações armazenadas no banco de dados.
- Aplicar boas práticas de desenvolvimento Back-End.
- Validar funcionalidades através de testes automatizados.
- Facilitar futuras melhorias e manutenção.

---

## 🚀 Funcionalidades

### Autenticação e usuários

- [x] Cadastro de usuários.
- [x] Login.
- [x] Logout.
- [x] Autenticação com Laravel Sanctum.
- [x] Autenticação por sessão.
- [x] Autenticação por tokens.
- [x] Controle de acesso baseado em funções.
- [x] Proteção de rotas.
- [x] Criptografia das sessões.
- [x] Expiração de sessões e tokens.
- [x] Invalidação de sessões no logout.
- [x] Proteção contra força bruta.
- [x] Normalização de e-mails.
- [x] Política de segurança de senhas.
- [x] Controle dos atributos retornados pela API.
- [ ] Atualização automática de hashes de senhas.

### Gerenciamento de APRs

- [x] Criação de APRs.
- [x] Consulta de APRs.
- [x] Atualização de documentos.
- [x] Exclusão de documentos.
- [x] Histórico individualizado.
- [x] Reutilização de APRs existentes.
- [x] Associação com clientes.
- [x] Cadastro das etapas da atividade.
- [x] Cadastro de executantes.
- [x] Numeração automática das etapas.
- [x] Validação das informações.
- [x] Isolamento por usuário.
- [x] Impressão em formato A4.
- [x] Exportação em PDF pelo navegador.
- [x] Operações transacionais.
- [x] Proteção da integridade durante atualizações.

### Gerenciamento de clientes

- [x] Cadastro de clientes.
- [x] Listagem de clientes.
- [x] Consulta individual.
- [x] Atualização de informações.
- [x] Exclusão de clientes sem APRs vinculadas.
- [x] Validação dos dados.
- [x] Controle de propriedade.
- [x] Isolamento entre usuários.
- [x] Proteção dos relacionamentos.

### Catálogo de riscos

- [x] Consulta dos riscos cadastrados.
- [x] Organização por categorias.
- [x] Preenchimento automático de informações.
- [x] Cadastro administrativo de riscos.
- [x] Atualização administrativa.
- [x] Exclusão administrativa.
- [x] Controle de permissões.
- [x] Validação dos dados.
- [ ] Expansão do catálogo com orientação técnica dos instrutores.

---

## 💻 Tecnologias utilizadas

### Back-End

| Tecnologia | Finalidade |
|---|---|
| PHP 8.5 | Linguagem de programação |
| Laravel 13 | Framework Back-End |
| Laravel Sanctum | Autenticação e proteção da API |
| Eloquent ORM | Comunicação com o banco de dados |
| Composer | Gerenciamento de dependências |
| PHPUnit | Testes automatizados |
| Laravel Scheduler | Agendamento de tarefas |
| Artisan | Interface de comandos |

### Front-End

| Tecnologia | Finalidade |
|---|---|
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização da interface |
| JavaScript ES6 | Interatividade e lógica |
| Fetch API | Comunicação com o Back-End |
| JSON | Troca de informações |

### Banco de dados

| Tecnologia | Finalidade |
|---|---|
| PostgreSQL 18 | Banco principal |
| SQLite | Banco isolado para testes |
| PDO | Comunicação com bancos relacionais |
| Migrations | Versionamento da estrutura |
| Factories | Geração de dados de teste |
| Seeders | Popular dados iniciais |

### Ferramentas

- Git.
- GitHub.
- Visual Studio Code.
- PowerShell.
- Composer Audit.
- Gitleaks.
- Live Server.

---

## 🏗️ Arquitetura do sistema

O projeto utiliza uma arquitetura baseada na separação de responsabilidades, mantendo o Front-End independente do Back-End.

```mermaid
flowchart TD
    A[Usuário] --> B[Front-End]
    B --> C[API REST]
    C --> D[Rotas]
    D --> E[Middlewares]
    E --> F[Controllers]
    F --> G[Validação e autorização]
    G --> H[Models e Eloquent ORM]
    H --> I[(PostgreSQL)]
    F --> J[Resources JSON]
    J --> B
```

### Camadas da aplicação

#### Front-End

Responsável pela interface, interação com o usuário, comunicação HTTP, apresentação dos dados e impressão dos documentos.

#### Rotas

Responsáveis pelo direcionamento das requisições HTTP aos controllers correspondentes.

#### Middlewares

Responsáveis pela execução de verificações intermediárias, incluindo:

- Autenticação.
- Controle de permissões.
- Limitação de requisições.
- Proteção contra cache de informações.

#### Controllers

Responsáveis pelo processamento das requisições, aplicação das regras de negócio e retorno das respostas.

#### Form Requests

Responsáveis pela centralização das regras de validação dos dados recebidos.

#### Models

Responsáveis pela representação das entidades e seus relacionamentos.

#### API Resources

Responsáveis pela definição explícita dos atributos retornados nas respostas da API.

---

## 📂 Estrutura do projeto

```text
sistema-apr/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Middleware/
│   │   │   │   ├── PreventApiCache.php
│   │   │   │   └── RoleMiddleware.php
│   │   │   ├── Requests/
│   │   │   └── Resources/
│   │   │       └── UserResource.php
│   │   ├── Logging/
│   │   ├── Models/
│   │   └── Providers/
│   │
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   │
│   ├── public/
│   ├── routes/
│   │   ├── api.php
│   │   ├── web.php
│   │   └── console.php
│   │
│   ├── storage/
│   ├── tests/
│   │   ├── Feature/
│   │   └── Unit/
│   │
│   ├── .env.example
│   ├── .gitignore
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── phpunit.xml
│
├── frontend/
│   ├── img/
│   ├── js/
│   │   └── api.js
│   ├── index.html
│   ├── dashboard.html
│   ├── imprimir.html
│   └── style.css
│
├── .gitignore
└── README.md
```

---

## 🗄️ Banco de dados

O PostgreSQL é utilizado como banco principal da aplicação, proporcionando persistência relacional, integridade referencial e suporte a operações transacionais.

### Principais entidades

| Entidade | Responsabilidade |
|---|---|
| User | Usuários e permissões |
| Cliente | Informações dos clientes |
| Apr | Documento de análise de risco |
| EtapaApr | Etapas da atividade |
| ExecutanteApr | Executantes responsáveis |
| CatalogoRisco | Catálogo de riscos |

### Relacionamentos

```mermaid
erDiagram
    USER ||--o{ CLIENTE : possui
    USER ||--o{ APR : possui
    CLIENTE ||--o{ APR : vinculado
    APR ||--o{ ETAPA_APR : contem
    APR ||--o{ EXECUTANTE_APR : possui
```

### Indicadores registrados

| Indicador | Quantidade |
|---|---:|
| Migrations executadas | 21 |
| Índices válidos no PostgreSQL | 33 |
| Chaves estrangeiras | 6 |
| Testes SQL de integridade | 12/12 |
| Verificações de bloqueio SQL | 5/5 |
| Cenários práticos pelo controller | 3/3 |

### Integridade dos dados

- Utilização de chaves primárias.
- Utilização de chaves estrangeiras.
- Restrições de unicidade.
- Índices para otimização de consultas.
- Normalização de informações.
- Validação de relacionamentos.
- Proteção contra registros inconsistentes.
- Controle de exclusão de registros relacionados.
- Transações de banco de dados.

---

## 🌐 API REST

A comunicação entre Front-End e Back-End ocorre através de uma API REST, utilizando requisições HTTP e respostas no formato JSON.

### Autenticação

| Método | Endpoint | Descrição |
|---|---|---|
| POST | `/api/register` | Cadastro de usuário |
| POST | `/api/login` | Autenticação |
| POST | `/api/logout` | Encerramento da autenticação |
| GET | `/api/user` | Usuário autenticado |
| GET | `/sanctum/csrf-cookie` | Inicialização da proteção CSRF |

### APRs

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/aprs` | Listar APRs |
| POST | `/api/aprs` | Criar APR |
| GET | `/api/aprs/{id}` | Consultar APR |
| PUT/PATCH | `/api/aprs/{id}` | Atualizar APR |
| DELETE | `/api/aprs/{id}` | Excluir APR |

### Clientes

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/clientes` | Listar clientes |
| POST | `/api/clientes` | Cadastrar cliente |
| GET | `/api/clientes/{id}` | Consultar cliente |
| PUT/PATCH | `/api/clientes/{id}` | Atualizar cliente |
| DELETE | `/api/clientes/{id}` | Excluir cliente |

### Catálogo de riscos

| Método | Endpoint | Permissão |
|---|---|---|
| GET | `/api/catalogo-riscos` | Usuário autenticado |
| GET | `/api/catalogo-riscos/{id}` | Usuário autenticado |
| POST | `/api/catalogo-riscos` | Administrador |
| PUT/PATCH | `/api/catalogo-riscos/{id}` | Administrador |
| DELETE | `/api/catalogo-riscos/{id}` | Administrador |

### Códigos HTTP

| Código | Significado |
|---|---|
| 200 | Requisição bem-sucedida |
| 201 | Recurso criado |
| 204 | Sucesso sem conteúdo |
| 401 | Não autenticado |
| 403 | Acesso proibido |
| 404 | Recurso não encontrado |
| 409 | Conflito |
| 419 | Sessão ou token CSRF inválido |
| 422 | Erro de validação |
| 429 | Limite de requisições excedido |
| 500 | Erro interno |

---

## 🔐 Segurança da aplicação

A segurança é uma das principais prioridades do projeto.

As implementações buscam reduzir vulnerabilidades, impedir acessos indevidos e proteger as informações processadas pela aplicação.

### Autenticação e autorização

- Laravel Sanctum.
- Autenticação por sessão.
- Autenticação por tokens.
- Controle de acesso baseado em funções.
- Proteção de endpoints privados.
- Verificação de propriedade dos registros.
- Isolamento dos dados entre usuários.
- Restrição de operações administrativas.
- Proteção contra atribuição indevida de permissões.

### Segurança de senhas

- Armazenamento com hash bcrypt.
- Política de complexidade.
- Validação de senhas.
- Proteção contra tentativas excessivas de autenticação.
- Não exposição de hashes nas respostas da API.
- Normalização de e-mails durante a autenticação.

A atualização automática de hashes de senha permanece em desenvolvimento.

### Proteção contra vulnerabilidades

| Vulnerabilidade | Mecanismo de proteção |
|---|---|
| SQL Injection | Eloquent ORM e parâmetros vinculados |
| XSS | Controle de entrada e renderização segura |
| CSRF | Proteção do Laravel e Sanctum |
| IDOR | Verificação de autorização e propriedade |
| Mass Assignment | Controle de atributos permitidos |
| Brute Force | Rate limiting |
| Data Exposure | API Resources |
| Session Hijacking | Configurações de segurança das sessões |
| Session Fixation | Gerenciamento seguro das sessões |
| Cache de dados privados | Middleware PreventApiCache |
| Vazamento de credenciais | Variáveis de ambiente e controle do Git |

Esses mecanismos reduzem riscos, mas não representam uma garantia absoluta de ausência de vulnerabilidades.

### Segurança das sessões

- Armazenamento em banco de dados.
- Criptografia do conteúdo das sessões.
- Cookies HttpOnly.
- Configuração SameSite.
- Controle de expiração.
- Invalidação durante o logout.
- Configuração de cookies Secure para produção HTTPS.
- Proteção CSRF.

### Rate limiting

| Operação | Limite por minuto |
|---|---:|
| Login por IP | 30 |
| Login por e-mail e IP | 5 |
| Cadastro por IP | 5 |
| Consultas autenticadas por usuário | 120 |
| Gravações autenticadas por usuário | 30 |

As operações de leitura e gravação possuem limites independentes.

O logout permanece fora do limitador de consultas e gravações autenticadas.

### Proteção contra cache HTTP

Foi implementado o middleware:

```text
app/Http/Middleware/PreventApiCache.php
```

Seu objetivo é impedir o armazenamento indevido de respostas da API contendo informações privadas.

### Controle de exposição de dados

Foi implementado:

```text
app/Http/Resources/UserResource.php
```

A estrutura permite controlar explicitamente os atributos retornados pela API.

Campos permitidos:

- `id`
- `name`
- `email`
- `role`
- `email_verified_at`
- `created_at`
- `updated_at`

Informações sensíveis e relacionamentos não autorizados não devem ser retornados.

### Segurança do CORS

- Controle das origens permitidas.
- Restrição de origens não autorizadas.
- Configuração de requisições autenticadas.
- Testes automatizados de segurança.

### Tratamento seguro de erros

- Sanitização de exceções.
- Controle das informações retornadas ao cliente.
- Proteção de informações internas.
- Prevenção da exposição de credenciais.
- Separação entre mensagens públicas e registros internos.

### Proteção do repositório

- Arquivos `.env` não versionados.
- Utilização de `.env.example`.
- Rotação das credenciais locais.
- Auditoria do histórico Git.
- Controle de informações sensíveis.
- Revisão de dependências.

---

## 🛡️ Segurança do PostgreSQL

Foram realizadas melhorias relacionadas à segurança, integridade e administração do banco de dados.

### Melhorias implementadas

- [x] Criação de conta dedicada para a aplicação.
- [x] Aplicação do princípio do menor privilégio.
- [x] Separação das responsabilidades administrativas.
- [x] Rotação das credenciais.
- [x] Validação do isolamento entre bancos.
- [x] Revisão das migrations.
- [x] Revisão dos índices.
- [x] Revisão das chaves estrangeiras.
- [x] Normalização de e-mails.
- [x] Validação da unicidade dos registros.
- [x] Testes de integridade.
- [x] Backup preventivo durante intervenções administrativas.

A aplicação não deve utilizar uma conta administrativa do PostgreSQL para suas operações cotidianas.

---

## 🔄 Transações e concorrência

O projeto utiliza transações de banco de dados para proteger operações que dependem de múltiplas alterações relacionadas.

### Atomicidade

As operações relacionadas à criação, atualização e exclusão de APRs foram revisadas para evitar estados parcialmente persistidos.

Quando uma operação falha, a transação permite realizar o rollback das alterações.

### Benefícios

- Preservação da integridade dos registros.
- Redução de inconsistências.
- Proteção durante falhas.
- Controle de operações relacionadas.
- Maior previsibilidade das alterações.

### Concorrência

Foram implementados bloqueios pessimistas em operações de atualização e exclusão de APRs.

As implementações buscam evitar conflitos entre operações simultâneas sobre os mesmos registros.

Verificações adicionais de concorrência, deadlocks e edições desatualizadas ainda fazem parte da revisão final.

---

## ⏰ Automação e manutenção

O projeto utiliza os recursos de agendamento do Laravel para automatizar tarefas de manutenção.

### Funcionalidades

- Limpeza de tokens expirados.
- Configuração de tarefas agendadas.
- Gerenciamento do ciclo de vida da autenticação.

Consultar tarefas configuradas:

```bash
php artisan schedule:list
```

Executar o scheduler no ambiente local:

```bash
php artisan schedule:work
```

A ativação definitiva do scheduler será realizada durante a implantação.

---

## 🧪 Testes automatizados

O projeto utiliza PHPUnit para validar as funcionalidades e mecanismos de segurança implementados.

Os testes são executados em um banco SQLite em memória, mantendo o ambiente de testes isolado do banco PostgreSQL utilizado pela aplicação.

<div align="center">

| Testes aprovados | Asserções | Falhas |
|:---:|:---:|:---:|
| **189** | **1.379** | **0** |

</div>

### Última execução confirmada

```text
Tests:    189 passed (1379 assertions)
Duration: 11.96s
```

### Cobertura funcional dos testes

| Área | Situação |
|---|---|
| Autenticação | Testada |
| Autorização | Testada |
| Controle administrativo | Testado |
| CRUD de APRs | Testado |
| CRUD de clientes | Testado |
| Catálogo de riscos | Testado |
| Validação de dados | Testada |
| Rate limiting | Testado |
| CORS | Testado |
| Política de senhas | Testada |
| Segurança das sessões | Testada |
| Criptografia das sessões | Testada |
| Expiração de sessões | Testada |
| Limpeza de tokens | Testada |
| Isolamento do banco | Testado |
| Integridade referencial | Testada |
| Normalização de e-mails | Testada |
| Transações e rollback | Testados |
| Proteção contra cache | Testada |
| API Resources | Testados |
| Rehash automático | Pendente |

### Principais classes de testes

```text
tests/
├── Feature/
│   ├── AprAuthorizationTest.php
│   ├── AprValidationTest.php
│   ├── AprCamposOpcionaisTest.php
│   ├── AprTransactionTest.php
│   ├── AprDeletionTransactionTest.php
│   ├── AuthSecurityTest.php
│   ├── AuthValidationTest.php
│   ├── AuthRateLimitingTest.php
│   ├── ClienteAuthorizationTest.php
│   ├── ClienteValidationTest.php
│   ├── CatalogoRiscoAuthorizationTest.php
│   ├── CatalogoRiscoValidationTest.php
│   ├── CorsSecurityTest.php
│   ├── PasswordPolicyTest.php
│   ├── SessionAuthenticationTest.php
│   ├── SessionEncryptionTest.php
│   ├── SessionExpirationTest.php
│   ├── TokenPruningTest.php
│   ├── DatabaseIntegrityTest.php
│   ├── EmailNormalizationTest.php
│   ├── PostgreSqlCompatibilityTest.php
│   ├── ApiCacheSecurityTest.php
│   ├── ApiRateLimitingTest.php
│   └── UserResourceSecurityTest.php
│
└── Unit/
    └── DatabaseIsolationTest.php
```

### Executar os testes

Verificar primeiro o isolamento do ambiente:

```bash
php artisan test --filter=DatabaseIsolationTest
```

Executar a suíte completa:

```bash
php artisan test
```

Executar testes específicos:

```bash
php artisan test --filter=AprTransactionTest
```

```bash
php artisan test --filter=ApiRateLimitingTest
```

```bash
php artisan test --filter=UserResourceSecurityTest
```

Os resultados registrados representam a última execução confirmada da suíte e não garantem a ausência de vulnerabilidades.

---

## 🔎 Auditorias de segurança

### Auditoria de dependências

```bash
composer audit
```

Na última auditoria registrada, nenhuma vulnerabilidade conhecida foi reportada após a atualização das dependências afetadas.

### Verificação de compatibilidade

```bash
composer check-platform-reqs
```

### Validação do Composer

```bash
composer validate --strict
```

### Auditoria de credenciais

```bash
gitleaks git --redact=100 --no-banner --log-opts="--all" .
```

Resultado da última auditoria registrada:

- 22 commits analisados.
- Aproximadamente 851,93 KB analisados.
- Nenhum vazamento detectado pelas regras da ferramenta.

Novas auditorias serão realizadas antes da implantação.

### Revisão das alterações

```bash
git status
```

```bash
git diff --check
```

---

## ⚙️ Instalação e configuração

### Pré-requisitos

- PHP compatível com o Laravel utilizado.
- Composer.
- PostgreSQL.
- Git.
- Extensão PDO PostgreSQL.
- Extensão PDO SQLite.
- Navegador atualizado.
- Servidor HTTP para o Front-End.

### 1. Clonar o repositório

```bash
git clone https://github.com/caiomarcellino11/sistema-apr.git
```

```bash
cd sistema-apr
```

O acesso poderá exigir autorização conforme a visibilidade do repositório.

### 2. Instalar as dependências

```bash
cd backend
composer install
```

### 3. Configurar o ambiente

Para uma instalação nova no Windows:

```powershell
Copy-Item .env.example .env
```

No Linux:

```bash
cp .env.example .env
```

### 4. Configurar o banco de dados

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario_da_aplicacao
DB_PASSWORD=
```

Utilize credenciais próprias e nunca compartilhe o arquivo `.env`.

### 5. Configurar as sessões

```dotenv
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_EXPIRE_ON_CLOSE=false
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=false
```

Em produção, com HTTPS, habilite a configuração Secure.

### 6. Configurar Sanctum e CORS

```dotenv
SANCTUM_STATEFUL_DOMAINS=127.0.0.1:5500,127.0.0.1:8000,localhost:5500,localhost:8000

SANCTUM_EXPIRATION=120

CORS_ALLOWED_ORIGINS=http://127.0.0.1:5500,http://localhost:5500
```

### 7. Gerar a chave da aplicação

Somente em uma instalação nova:

```bash
php artisan key:generate
```

### 8. Executar as migrations

Em um banco novo, devidamente configurado:

```bash
php artisan migrate
```

As migrations devem ser executadas com uma conta que possua as permissões necessárias.

> Não regenere a APP_KEY de uma aplicação existente sem avaliar as consequências.

> Não utilize comandos destrutivos em bancos que possuam registros importantes.

### 9. Limpar o cache das configurações

```bash
php artisan config:clear
```

### 10. Iniciar o Back-End

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Endereço da API:

```text
http://127.0.0.1:8000/api
```

### 11. Iniciar o Front-End

Utilize o Live Server no Visual Studio Code.

```text
http://127.0.0.1:5500/frontend/
```

### 12. Executar os testes

```bash
php artisan test --filter=DatabaseIsolationTest
```

Após confirmar o isolamento:

```bash
php artisan test
```

---

## 📈 Roadmap

### Fase 1 — Estrutura inicial

- [x] Estruturação do projeto.
- [x] Configuração do Laravel.
- [x] Modelagem do banco.
- [x] Desenvolvimento da API.
- [x] Implementação dos CRUDs.
- [x] Desenvolvimento do Front-End.
- [x] Emissão de APRs.
- [x] Impressão de documentos.

### Fase 2 — Auditoria de segurança

| Etapa | Descrição | Status |
|---|---|---|
| 1 | Auditoria de dependências | ✅ Concluída |
| 2 | Revisão do `.env.example` | ✅ Concluída |
| 3 | Proteção de arquivos e credenciais | ✅ Concluída |
| 4 | Cookies, CORS e CSRF | ✅ Concluída |
| 5 | Tokens, sessões e credenciais | ✅ Concluída |
| 6 | Integridade do PostgreSQL | ✅ Concluída |
| 7 | Transações, rollback e concorrência | ✅ Implementada e versionada |
| 8 | Revisão geral do código | 🔄 Em desenvolvimento |
| 9 | Documentação final de segurança | ⏳ Pendente |
| 10 | Auditorias e testes finais | ⏳ Pendente |

### Progresso do plano de auditoria

![Progress](https://progress-bar.xyz/70/?title=Auditoria&width=500&color=2563eb)

O percentual representa o andamento das etapas planejadas, não uma classificação absoluta da segurança da aplicação.

### Fase 3 — Modernização visual

- [ ] Redesenhar a página de login.
- [ ] Modernizar o dashboard.
- [ ] Melhorar a responsividade.
- [ ] Aprimorar a experiência do usuário.
- [ ] Melhorar a interface do catálogo.
- [ ] Modernizar o histórico de APRs.
- [ ] Padronizar os componentes visuais.
- [ ] Aprimorar a acessibilidade.

### Fase 4 — Expansão do catálogo

- [ ] Revisar os riscos existentes.
- [ ] Adicionar novas categorias.
- [ ] Expandir as medidas preventivas.
- [ ] Padronizar as informações.
- [ ] Validar o conteúdo com profissionais responsáveis.

### Fase 5 — Evolução funcional

- [ ] Identificação das turmas do SENAI.
- [ ] Associação das APRs às turmas.
- [ ] Melhorar a identificação dos documentos por usuário.
- [ ] Implementar novos filtros.
- [ ] Aprimorar o histórico.
- [ ] Melhorar os relatórios.
- [ ] Revisar o fluxo de elaboração das APRs.
- [ ] Avaliar novas funcionalidades administrativas.

### Fase 6 — Implantação

- [ ] Configurar ambiente de produção.
- [ ] Configurar HTTPS.
- [ ] Revisar permissões.
- [ ] Configurar o scheduler.
- [ ] Implementar estratégia de backup periódico.
- [ ] Configurar monitoramento.
- [ ] Realizar testes de carga.
- [ ] Executar auditoria final.
- [ ] Publicar a aplicação.

---

## 📌 Estado atual

**Última atualização: 30/11/2026.**

O projeto encontra-se na etapa 8 da auditoria final de segurança.

### Marcos recentes

| Etapa | Implementação | Commit |
|---|---|---|
| 5 | Tokens, sessões e credenciais | `89fab83` |
| 6 | Integridade do PostgreSQL | `84f6193` |
| 7 | Atomicidade e concorrência | `b9162c4` |
| 8 | Revisão geral do código | Em desenvolvimento |

### Indicadores

| Indicador | Resultado |
|---|---|
| Testes aprovados | 189 |
| Asserções aprovadas | 1.379 |
| Falhas | 0 |
| Tempo da última execução | 11,96 segundos |
| Migrations executadas | 21 |
| Índices PostgreSQL | 33 |
| Chaves estrangeiras | 6 |
| Criptografia das sessões | Ativada |
| Conta dedicada do PostgreSQL | Configurada |
| Rate limiting | Implementado |
| API Resources | Implementados |
| Plano de auditoria | 70% concluído |
| Implantação | Pendente |

### Melhorias recentes da etapa 8

- [x] Proteção contra cache de respostas privadas.
- [x] Rate limiting autenticado.
- [x] Separação dos limites de leitura e gravação.
- [x] Preservação do acesso ao logout.
- [x] Implementação do UserResource.
- [x] Controle explícito dos atributos retornados.
- [x] Testes automatizados das melhorias.

### Próxima etapa — 8.7

**Atualização automática de hashes de senhas.**

Próximo arquivo planejado:

```text
backend/tests/Feature/PasswordRehashTest.php
```

Atividades pendentes:

- [ ] Criar os quatro testes planejados.
- [ ] Executar os testes isoladamente.
- [ ] Implementar `Hash::needsRehash()`.
- [ ] Validar a atualização após autenticação bem-sucedida.
- [ ] Proteger contra sobrescrita concorrente de senhas.
- [ ] Revisar diferenças de tempo na autenticação.
- [ ] Revisar o gerenciamento de tokens.
- [ ] Executar novamente a suíte completa.
- [ ] Revisar e realizar o commit da etapa 8.

---

## ⚠️ Boas práticas

- Nunca versionar arquivos `.env`.
- Nunca compartilhar credenciais reais.
- Não utilizar contas administrativas nas operações comuns.
- Manter o banco de testes isolado.
- Realizar backups antes de operações administrativas.
- Evitar comandos destrutivos no banco principal.
- Executar testes antes de realizar commits.
- Revisar as dependências periodicamente.
- Manter a documentação atualizada.
- Utilizar HTTPS em produção.
- Submeter as informações técnicas das APRs à revisão profissional.

---

## 👨‍💻 Desenvolvedor

<div align="center">

### Caio Martins

**Estudante de Desenvolvimento de Sistemas — SENAI**

Desenvolvimento Back-End • APIs REST • Segurança de Aplicações • Banco de Dados

[![GitHub](https://img.shields.io/badge/GitHub-caiomarcellino11-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/caiomarcellino11)

</div>

### Conhecimentos aplicados

- Programação Back-End.
- Programação Orientada a Objetos.
- Desenvolvimento de APIs REST.
- Desenvolvimento com Laravel.
- Modelagem de bancos de dados.
- PostgreSQL.
- Autenticação e autorização.
- Segurança de aplicações.
- Criptografia.
- Transações e concorrência.
- Testes automatizados.
- Controle de versão.
- Documentação técnica.
- Automação de processos.
- Arquitetura de software.

---

<div align="center">

**Sistema APR — SENAI Americana**

Desenvolvido com foco em segurança, qualidade de software e evolução contínua.

![Status](https://img.shields.io/badge/Projeto-Em%20Desenvolvimento-orange?style=for-the-badge)

</div>