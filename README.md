<div align="center">

# 🛡️ Sistema APR

### Sistema de Gestão e Emissão de Análise Preliminar de Risco

**SENAI Americana — Desenvolvimento de Sistemas**

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

![Tests](https://img.shields.io/badge/Tests-135%20Passed-success?style=flat-square)
![Assertions](https://img.shields.io/badge/Assertions-580-success?style=flat-square)
![Failures](https://img.shields.io/badge/Failures-0-success?style=flat-square)
![Security](https://img.shields.io/badge/Security%20Audit-50%25-blue?style=flat-square)
![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-orange?style=flat-square)

**Última atualização: 29/11/2026**

</div>

---

## 📖 Sobre o projeto

O Sistema APR é uma aplicação web desenvolvida com o objetivo de digitalizar, organizar e automatizar o processo de elaboração de Análises Preliminares de Risco no ambiente educacional do SENAI.

A plataforma permite que usuários autenticados cadastrem clientes, consultem um catálogo de riscos previamente registrado, organizem etapas de atividades e emitam documentos para impressão ou exportação em PDF.

O projeto busca reduzir o preenchimento repetitivo de informações, melhorar a organização dos documentos e garantir maior controle sobre os registros cadastrados.

Seu desenvolvimento prioriza segurança, organização arquitetural, manutenção, integridade dos dados, automação de processos e experiência do usuário.

A aplicação utiliza uma API REST desenvolvida em Laravel, com autenticação por sessões e tokens através do Laravel Sanctum, persistência de dados em PostgreSQL e interface construída com HTML, CSS e JavaScript.

> O sistema é um projeto educacional. As informações técnicas do catálogo e os documentos emitidos devem ser revisados por profissionais qualificados antes de qualquer utilização em atividades reais.

---

## 📑 Sumário

- [Objetivos](#-objetivos)
- [Funcionalidades](#-funcionalidades)
- [Arquitetura do sistema](#-arquitetura-do-sistema)
- [Tecnologias utilizadas](#-tecnologias-utilizadas)
- [Estrutura do projeto](#-estrutura-do-projeto)
- [Banco de dados](#-banco-de-dados)
- [API REST](#-api-rest)
- [Segurança](#-segurança)
- [Segurança do PostgreSQL](#-segurança-do-postgresql)
- [Automação e manutenção](#-automação-e-manutenção)
- [Testes automatizados](#-testes-automatizados)
- [Auditorias de segurança](#-auditorias-de-segurança)
- [Instalação e configuração](#-instalação-e-configuração)
- [Roadmap de desenvolvimento](#-roadmap-de-desenvolvimento)
- [Auditoria final de segurança](#-auditoria-final-de-segurança)
- [Estado atual do desenvolvimento](#-estado-atual-do-desenvolvimento)
- [Desenvolvimento](#-desenvolvimento)

---

## 🎯 Objetivos

- Digitalizar o processo de elaboração de APRs.
- Centralizar informações em uma aplicação web.
- Automatizar o preenchimento de informações recorrentes.
- Organizar o histórico de documentos.
- Reduzir o retrabalho durante a elaboração de APRs.
- Proteger os dados dos usuários.
- Implementar controle de acesso baseado em permissões.
- Aplicar boas práticas de desenvolvimento Back-End.
- Garantir a manutenção e a evolução do sistema.
- Desenvolver uma aplicação com testes automatizados.
- Aplicar conceitos de segurança de aplicações web.
- Preparar o projeto para uma futura implantação.

---

## 🚀 Funcionalidades

### Autenticação

- Cadastro de usuários.
- Login e logout.
- Autenticação por sessões.
- Autenticação por tokens utilizando Laravel Sanctum.
- Controle de expiração de sessões e tokens.
- Proteção contra tentativas excessivas de login.
- Armazenamento de senhas com hash bcrypt.
- Controle de acesso às rotas protegidas.
- Criptografia das sessões armazenadas.
- Invalidação de sessões durante o logout.

### Gerenciamento de APRs

- Criação de novas APRs.
- Consulta de documentos cadastrados.
- Atualização de documentos.
- Exclusão de documentos.
- Reutilização de APRs existentes.
- Cadastro de etapas da atividade.
- Cadastro de executantes.
- Numeração automática das etapas.
- Histórico individualizado por usuário.
- Associação entre clientes e APRs.
- Visualização para impressão e exportação em PDF.
- Validação das informações recebidas pela API.

### Gerenciamento de clientes

- Cadastro de clientes.
- Consulta de clientes.
- Atualização de informações.
- Exclusão de clientes sem APRs vinculadas.
- Validação dos dados cadastrados.
- Isolamento dos registros por usuário.
- Proteção contra alterações de propriedade.
- Verificação dos relacionamentos antes da exclusão.

### Catálogo de riscos

- Consulta de riscos previamente cadastrados.
- Organização por categorias.
- Preenchimento automático de informações.
- Gerenciamento administrativo do catálogo.
- Restrição de operações de escrita para administradores.
- Validação dos dados cadastrados.
- Controle de acesso baseado em funções.

---

## 🏗️ Arquitetura do sistema

O projeto utiliza uma arquitetura com separação entre Front-End e Back-End, comunicando-se através de uma API REST.

```mermaid
flowchart TD
    A[Usuario] --> B[Front-End]
    B -->|HTTP e JSON| C[API REST - Laravel]
    C --> D[Middlewares de seguranca]
    D --> E[Controllers]
    E --> F[Form Requests]
    E --> G[Models - Eloquent ORM]
    G --> H[(PostgreSQL)]
    C --> I[Laravel Sanctum]
    I --> J[Sessoes e tokens]
    J --> K[Criptografia das sessoes]
    K --> H
```

### Back-End

Responsável pelas regras de negócio, autenticação, autorização, validação, processamento das requisições e comunicação com o banco de dados.

Principais responsabilidades:

- Receber requisições HTTP.
- Validar os dados recebidos.
- Autenticar e autorizar usuários.
- Executar regras de negócio.
- Processar operações de persistência.
- Retornar respostas JSON.
- Tratar erros de maneira controlada.

### Front-End

Responsável pela interface, interação com o usuário, comunicação com a API, preenchimento dos formulários e visualização dos documentos.

Principais responsabilidades:

- Apresentar informações ao usuário.
- Gerenciar formulários.
- Consultar e enviar informações à API.
- Controlar a navegação entre páginas.
- Apresentar mensagens de sucesso e erro.
- Permitir a visualização e impressão de APRs.

### Banco de dados

Responsável pelo armazenamento persistente das informações, relacionamentos, sessões, tokens e registros do sistema.

A aplicação utiliza uma conta dedicada no PostgreSQL, com permissões limitadas às operações necessárias para seu funcionamento.

---

## 💻 Tecnologias utilizadas

### Back-End

| Tecnologia | Finalidade |
|---|---|
| PHP 8.5 | Linguagem utilizada no ambiente de desenvolvimento |
| Laravel 13 | Framework Back-End |
| Laravel Sanctum | Autenticação |
| Eloquent ORM | Persistência e consultas |
| Composer | Gerenciamento de dependências |
| PHPUnit | Testes automatizados |
| Laravel Scheduler | Agendamento de tarefas |

### Front-End

| Tecnologia | Finalidade |
|---|---|
| HTML5 | Estrutura das interfaces |
| CSS3 | Estilização e layout |
| JavaScript | Interatividade e integração com a API |
| Fetch API | Requisições HTTP |

### Banco de dados e infraestrutura

| Tecnologia | Finalidade |
|---|---|
| PostgreSQL 18 | Banco de dados principal |
| SQLite | Banco de dados isolado para testes |
| WSL / Ubuntu | Ambiente de desenvolvimento |
| Git | Controle de versão |
| GitHub | Hospedagem do código-fonte |
| Gitleaks | Auditoria de credenciais |
| Composer Audit | Auditoria de dependências |
| Visual Studio Code | Ambiente de desenvolvimento |

### Mecanismos de segurança

| Tecnologia | Finalidade |
|---|---|
| Bcrypt | Hash de senhas |
| AES-256-CBC | Criptografia utilizada pelo Laravel |
| SCRAM-SHA-256 | Autenticação no PostgreSQL |
| RBAC | Controle de acesso baseado em funções |
| CSRF Protection | Proteção contra requisições indevidas |
| CORS | Controle de origens autorizadas |
| Rate Limiting | Limitação de requisições |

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
│   │   │   └── Requests/
│   │   ├── Logging/
│   │   ├── Models/
│   │   └── Providers/
│   │
│   ├── bootstrap/
│   ├── config/
│   │   ├── app.php
│   │   ├── cors.php
│   │   ├── database.php
│   │   ├── logging.php
│   │   ├── sanctum.php
│   │   └── session.php
│   │
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   │
│   ├── public/
│   │
│   ├── routes/
│   │   ├── api.php
│   │   └── console.php
│   │
│   ├── storage/
│   │
│   ├── tests/
│   │   ├── Feature/
│   │   │   ├── AprAuthorizationTest.php
│   │   │   ├── AprValidationTest.php
│   │   │   ├── AuthSecurityTest.php
│   │   │   ├── AuthValidationTest.php
│   │   │   ├── CorsSecurityTest.php
│   │   │   ├── SessionAuthenticationTest.php
│   │   │   ├── SessionEncryptionTest.php
│   │   │   ├── SessionExpirationTest.php
│   │   │   └── TokenPruningTest.php
│   │   │
│   │   └── Unit/
│   │       └── DatabaseIsolationTest.php
│   │
│   ├── .env.example
│   ├── .gitignore
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── phpunit.xml
│
├── frontend/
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

Estrutura resumida dos principais componentes do projeto.

---

## 🗄️ Banco de dados

O sistema utiliza PostgreSQL como banco de dados principal e SQLite em memória para os testes automatizados.

### Principais entidades

| Entidade | Responsabilidade |
|---|---|
| User | Usuários e autenticação |
| Cliente | Informações dos clientes |
| Apr | Documentos de análise preliminar de risco |
| EtapaApr | Etapas associadas às APRs |
| ExecutanteApr | Executantes vinculados aos documentos |
| CatalogoRisco | Catálogo de riscos e informações associadas |

### Relacionamentos

```mermaid
erDiagram
    USER ||--o{ APR : possui
    USER ||--o{ CLIENTE : possui
    CLIENTE ||--o{ APR : vinculado
    APR ||--o{ ETAPA_APR : contem
    APR ||--o{ EXECUTANTE_APR : possui
```

O diagrama apresenta os relacionamentos esperados pelas regras de negócio da aplicação. As restrições efetivamente presentes no PostgreSQL serão verificadas durante a auditoria de integridade.

O catálogo fornece informações reutilizáveis para o preenchimento das etapas. As informações selecionadas são armazenadas no documento correspondente.

### Tabelas auxiliares

O sistema também utiliza tabelas destinadas a:

- Sessões.
- Tokens de acesso.
- Cache.
- Bloqueios de cache.
- Filas de processamento.
- Histórico de migrations.
- Recuperação de senhas.
- Registro de trabalhos com falha.

### Estratégia de persistência

- Utilização de migrations.
- Relacionamentos através do Eloquent ORM.
- Utilização de chaves estrangeiras.
- Validação dos relacionamentos.
- Transações em operações compostas.
- Controle de propriedade dos registros.
- Separação entre ambiente de desenvolvimento e testes.

---

## 🌐 API REST

A comunicação entre Front-End e Back-End utiliza requisições HTTP e respostas JSON.

### Autenticação

| Método | Endpoint | Descrição |
|---|---|---|
| POST | `/api/register` | Cadastrar usuário |
| POST | `/api/login` | Autenticar usuário |
| POST | `/api/logout` | Encerrar autenticação |
| GET | `/api/user` | Consultar usuário autenticado |
| GET | `/sanctum/csrf-cookie` | Inicializar proteção CSRF |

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

Os endpoints de gerenciamento exigem autenticação.

### Códigos HTTP

| Código | Significado |
|---|---|
| 200 | Requisição realizada com sucesso |
| 201 | Recurso criado |
| 204 | Operação concluída sem conteúdo |
| 401 | Usuário não autenticado |
| 403 | Acesso não autorizado |
| 404 | Recurso não encontrado |
| 405 | Método HTTP não permitido |
| 409 | Conflito com registros existentes |
| 419 | Falha relacionada à sessão ou CSRF |
| 422 | Erro de validação |
| 429 | Limite de requisições excedido |
| 500 | Erro interno |
| 503 | Serviço indisponível |

Para consultar todas as rotas disponíveis:

```bash
php artisan route:list
```

---

## 🔐 Segurança

A segurança é uma das prioridades do desenvolvimento do Sistema APR.

As melhorias são implementadas progressivamente, acompanhadas de testes automatizados e verificações práticas.

### Autenticação e autorização

- Laravel Sanctum.
- Autenticação por sessões e tokens.
- Controle de acesso baseado em funções (RBAC).
- Perfis de aluno e administrador.
- Proteção contra acesso a registros de outros usuários.
- Revogação do token utilizado no logout por Bearer Token.
- Invalidação de sessões no logout por cookies.
- Regeneração da sessão após autenticação.
- Expiração global dos tokens em 120 minutos.
- Expiração por inatividade das sessões em 120 minutos.

### Controle de acesso

| Operação | Aluno | Administrador |
|---|---|---|
| Consultar suas APRs | Permitido | Permitido |
| Criar APRs | Permitido | Permitido |
| Gerenciar seus clientes | Permitido | Permitido |
| Consultar catálogo | Permitido | Permitido |
| Criar itens no catálogo | Bloqueado | Permitido |
| Atualizar catálogo | Bloqueado | Permitido |
| Excluir itens do catálogo | Bloqueado | Permitido |
| Acessar registros de outros usuários | Bloqueado | Bloqueado |

### Segurança de senhas

- Armazenamento utilizando hash bcrypt.
- Política de tamanho mínimo para novas senhas.
- Validação de tamanho máximo.
- Validação do limite de bytes aceito pelo bcrypt.
- Proteção contra entradas inválidas.
- Rejeição de caracteres nulos.
- Compatibilidade com usuários cadastrados anteriormente.
- Mensagens genéricas para credenciais incorretas.
- Proteção contra exposição de hashes nas respostas da API.

### Proteção contra força bruta

- Rate limiting nas rotas de autenticação.
- Limitação de tentativas por endereço IP.
- Limitação de tentativas por e-mail e IP.
- Bloqueio temporário após tentativas excessivas.
- Controle de requisições de cadastro.
- Normalização de informações utilizadas nos limitadores.

### Segurança das requisições

- Validação de dados através de Form Requests.
- Restrição de campos aceitos pela API.
- Proteção contra atribuição indevida de propriedades.
- Verificação de propriedade dos registros.
- Consultas parametrizadas através do ORM.
- Tratamento de identificadores inválidos.
- Limitação do tamanho dos dados recebidos.
- Validação de listas e relacionamentos.

### Segurança dos cookies e sessões

- Cookies de sessão com HttpOnly.
- Configuração SameSite=Lax.
- Proteção CSRF.
- Criptografia do conteúdo das sessões armazenadas.
- Algoritmo AES-256-CBC.
- Armazenamento de sessões no PostgreSQL.
- Expiração por inatividade de 120 minutos.
- Encerramento e invalidação das sessões no logout.
- Testes de recuperação de sessões criptografadas.
- Bloqueio de autenticação com payload corrompido.
- Configuração Secure prevista para implantação HTTPS.

### Configuração das sessões

| Configuração | Valor atual |
|---|---|
| Driver | Database |
| Tempo de expiração | 120 minutos |
| Criptografia | Ativada |
| HttpOnly | Ativado |
| SameSite | Lax |
| Secure Cookie | Desativado no ambiente HTTP local |
| Algoritmo | AES-256-CBC |

A configuração Secure deverá ser habilitada no ambiente de produção com HTTPS.

### Fluxo de autenticação por sessão

```mermaid
flowchart TD
    A[Usuario] --> B[Formulario de login]
    B --> C[Protecao CSRF]
    C --> D[Validacao das credenciais]
    D --> E{Credenciais validas?}
    E -->|Nao| F[Resposta de autenticacao invalida]
    E -->|Sim| G[Regeneracao da sessao]
    G --> H[Criptografia do payload]
    H --> I[(PostgreSQL)]
    G --> J[Cookie de sessao]
    J --> K[Acesso autenticado]
```

### Criptografia das sessões

O conteúdo das sessões é criptografado antes de ser persistido no banco de dados.

```mermaid
flowchart LR
    A[Dados da sessao] --> B[Criptografia Laravel]
    B --> C[Payload criptografado]
    C --> D[(PostgreSQL)]
    D --> E[Descriptografia]
    E --> F[Sessao recuperada]
```

A criptografia protege o campo `payload` da tabela de sessões. Os demais metadados da tabela não são automaticamente criptografados por essa configuração.

### Gerenciamento de credenciais

- Separação entre credenciais administrativas e da aplicação.
- Utilização de uma conta dedicada no PostgreSQL.
- Rotação controlada das credenciais do ambiente local.
- Substituição controlada da chave de criptografia.
- Ausência de chaves anteriores ativas.
- Validação das conexões após a substituição das credenciais.
- Limpeza controlada de sessões e tokens expirados.
- Criptografia das sessões habilitada no ambiente de exemplo.
- Credenciais reais mantidas fora do controle de versão.

Nenhuma senha ou chave privada deve ser armazenada no README, no código-fonte ou no histórico do Git.

### Segurança do CORS

- Origens autorizadas configuráveis pelo ambiente.
- Métodos HTTP definidos explicitamente.
- Cabeçalhos permitidos definidos explicitamente.
- Ausência de curingas nas origens.
- Suporte à autenticação por cookies.
- Testes automatizados para origens permitidas e não permitidas.
- Rejeição de origens desconhecidas.
- Rejeição de origens nulas.
- Restrição de portas não autorizadas.

### Tratamento de erros

- Respostas JSON padronizadas.
- Proteção contra exposição de informações internas.
- Tratamento de erros de autenticação e autorização.
- Preservação das mensagens de validação.
- Sanitização de exceções nos canais de log configurados.
- Rotação e retenção dos logs.
- Tratamento de erros HTTP.
- Preservação de cabeçalhos relevantes nas respostas.

### Proteção do repositório

- Arquivos de ambiente ignorados pelo Git.
- Proteção de chaves privadas.
- Proteção de backups e logs.
- Dependências não versionadas.
- Arquivo `.env.example` sem credenciais reais.
- Auditoria do histórico Git utilizando Gitleaks.
- Versionamento das configurações de exemplo.
- Separação entre configurações locais e código-fonte.

---

## 🛡️ Segurança do PostgreSQL

A aplicação utiliza uma conta de banco de dados dedicada, seguindo o princípio do menor privilégio.

### Melhorias implementadas

- Separação entre conta administrativa e conta da aplicação.
- Remoção de privilégios de superusuário da conexão do Laravel.
- Restrição de criação de bancos e usuários.
- Restrição de privilégios de replicação.
- Permissões específicas para tabelas e sequências.
- Restrição de alterações estruturais pela conta da aplicação.
- Isolamento de conexões através do `pg_hba.conf`.
- Autenticação SCRAM-SHA-256.
- Backup preventivo antes de alterações administrativas.
- Rotação das credenciais administrativas e da aplicação.
- Validação das permissões por consultas e testes de integração.

### Princípio do menor privilégio

```mermaid
flowchart LR
    A[Laravel] --> B[Usuario dedicado]
    B --> C{Regras de autenticacao}
    C -->|Permitido| D[(Banco APR)]
    C -->|Bloqueado| E[Outros bancos]
    F[Administrador] --> G[Administracao e migrations]
    G --> D
```

### Permissões da conta da aplicação

| Operação | Permissão |
|---|---|
| Consultar tabelas autorizadas | Permitida |
| Inserir registros autorizados | Permitida |
| Atualizar registros autorizados | Permitida |
| Excluir registros autorizados | Permitida |
| Utilizar sequências autorizadas | Permitida |
| Consultar histórico de migrations | Permitida |
| Criar novos bancos | Bloqueada |
| Criar usuários | Bloqueada |
| Criar tabelas no schema público | Bloqueada |
| Alterar estruturas pertencentes ao administrador | Bloqueada |
| Acessar outros bancos pelas regras locais configuradas | Bloqueada |
| Executar operações de superusuário | Bloqueada |

As permissões de funcionamento da aplicação são separadas das permissões necessárias para migrations e administração do banco.

As configurações administrativas do PostgreSQL são locais e não são armazenadas no repositório.

### Backup preventivo

Antes das alterações administrativas, foi realizado um backup lógico do banco utilizado pelo Sistema APR.

A estratégia inclui:

- Armazenamento fora do repositório.
- Restrição de permissões do arquivo.
- Proteção das informações armazenadas.
- Verificação da estrutura do backup.
- Preservação dos registros existentes.

A realização de um teste completo de restauração permanece como melhoria futura.

---

## ⏰ Automação e manutenção

O projeto possui uma rotina agendada para a limpeza de tokens expirados do Laravel Sanctum.

```bash
php artisan sanctum:prune-expired --hours=24
```

### Configuração

- Frequência: diária.
- Horário: 03h.
- Fuso horário: America/Sao_Paulo.
- Retenção adicional após expiração: 24 horas.
- Proteção contra execuções simultâneas.

A rotina foi validada por testes automatizados que verificam a remoção de tokens antigos e a preservação de tokens válidos.

### Fluxo da manutenção

```mermaid
flowchart TD
    A[Laravel Scheduler] --> B[Execucao diaria]
    B --> C[Verificacao dos tokens]
    C --> D{Token elegivel para limpeza?}
    D -->|Sim| E[Remover token expirado]
    D -->|Nao| F[Preservar token]
```

Para consultar as tarefas agendadas:

```bash
php artisan schedule:list
```

A execução automática depende da ativação do scheduler no ambiente de implantação.

---

## 🧪 Testes automatizados

O projeto utiliza PHPUnit para validar funcionalidades e mecanismos de segurança.

Os testes são executados utilizando SQLite em memória, de forma isolada do PostgreSQL utilizado pela aplicação.

<div align="center">

| Testes aprovados | Asserções aprovadas | Falhas |
|:---:|:---:|:---:|
| **135** | **580** | **0** |

</div>

### Últimos resultados confirmados

| Indicador | Resultado |
|---|---|
| Testes executados | 135 |
| Testes aprovados | 135 |
| Asserções aprovadas | 580 |
| Falhas | 0 |
| Tempo de execução | 7,19 segundos |
| Banco utilizado nos testes | SQLite em memória |

### Áreas cobertas

- Isolamento do banco de testes.
- Autenticação.
- Autorização.
- Controle de acesso administrativo.
- Segurança dos tokens.
- Expiração das sessões.
- Criptografia das sessões.
- Recuperação de sessões criptografadas.
- Invalidação das sessões no logout.
- Rejeição de payloads inválidos.
- Política de senhas.
- Rate limiting.
- Validação de APRs.
- Validação de clientes.
- Validação do catálogo de riscos.
- Segurança do CORS.
- Tratamento de erros.
- Sanitização de exceções.
- Limpeza de tokens expirados.
- Validação da estrutura criada pelas migrations.

### Principais classes de testes

| Classe | Responsabilidade |
|---|---|
| DatabaseIsolationTest | Isolamento do banco de testes |
| DatabaseConfigurationTest | Configuração do SQLite |
| DatabaseMigrationTest | Estrutura das tabelas |
| AprAuthorizationTest | Autorização das APRs |
| AprCamposOpcionaisTest | Campos opcionais |
| AprValidationTest | Validação das APRs |
| AuthRateLimitingTest | Limitação de requisições |
| AuthSecurityTest | Segurança da autenticação |
| AuthValidationTest | Validação da autenticação |
| CatalogoRiscoAuthorizationTest | Permissões do catálogo |
| CatalogoRiscoValidationTest | Validação do catálogo |
| ClienteAuthorizationTest | Autorização dos clientes |
| ClienteValidationTest | Validação dos clientes |
| CorsSecurityTest | Segurança das origens |
| PasswordPolicyTest | Política de senhas |
| SanitizarExcecoesTest | Proteção dos logs |
| SecureErrorHandlingTest | Tratamento seguro de erros |
| SessionAuthenticationTest | Autenticação por sessão |
| SessionEncryptionTest | Criptografia das sessões |
| SessionExpirationTest | Expiração das sessões |
| TokenPruningTest | Limpeza de tokens |

### Testes de criptografia das sessões

A classe `SessionEncryptionTest.php` possui quatro testes específicos.

| Teste | Resultado |
|---|---|
| Armazenamento criptografado do payload | Aprovado |
| Recuperação da sessão criptografada | Aprovado |
| Bloqueio de autenticação com payload inválido | Aprovado |
| Invalidação da sessão criptografada no logout | Aprovado |

A execução isolada da classe apresentou:

- 4 testes aprovados.
- 15 asserções aprovadas.
- Nenhuma falha.

### Executar todos os testes

```bash
cd backend
php artisan test
```

### Verificar o isolamento do banco

```bash
php artisan test --filter=DatabaseIsolationTest
```

### Testar o CORS

```bash
php artisan test --filter=CorsSecurityTest
```

### Testar a autenticação

```bash
php artisan test --filter=AuthSecurityTest
```

### Testar a limpeza de tokens

```bash
php artisan test --filter=TokenPruningTest
```

### Testar a autenticação por sessão

```bash
php artisan test --filter=SessionAuthenticationTest
```

### Testar a criptografia das sessões

```bash
php artisan test --filter=SessionEncryptionTest
```

### Testar a expiração das sessões

```bash
php artisan test --filter=SessionExpirationTest
```

### Evolução dos testes

| Marco do desenvolvimento | Testes | Asserções |
|---|---:|---:|
| Início da auditoria final | 118 | 533 |
| Melhorias do CORS | 126 | 554 |
| Limpeza de tokens expirados | 131 | 565 |
| Criptografia das sessões | 135 | 580 |

### Validação prática

Além dos testes automatizados, foram realizadas verificações no ambiente local:

- Conexão do Laravel com o PostgreSQL.
- Funcionamento da conta dedicada.
- Bloqueio de conexão com outro banco.
- Validação das credenciais substituídas.
- Login pelo Front-End.
- Acesso ao dashboard.
- Consulta ao histórico de APRs.
- Consulta ao catálogo de riscos.
- Armazenamento criptografado das sessões no PostgreSQL.
- Recuperação do payload criptografado com a chave atual.
- Encerramento da sessão durante o logout.
- Verificação das quantidades de registros existentes.

> Os resultados representam as últimas execuções confirmadas e não constituem uma garantia de ausência de vulnerabilidades.

---

## 🔎 Auditorias de segurança

### Dependências

```bash
composer audit
```

Na última auditoria registrada, nenhuma vulnerabilidade conhecida foi reportada pelo Composer após a atualização das dependências afetadas.

### Verificar compatibilidade do ambiente

```bash
composer check-platform-reqs
```

### Validar arquivos do Composer

```bash
composer validate --strict
```

### Auditoria de credenciais

```bash
gitleaks git --redact=100 --no-banner --log-opts="--all" .
```

Na última análise registrada:

- 22 commits analisados.
- Aproximadamente 851,93 KB analisados.
- Nenhum vazamento detectado pelas regras da ferramenta.

A auditoria corresponde ao histórico disponível no momento da execução e não inclui automaticamente os commits realizados posteriormente.

Novas auditorias deverão ser realizadas antes da implantação.

### Verificação do repositório

```bash
git status
```

```bash
git diff --check
```

As alterações são revisadas e testadas antes de serem registradas no Git.

---

## ⚙️ Instalação e configuração

### Pré-requisitos

- PHP compatível com a versão do Laravel utilizada.
- Composer.
- PostgreSQL.
- Extensões PHP necessárias.
- PDO PostgreSQL.
- PDO SQLite para os testes.
- Git.
- Navegador atualizado.
- Servidor HTTP local para o Front-End.

### 1. Clonar o repositório

```bash
git clone https://github.com/caiomarcellino11/sistema-apr.git
cd sistema-apr
```

O acesso ao repositório poderá exigir autorização conforme sua configuração de visibilidade.

### 2. Instalar as dependências

```bash
cd backend
composer install
```

### 3. Configurar o ambiente

Em uma instalação nova, crie o arquivo `.env` a partir do `.env.example`.

Linux:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Configure as credenciais do seu próprio banco de dados.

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

### 4. Configurar as sessões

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

Em ambientes de produção com HTTPS, a configuração Secure deverá ser habilitada.

### 5. Configurar o Sanctum e o CORS

```dotenv
SANCTUM_STATEFUL_DOMAINS=127.0.0.1:5500,127.0.0.1:8000,localhost:5500,localhost:8000

SANCTUM_EXPIRATION=120

CORS_ALLOWED_ORIGINS=http://127.0.0.1:5500,http://localhost:5500
```

As origens devem corresponder aos endereços utilizados pelo Front-End.

### 6. Gerar a chave da aplicação

Somente para uma instalação nova:

```bash
php artisan key:generate
```

Não compartilhe o valor gerado.

### 7. Preparar o banco de dados

Em um banco novo e devidamente configurado:

```bash
php artisan migrate
```

As migrations devem ser executadas com uma conta que possua as permissões necessárias para criar e alterar a estrutura do banco.

Após a preparação do banco, configure a conta dedicada da aplicação com os privilégios necessários para seu funcionamento.

A configuração dos privilégios administrativos deve ser realizada separadamente.

> Não sobrescreva arquivos `.env` existentes nem regenere a chave de uma instalação em uso sem avaliar as consequências.

> Não utilize comandos de recriação do banco em ambientes que possuam registros importantes.

### 8. Limpar o cache das configurações

```bash
php artisan config:clear
```

### 9. Iniciar o Back-End

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

API:

```text
http://127.0.0.1:8000/api
```

Mantenha o terminal do servidor aberto durante a utilização do sistema.

### 10. Iniciar o Front-End

Abra a pasta do projeto no Visual Studio Code e utilize o Live Server.

Endereço de desenvolvimento:

```text
http://127.0.0.1:5500/frontend/
```

Utilize o mesmo hostname previsto nas configurações do Sanctum e do CORS.

### 11. Executar os testes

Em outro terminal, dentro da pasta `backend`:

```bash
php artisan test --filter=DatabaseIsolationTest
```

Após confirmar o isolamento:

```bash
php artisan test
```

---

## 📈 Roadmap de desenvolvimento

### Fase 1 — Estrutura inicial

- [x] Estruturação do Back-End.
- [x] Integração com PostgreSQL.
- [x] Desenvolvimento da API REST.
- [x] Desenvolvimento das interfaces.
- [x] Cadastro e gerenciamento de APRs.
- [x] Integração do catálogo.
- [x] Visualização para impressão.

### Fase 2 — Segurança da aplicação

- [x] Autenticação com Laravel Sanctum.
- [x] Controle de acesso RBAC.
- [x] Isolamento de registros por usuário.
- [x] Proteção contra força bruta.
- [x] Política de senhas.
- [x] Validação das requisições.
- [x] Tratamento seguro de erros.
- [x] Sanitização de exceções.
- [x] Proteção de arquivos sensíveis.
- [x] CORS dinâmico.
- [x] Proteção CSRF.
- [x] Expiração e revogação de tokens.
- [x] Agendamento da limpeza de tokens.
- [x] Usuário dedicado no PostgreSQL.
- [x] Isolamento de conexões entre bancos.
- [x] Backup preventivo.
- [x] Substituição das credenciais do PostgreSQL.
- [x] Substituição controlada da APP_KEY.
- [x] Limpeza de sessões e tokens expirados.
- [x] Criptografia das sessões.
- [x] Validação prática do login e logout.
- [x] Testes automatizados de criptografia.
- [x] Atualização das configurações de exemplo.
- [ ] Auditoria de integridade do banco.
- [ ] Revisão das chaves estrangeiras.
- [ ] Testes de transações e rollback.
- [ ] Revisão final da segurança.
- [ ] Documentação técnica de segurança.
- [ ] Auditoria final das dependências.
- [ ] Auditoria final de credenciais.

### Fase 3 — Modernização visual

- [ ] Modernização do dashboard.
- [ ] Melhoria da experiência do usuário.
- [ ] Melhoria da responsividade.
- [ ] Organização das interfaces.
- [ ] Melhoria dos formulários.
- [ ] Padronização das mensagens.
- [ ] Identificação das turmas do SENAI.
- [ ] Melhoria da identificação dos documentos.
- [ ] Melhoria da identificação das APRs de cada usuário.
- [ ] Revisão de acessibilidade.
- [ ] Avaliação de novas funcionalidades.

### Fase 4 — Expansão do catálogo

- [ ] Levantamento de informações com os instrutores.
- [ ] Organização das informações coletadas.
- [ ] Expansão das categorias de atividades.
- [ ] Organização dos riscos catalogados.
- [ ] Revisão técnica das informações.
- [ ] Melhorias no preenchimento automático.
- [ ] Revisão dos mecanismos de busca e seleção.
- [ ] Validação das informações por profissionais qualificados.

### Fase 5 — Evolução funcional

- [ ] Aprimoramento do histórico.
- [ ] Novas automações.
- [ ] Melhorias na gestão de executantes.
- [ ] Reutilização de informações anteriores.
- [ ] Aprimoramento da edição de documentos.
- [ ] Aprimoramento da duplicação de APRs.
- [ ] Melhoria dos filtros de pesquisa.
- [ ] Melhorias na geração de PDF.
- [ ] Ampliação dos testes automatizados.

### Fase 6 — Implantação

- [ ] Revisão das configurações de produção.
- [ ] Configuração de HTTPS.
- [ ] Configuração de cookies seguros.
- [ ] Configuração do banco de produção.
- [ ] Definição das origens autorizadas em produção.
- [ ] Ativação do scheduler.
- [ ] Configuração de backups.
- [ ] Teste de restauração de backups.
- [ ] Hospedagem do Back-End.
- [ ] Hospedagem definitiva do Front-End.
- [ ] Monitoramento da aplicação.
- [ ] Testes em produção.
- [ ] Documentação final.

---

## 📋 Auditoria final de segurança

A auditoria final foi dividida em dez etapas principais, permitindo acompanhar a evolução das melhorias de forma organizada.

| Etapa | Status |
|---|---|
| 1. Auditoria das dependências | ✅ Concluída |
| 2. Revisão do `.env.example` | ✅ Concluída |
| 3. Proteção de arquivos e credenciais | ✅ Concluída |
| 4. Cookies, CORS e CSRF | ✅ Concluída |
| 5. Tokens, sessões e credenciais | ✅ Concluída |
| 6. Integridade do PostgreSQL | 🔄 Próxima etapa |
| 7. Transações e rollback | ⏳ Pendente |
| 8. Revisão final do código | ⏳ Pendente |
| 9. Documentação de segurança | ⏳ Pendente |
| 10. Testes finais e commit | ⏳ Pendente |

<div align="center">

### Progresso da auditoria

![Progress](https://img.shields.io/badge/Progresso-50%25-blue?style=for-the-badge)

`██████████░░░░░░░░░░`

**5 de 10 etapas concluídas**

</div>

O percentual representa a conclusão das etapas planejadas, não uma medição absoluta da segurança da aplicação.

### Etapa 5 — Tokens, sessões e credenciais

- [x] Auditoria dos tokens existentes.
- [x] Revisão da expiração e revogação.
- [x] Limpeza automática dos tokens.
- [x] Auditoria da criptografia e sessões.
- [x] Backup preventivo do PostgreSQL.
- [x] Criação de um usuário exclusivo para a aplicação.
- [x] Integração do Laravel com a conta dedicada.
- [x] Isolamento entre bancos.
- [x] Substituição das senhas do PostgreSQL.
- [x] Substituição controlada da APP_KEY.
- [x] Criptografia das sessões.
- [x] Testes finais e documentação.

**Progresso da etapa 5: 100%.**

---

## 📌 Estado atual do desenvolvimento

**Última atualização: 29/11/2026.**

O Sistema APR encontra-se em desenvolvimento, atualmente na fase de auditoria final de segurança.

### Último marco concluído

Etapa 5 — Tokens, sessões e credenciais.

Foram concluídas as seguintes melhorias:

- Criação de uma conta dedicada no PostgreSQL.
- Aplicação do princípio do menor privilégio.
- Isolamento de conexões entre bancos.
- Validação das permissões da aplicação.
- Rotação das credenciais do ambiente local.
- Substituição da APP_KEY.
- Remoção das sessões e tokens expirados identificados.
- Ativação da criptografia das sessões.
- Validação da criptografia diretamente no PostgreSQL.
- Validação prática do login e logout.
- Implementação de quatro testes de criptografia.
- Atualização do `.env.example`.
- Aprovação de 135 testes e 580 asserções.

### Indicadores atuais

| Indicador | Situação |
|---|---|
| Testes automatizados | 135 aprovados |
| Asserções | 580 aprovadas |
| Falhas na última execução | 0 |
| Criptografia das sessões | Ativada |
| Conta dedicada do PostgreSQL | Configurada |
| Isolamento entre bancos | Validado |
| Rotação das credenciais locais | Concluída |
| Limpeza dos tokens expirados | Implementada |
| Scheduler | Configurado, aguardando ativação definitiva |
| Auditoria final de segurança | 50% |
| Implantação definitiva | Pendente |

---

## 🔜 Próximos passos

### Etapa 6 — Auditoria de integridade do PostgreSQL

A próxima etapa será dedicada à análise da consistência e integridade dos registros existentes no banco de dados.

Atividades planejadas:

- [ ] Verificar a estrutura atual das tabelas.
- [ ] Consultar as restrições de integridade.
- [ ] Verificar as chaves estrangeiras.
- [ ] Identificar possíveis registros órfãos.
- [ ] Verificar APRs sem usuários associados.
- [ ] Verificar clientes sem usuários associados.
- [ ] Verificar incompatibilidades de propriedade.
- [ ] Verificar etapas sem APRs associadas.
- [ ] Verificar executantes sem APRs associados.
- [ ] Investigar possíveis registros duplicados.
- [ ] Revisar índices e restrições.
- [ ] Verificar os comportamentos de exclusão.
- [ ] Documentar os resultados encontrados.

As primeiras verificações serão realizadas exclusivamente através de consultas de auditoria, sem modificar ou excluir registros existentes.

### Etapa 7 — Transações e rollback

Após a auditoria de integridade, serão realizadas verificações adicionais sobre as operações que envolvem múltiplas tabelas.

Atividades planejadas:

- [ ] Revisar as transações existentes.
- [ ] Testar falhas durante operações compostas.
- [ ] Validar o rollback de transações.
- [ ] Verificar a preservação de registros.
- [ ] Avaliar operações concorrentes.
- [ ] Criar novos testes automatizados.

A implantação permanece planejada para as etapas finais do desenvolvimento.

---

## ⚠️ Boas práticas e observações

- Não versionar arquivos `.env`.
- Não compartilhar credenciais reais.
- Não armazenar chaves privadas no código-fonte.
- Não utilizar a conta administrativa para o funcionamento cotidiano da aplicação.
- Executar testes antes de publicar alterações.
- Manter o ambiente de testes isolado.
- Preservar os registros existentes durante alterações.
- Realizar backups antes de operações administrativas.
- Utilizar informações fictícias durante testes.
- Revisar as dependências periodicamente.
- Validar configurações antes da implantação.
- Utilizar HTTPS no ambiente de produção.
- Manter a documentação atualizada.
- Não considerar os testes automatizados uma garantia absoluta de segurança.
- Submeter as informações técnicas das APRs à revisão profissional.

---

## 👨‍💻 Desenvolvimento

Projeto desenvolvido no contexto do curso técnico de Desenvolvimento de Sistemas do SENAI Americana.

### Desenvolvedor

**Caio Martins**

Estudante de Desenvolvimento de Sistemas, com foco em desenvolvimento Back-End, APIs REST, segurança de aplicações e bancos de dados relacionais.

### Conhecimentos aplicados

- Programação Back-End.
- Programação Orientada a Objetos.
- Arquitetura de APIs REST.
- Modelagem de bancos de dados.
- Desenvolvimento com Laravel.
- Autenticação e autorização.
- Segurança de aplicações web.
- Criptografia.
- Testes automatizados.
- Controle de versão.
- Documentação técnica.
- Automação de processos.
- Manutenção e evolução de software.

### GitHub

[![GitHub](https://img.shields.io/badge/GitHub-caiomarcellino11-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/caiomarcellino11)

---

<div align="center">

# 🛡️ Sistema APR

### Tecnologia, segurança e automação

**SENAI Americana — Desenvolvimento de Sistemas**

PHP • Laravel • PostgreSQL • JavaScript

![Tests](https://img.shields.io/badge/135-Testes%20Aprovados-success)
![Assertions](https://img.shields.io/badge/580-Asserções%20Aprovadas-success)
![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-orange)

*Projeto educacional em desenvolvimento.*

*Documentação atualizada conforme a evolução da aplicação.*

</div>