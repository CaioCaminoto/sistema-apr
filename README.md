<div align="center">

# 🛡️ Sistema APR

### Sistema de Gestão e Emissão de Análise Preliminar de Risco

**SENAI Americana — Desenvolvimento de Sistemas**

[![Acessar aplicação](https://img.shields.io/badge/Acessar-Sistema%20APR-B91C36?style=for-the-badge&logo=render&logoColor=white)](https://sistema-apr.onrender.com/)

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Testes-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Render](https://img.shields.io/badge/Render-Deploy-000000?style=for-the-badge&logo=render&logoColor=white)

![Tests](https://img.shields.io/badge/Testes-490%20aprovados-success?style=flat-square)
![Assertions](https://img.shields.io/badge/Asserções-3163-success?style=flat-square)
![Failures](https://img.shields.io/badge/Falhas-0-success?style=flat-square)
![Status](https://img.shields.io/badge/Status-Demonstração%20online-blue?style=flat-square)

**Última atualização: 01/12/2026**

</div>

---

## 📖 Sobre o projeto

O **Sistema APR** é uma aplicação web desenvolvida no contexto do curso técnico de Desenvolvimento de Sistemas do SENAI Americana. O projeto digitaliza e organiza a elaboração de Análises Preliminares de Risco (APR), reduzindo o preenchimento repetitivo e facilitando a consulta, reutilização e emissão dos documentos.

O usuário autenticado pode cadastrar clientes, selecionar ambientes do SENAI, consultar modelos de riscos, registrar etapas e executantes de uma atividade e emitir a ficha no formato original para impressão ou exportação em PDF pelo navegador. Cada APR possui um código público aleatório, exclusivo e independente de seu ID numérico interno.

O desenvolvimento combina uma API REST em Laravel, persistência relacional em PostgreSQL, interface em HTML/CSS/JavaScript e testes automatizados isolados em SQLite. A versão de demonstração está hospedada no Render por meio de Docker, sem depender de um computador local ligado.

> **Finalidade educacional:** os modelos do catálogo são referências de perigos potenciais, e não avaliações técnicas definitivas. O sistema não autoriza a realização de atividades, não substitui a análise do ambiente real nem a orientação de profissionais qualificados. Riscos, medidas de controle e EPIs devem ser revisados pelo responsável técnico. Utilize apenas dados fictícios na demonstração pública.

## 📑 Sumário

- [Demonstração online](#-demonstração-online)
- [Objetivos](#-objetivos)
- [Funcionalidades](#-funcionalidades)
- [Catálogos e sugestões por ambiente](#-catálogos-e-sugestões-por-ambiente)
- [Identificação das APRs](#-identificação-das-aprs)
- [Tecnologias](#-tecnologias)
- [Arquitetura](#-arquitetura)
- [Estrutura do projeto](#-estrutura-do-projeto)
- [Banco de dados](#-banco-de-dados)
- [API REST](#-api-rest)
- [Segurança](#-segurança)
- [Transações e concorrência](#-transações-e-concorrência)
- [Automação e manutenção](#-automação-e-manutenção)
- [Testes e qualidade](#-testes-e-qualidade)
- [Instalação local](#-instalação-local)
- [Implantação no Render](#-implantação-no-render)
- [Roadmap e limitações](#-roadmap-e-limitações)
- [Autores do projeto](#-autores-do-projeto)

---

## 🌐 Demonstração online

**[https://sistema-apr.onrender.com/](https://sistema-apr.onrender.com/)**

| Indicador | Situação registrada |
|---|---|
| Plataforma | Render |
| Ambiente | Demonstração educacional |
| Web Service | Docker / Apache / PHP 8.5 |
| Banco de dados | Render PostgreSQL 18 |
| Região | Oregon (US West) |
| Branch de implantação | `deploy/render` |
| Primeiro deploy | `0fb7754` — 01/12/2026 |
| Resultado do primeiro deploy | Deploy succeeded / Live |
| Duração registrada | 1 min 56 s |
| Planos selecionados | Free (US$ 0/mês de compute) |

O status de implantação foi confirmado no painel do Render. A validação funcional completa do ambiente online ainda deve ser registrada. O endereço público não implica disponibilidade contínua nem certificação de segurança.

### Como experimentar

1. Acesse o endereço da demonstração.
2. Cadastre uma conta fictícia com uma senha exclusiva de teste.
3. Consulte os ambientes e modelos de referência no formulário de nova APR.
4. Crie um documento fictício para verificar a listagem, pesquisa, reutilização e emissão da ficha.
5. Encerre a sessão ao terminar.

Não utilize credenciais reaproveitadas de outras contas, informações pessoais de alunos ou dados de atividades reais nesta demonstração.

### Limitações da hospedagem gratuita

- O Web Service entra em repouso após 15 minutos sem tráfego; a reativação pode levar aproximadamente um minuto.
- O PostgreSQL gratuito possui 1 GB de armazenamento e expira 30 dias após sua criação. É necessário planejar a migração ou o descarte seguro dos dados.
- O armazenamento local do contêiner é efêmero: arquivos de log e outros dados locais podem ser perdidos em reinicializações, novos deploys ou repouso.
- Há limites de horas de instância, tráfego e minutos de build. Consulte o painel para acompanhar consumo e possíveis cobranças.

A hospedagem gratuita destina-se à demonstração, não a uma operação institucional definitiva. Referência: [Render — Deploy for Free](https://render.com/docs/free).

---

## 🎯 Objetivos

- Digitalizar e centralizar a elaboração de APRs.
- Reduzir tarefas repetitivas por meio de catálogos e reutilização de documentos.
- Proteger o acesso e a propriedade dos registros de cada usuário.
- Preservar a integridade referencial e transacional dos dados.
- Aplicar conceitos de APIs REST, arquitetura em camadas e segurança de aplicações.
- Facilitar manutenção, evolução, testes e implantação do software.

## 🚀 Funcionalidades

| Módulo | Funcionalidades implementadas |
|---|---|
| Autenticação | Cadastro, login, logout, sessão via Sanctum e autenticação Bearer pela API |
| Usuários | Perfis aluno e administrador, proteção de rotas e isolamento de registros |
| Clientes | Cadastro, consulta, atualização e exclusão pela API; cadastro e seleção na interface |
| APRs | CRUD pela API, criação, listagem, reutilização e exclusão pela interface |
| Etapas e executantes | Campos dinâmicos, numeração de etapas e informações dos participantes |
| Identificação | Código público exclusivo, permanente e gerado pelo servidor |
| Histórico | Pesquisa por código, cliente, atividade ou local e filtro por local |
| Ambientes | 58 salas e espaços pesquisáveis, com opção de local manual |
| Riscos | 60 modelos em 19 categorias, pesquisa e filtros independentes por etapa |
| Sugestões contextuais | Priorização de modelos conforme ambientes com associação conhecida |
| Emissão | Ficha original em A4, impressão e exportação PDF pelo navegador |
| Interface | Login e dashboard modernizados, responsividade e navegação entre seções |
| Administração do catálogo | Cadastro, atualização e exclusão restritos ao administrador na API |

A API oferece atualização de APRs com controle de versão; a edição completa pelo dashboard permanece uma possibilidade de evolução. O código público é exibido no site e não modifica a ficha impressa original.

## 🗂️ Catálogos e sugestões por ambiente

### Indicadores

| Recurso | Quantidade confirmada |
|---|---:|
| Salas e espaços disponíveis no Front-End | 58 |
| Modelos iniciais de riscos | 6 |
| Modelos adicionais de ambientes do SENAI | 9 |
| Modelos complementares | 45 |
| Total de modelos | **60** |
| Categorias | **19** |

Os espaços são selecionados por meio de pesquisa e utilizados no campo de local da APR. O catálogo de ambientes atual é mantido na interface; não corresponde a um cadastro de turmas ou a um relacionamento relacional entre salas e riscos.

### Distribuição dos modelos

| Categoria | Modelos |
|---|---:|
| Ambientes de Estudo | 2 |
| Automação | 5 |
| Eletrônica | 3 |
| Elétrica | 5 |
| Hidráulica | 2 |
| Informática | 3 |
| Laboratórios | 3 |
| Logística e Armazenagem | 4 |
| Mecânica e Manutenção | 4 |
| Movimentação de Cargas | 1 |
| Máquinas e Equipamentos | 6 |
| Oficinas | 1 |
| Pneumática | 3 |
| Produtos Químicos | 1 |
| Riscos Gerais | 6 |
| Soldagem | 2 |
| Trabalho a Quente | 1 |
| Trabalho em Altura | 1 |
| Têxtil e Costura | 7 |
| **Total** | **60** |

### Sugestões contextuais

| Ambiente | Categoria priorizada |
|---|---|
| Têxtil, Costura_1, Costura_2 | Têxtil e Costura |
| CNC | Máquinas e Equipamentos |
| Biblioteca, Auditório | Ambientes de Estudo |
| Salas sem associação confirmada | Catálogo completo, sem priorização específica |

O sistema reorganiza as opções de referência sem restringir a pesquisa aos modelos sugeridos. O usuário continua responsável por selecionar o modelo adequado e submeter o documento à validação técnica. Não há aplicação automática de um modelo apenas por selecionar uma sala.

### Inicialização dos catálogos

O `DatabaseSeeder` chama os três seeders em sequência:

```text
CatalogoRiscoSeeder
CatalogoRiscoAmbientesSenaiSeeder
CatalogoRiscoComplementarSenaiSeeder
```

A execução integrada foi confirmada no PostgreSQL local, mantendo 60 registros após novas execuções. A criação automática do usuário fictício padrão do Laravel foi removida do Seeder principal. Contas existentes não são excluídas.

## 🆔 Identificação das APRs

Exemplo ilustrativo: `APR-K8M4-X2P7`.

| Identificador | Finalidade |
|---|---|
| `id` | Chave primária e relacionamentos internos |
| `codigo_publico` | Identificação visível na interface e pesquisa |
| `versao` | Controle otimista de concorrência nas atualizações |

O código público é gerado no Back-End com `random_int()`, utilizando oito caracteres de um alfabeto de 32 símbolos, sem caracteres visualmente ambíguos. O banco aplica unicidade e obrigatoriedade; a criação prevê novas tentativas em caso de conflito de código. APRs anteriores receberam códigos durante a atualização da estrutura.

O código permanece estável durante as atualizações normais do documento. Reutilizar os dados de uma APR para criar outra produz um novo identificador. A identificação não substitui autenticação nem autorização; as operações internas continuam vinculadas ao ID e ao proprietário. Os IDs numéricos ainda existem nas rotas internas da API.

---

## 💻 Tecnologias

| Tecnologia | Responsabilidade |
|---|---|
| PHP 8.5 / Laravel 13 | Regras de negócio, validação e API REST |
| Laravel Sanctum | Autenticação por sessão e tokens |
| Eloquent ORM / PDO | Persistência e consultas parametrizadas |
| PostgreSQL 18 | Banco relacional principal |
| SQLite | Banco em memória para testes isolados |
| Composer / Artisan | Dependências e comandos da aplicação |
| PHPUnit / Laravel Pint | Testes automatizados e padronização PHP |
| HTML5, CSS3, JavaScript ES6 | Interface sem framework Front-End |
| Fetch API / JSON | Comunicação HTTP |
| Docker / Apache | Empacotamento e servidor HTTP de implantação |
| Render | Hospedagem da aplicação e do banco de demonstração |
| Git / GitHub | Versionamento e distribuição do código |

## 🏗️ Arquitetura

O projeto separa interface, comunicação HTTP, validação, regras de negócio e persistência.

```mermaid
flowchart TD
    U[Usuário] --> F[Front-End HTML CSS JavaScript]
    F -->|HTTPS / JSON| R[Rotas da API REST]
    R --> M[Middlewares de segurança e autenticação]
    M --> C[Controllers e Form Requests]
    C --> S[Services e regras de negócio]
    S --> E[Models e Eloquent ORM]
    E --> P[(PostgreSQL)]
    C --> J[Respostas JSON e Resources]
    J --> F
    S --> A[Auditoria operacional]
```

| Camada | Responsabilidade |
|---|---|
| Front-End | Renderização segura, formulários, pesquisa, filtros e impressão |
| Rotas | Direcionamento de requisições aos controllers |
| Middlewares | Autenticação, autorização, limitação, cache e cabeçalhos |
| Form Requests | Validação, normalização e controle dos campos recebidos |
| Controllers | Coordenação das operações HTTP e respostas |
| Services | Regras de negócio, atomicidade, emissão de autenticação e auditoria |
| Models | Entidades, relacionamentos, casts e atribuição em massa |
| Resources | Controle explícito dos dados expostos, como o `UserResource` |
| Support e Logging | Componentes reutilizáveis e tratamento seguro de logs |

### Arquitetura de implantação

```mermaid
flowchart LR
    B[Navegador] -->|HTTPS| R[Render Web Service]
    subgraph D[Contêiner Docker]
        A[Apache]
        F[Interface estática]
        L[Laravel API]
        A --> F
        A --> L
    end
    R --> A
    L -->|Rede interna| P[(Render PostgreSQL 18)]
```

Na implantação, o Apache serve o Front-End e encaminha as rotas da API ao Laravel na mesma origem HTTPS. Em desenvolvimento local, a interface e a API são servidas em portas distintas.

## 📂 Estrutura do projeto

Estrutura resumida, incluindo os arquivos de implantação presentes na branch `deploy/render`:

```text
sistema-apr/
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Middleware/
│   │   │   ├── Requests/
│   │   │   ├── Resources/
│   │   │   └── Responses/
│   │   ├── Logging/
│   │   ├── Models/
│   │   ├── Providers/
│   │   ├── Services/
│   │   └── Support/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── public/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   │   ├── Feature/
│   │   └── Unit/
│   ├── .env.example
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── phpunit.xml
├── frontend/
│   ├── css/
│   │   ├── dashboard.css
│   │   └── imprimir.css
│   ├── img/
│   ├── js/
│   │   ├── api.js
│   │   ├── auth.js
│   │   ├── dashboard.js
│   │   └── imprimir.js
│   ├── index.html
│   ├── dashboard.html
│   ├── imprimir.html
│   └── style.css
├── deploy/
│   ├── apache.conf
│   └── start.sh
├── .dockerignore
├── Dockerfile
├── .gitignore
└── README.md
```

## 🗄️ Banco de dados

| Entidade | Responsabilidade |
|---|---|
| User | Usuário e perfil |
| Cliente | Dados do cliente e propriedade |
| Apr | Documento, proprietário, código público e versão |
| EtapaApr | Etapas relacionadas ao documento |
| ExecutanteApr | Executantes relacionados ao documento |
| CatalogoRisco | Modelos de referência e categorias |

```mermaid
erDiagram
    USER ||--o{ CLIENTE : possui
    USER ||--o{ APR : possui
    CLIENTE ||--o{ APR : vinculado
    APR ||--o{ ETAPA_APR : contem
    APR ||--o{ EXECUTANTE_APR : possui
```

O catálogo é consultado para auxiliar o preenchimento. As informações escolhidas são registradas nas etapas, sem criar uma associação obrigatória entre uma APR e um item do catálogo.

### Integridade e administração

- 23 migrations confirmadas no PostgreSQL local.
- Chaves primárias, estrangeiras, índices e restrições de unicidade.
- Proprietário obrigatório e compatibilidade entre usuário e cliente da APR.
- Restrição de e-mails normalizados, perfis e numeração das etapas.
- Código público obrigatório e único.
- Exclusão em cascata dos dependentes de uma APR e proteção de registros vinculados.
- Conta dedicada e princípio do menor privilégio no PostgreSQL local; intervenções administrativas separadas.
- Backups preventivos realizados antes de alterações estruturais locais, com verificação de leitura. A restauração integral ainda deve ser ensaiada.

Na demonstração hospedada, o banco é independente do banco local. O usuário de conexão utilizado pelo contêiner precisa executar as migrations no início do serviço; a separação definitiva entre credenciais de aplicação e de migração é uma melhoria de produção pendente.

---

## 🔌 API REST

A API recebe e retorna JSON. As rotas privadas exigem autenticação Sanctum. Operações sobre clientes e APRs verificam a propriedade dos recursos.

### Autenticação

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | `/sanctum/csrf-cookie` | Inicialização do CSRF para sessão |
| POST | `/api/register` | Cadastro de usuário |
| POST | `/api/login` | Autenticação |
| POST | `/api/logout` | Encerramento da autenticação |
| GET | `/api/user` | Perfil autenticado |

### APRs e clientes

| Método | Endpoint APR | Endpoint cliente |
|---|---|---|
| GET | `/api/aprs` | `/api/clientes` |
| POST | `/api/aprs` | `/api/clientes` |
| GET | `/api/aprs/{id}` | `/api/clientes/{id}` |
| PUT/PATCH | `/api/aprs/{id}` | `/api/clientes/{id}` |
| DELETE | `/api/aprs/{id}` | `/api/clientes/{id}` |

Atualizações de APR exigem a versão vigente (`versao`), além dos campos pertinentes à alteração. O servidor determina a próxima versão e o código público.

### Catálogo de riscos

| Método | Endpoint | Permissão |
|---|---|---|
| GET | `/api/catalogo-riscos` | Autenticado |
| GET | `/api/catalogo-riscos/{id}` | Autenticado |
| POST | `/api/catalogo-riscos` | Administrador |
| PUT/PATCH | `/api/catalogo-riscos/{id}` | Administrador |
| DELETE | `/api/catalogo-riscos/{id}` | Administrador |

### Respostas HTTP

| Código | Significado |
|---|---|
| 200 / 201 / 204 | Sucesso, criação ou resposta sem conteúdo |
| 401 / 403 | Não autenticado ou acesso proibido |
| 404 | Recurso não encontrado ou indisponível ao usuário |
| 409 | Conflito de versão ou integridade |
| 413 | Requisição acima do limite |
| 419 | Sessão ou token CSRF inválido |
| 422 | Erro de validação |
| 429 | Limite de requisições excedido |
| 500 / 503 | Erro interno ou serviço indisponível |

Consultar a relação de rotas no ambiente local:

```bash
php artisan route:list --path=api
```

## 🔐 Segurança

A segurança é tratada em múltiplas camadas. Os mecanismos abaixo reduzem riscos, mas não representam garantia de ausência de vulnerabilidades.

| Controle | Implementação |
|---|---|
| Autenticação | Sanctum com sessão e tokens Bearer |
| Autorização | Perfis, middleware e verificação de propriedade |
| Senhas | Bcrypt, política de comprimento, validação de limites e rehash automático |
| Concorrência no login | Revalidação do hash após bloqueio, evitando sobrescrita indevida |
| Diferenças de tempo no login | Verificação com hash fictício para contas inexistentes e respostas uniformes |
| Tokens | Armazenamento do hash, expiração individual, revogação e limpeza |
| Sessões | Banco de dados, criptografia, regeneração de identificador e invalidação no logout |
| Cookies | HttpOnly para sessão, SameSite=Lax e Secure em HTTPS |
| CSRF | Inicialização pelo Sanctum e validação de requisições com sessão |
| CORS | Origens explícitas, credenciais e métodos autorizados |
| SQL Injection | ORM e consultas com parâmetros vinculados |
| XSS | Uso de APIs DOM seguras, CSP restritiva e scripts externos |
| Mass Assignment | Campos permitidos explicitamente e proteção de atributos internos |
| Cache | Respostas privadas sem armazenamento em cache |
| Cabeçalhos HTTP | CSP, nosniff, proteção contra frames e política de referência |
| Tamanho de requisição | Limites na aplicação e no servidor |
| Exposição de dados | UserResource e tratamento seguro das exceções |
| Rastreabilidade | Identificador de requisição e auditoria de operações |
| Credenciais | Variáveis de ambiente, .gitignore e .dockerignore |

### Rate limiting e sessão

| Operação | Limite por minuto |
|---|---:|
| Login por IP | 30 |
| Login por e-mail e IP | 5 |
| Cadastro por IP | 5 |
| Consultas autenticadas por usuário | 120 |
| Gravações autenticadas por usuário | 30 |

Leituras e gravações possuem limites independentes. O logout permanece disponível fora desses dois limitadores. A configuração padrão de duração das sessões e expiração dos tokens é de 120 minutos. O limite de requisições de login e cadastro é de 16 KiB; o limite geral da API é de 8 MiB, sujeito também aos limites do PHP e do servidor HTTP.

### Controle de exposição e auditoria

O `UserResource` expõe os atributos autorizados do perfil: `id`, `name`, `email`, `role`, `email_verified_at`, `created_at` e `updated_at`. Senhas e hashes não são retornados nesse recurso.

O middleware `GerarRequestId` gera um identificador no servidor e o expõe em `X-Request-ID`. O `AuditoriaService` registra eventos selecionados de autenticação, APRs, clientes e catálogo, sem incluir deliberadamente senhas ou tokens. O tratamento de logs reduz a exposição de dados sensíveis em contextos estruturados e exceções; não garante a remoção de qualquer segredo inserido em texto livre.

A auditoria é de melhor esforço: não constitui trilha imutável nem transação atômica com todas as operações de negócio. No Render gratuito, a persistência dos logs em arquivo não é garantida. A integração com armazenamento externo e monitoramento permanece pendente.

### Segurança da hospedagem

- HTTPS terminado no proxy do Render; o Laravel reconhece o protocolo encaminhado no ambiente de implantação.
- A interface e a API usam a mesma origem; a CSP da imagem Docker permite conexão somente com essa origem.
- O Apache publica apenas o diretório `public` do Laravel; a listagem de diretórios é desabilitada.
- `APP_DEBUG=false`, cookies Secure e sessões criptografadas no contêiner.
- O script de inicialização verifica configurações essenciais antes de iniciar o serviço.

A configuração atual de proxy confia no cabeçalho de protocolo, não nos cabeçalhos encaminhados de IP, host ou porta. A identificação do IP real do visitante e o impacto nos limitadores por IP ainda precisam ser validados online. Não amplie a confiança em proxies ou desative CSRF/CSP para contornar problemas de autenticação.

## 🔄 Transações e concorrência

O `AprService` concentra operações de criação, atualização e exclusão em transações. As regras de propriedade permanecem aplicadas às consultas, e o cliente é revalidado dentro da transação para evitar inconsistências.

- **Atomicidade:** falhas na criação ou substituição de etapas e executantes provocam rollback das alterações relacionadas.
- **Bloqueio pessimista:** registros pertinentes são bloqueados durante operações concorrentes.
- **Controle otimista:** a versão enviada deve corresponder à versão persistida; conflitos retornam HTTP 409.
- **Código público:** colisões na criação são tratadas com novas tentativas e restrição de unicidade no banco.
- **Autenticação:** cadastro e emissão de token possuem tratamento transacional; rehash de senha preserva alterações concorrentes.

Os cenários automatizados são executados em SQLite, com testes específicos de compatibilidade. Isso não substitui testes reais de concorrência sob carga no PostgreSQL hospedado.

## ⏰ Automação e manutenção

O Laravel Scheduler possui uma rotina de limpeza de tokens expirados. Para consultar as tarefas e executar o scheduler localmente, dentro de `backend`:

```bash
php artisan schedule:list
php artisan schedule:work
```

O contêiner de demonstração inicia o Apache e executa as migrations e seeders, mas não inicia um processo separado do scheduler. A execução agendada e a retenção de auditoria devem ser configuradas para uma futura implantação institucional.

---

## 🧪 Testes e qualidade

<div align="center">

| Testes aprovados | Asserções | Falhas |
|:---:|:---:|:---:|
| **490** | **3.163** | **0** |

</div>

Última execução completa reportada em 01/12/2026, antes da ampliação complementar do catálogo, integração final dos seeders e preparação do deploy:

```text
Tests:    490 passed (3163 assertions)
Duration: 133.32s
```

| Verificação registrada | Resultado |
|---|---|
| DatabaseIntegrityTest | 18 testes e 50 asserções aprovadas |
| Laravel Pint | 124 arquivos aprovados no escopo verificado |
| JavaScript | 4 arquivos aprovados na verificação de sintaxe |
| Busca por métodos potencialmente inseguros do DOM | Nenhuma ocorrência na conferência realizada |
| PostgreSQL local | 23 migrations executadas |
| Seeders integrados | 60 modelos após reexecução |
| Primeiro deploy Docker | Bem-sucedido no Render |

O escopo da última execução geral do Pint incluiu `app`, `bootstrap`, `config`, `routes`, `database/factories`, `database/seeders` e `tests`, sem as migrations. Os resultados não são métricas de cobertura de linhas nem certificação de segurança. As mudanças posteriores exigem nova regressão completa e conferência online.

### Principais áreas testadas

| Área | Exemplos de classes |
|---|---|
| Autorização | `AprAuthorizationTest`, `ClienteAuthorizationTest`, `CatalogoRiscoAuthorizationTest` |
| Transações | `AprTransactionTest`, `AprDeletionTransactionTest`, `AprClientConsistencyTest` |
| Versionamento | `AprOptimisticLockingTest`, `AprVersionSecurityTest` |
| Integridade | `DatabaseIntegrityTest`, `DatabaseIsolationTest`, `PostgreSqlCompatibilityTest` |
| Autenticação | `AuthSecurityTest`, `AuthTimingSecurityTest`, `LoginConcurrencySecurityTest` |
| Senhas | `PasswordPolicyTest`, `PasswordRehashTest`, `PasswordRehashConcurrencyTest`, `PasswordWhitespaceSecurityTest` |
| Sessões e tokens | `SessionLifecycleSecurityTest`, `SessionEncryptionTest`, `TokenIssuanceSecurityTest`, `TokenPruningTest` |
| Segurança HTTP | `CorsSecurityTest`, `CsrfProtectionTest`, `SecurityHeadersTest`, `ApiCacheSecurityTest`, `ApiRequestSizeSecurityTest` |
| Rate limiting | `AuthRateLimitingTest`, `ApiRateLimitingTest` |
| Exposição e auditoria | `UserResourceSecurityTest`, `AprAuditSecurityTest`, `SanitizarExcecoesTest`, `RequestIdSecurityTest` |

### Executar localmente

A partir de `backend`, confirme primeiro o isolamento em SQLite em memória. Não execute testes com configuração apontada para o PostgreSQL real.

```bash
php artisan test --filter=DatabaseIsolationTest
php artisan test
```

```bash
php artisan test --filter=DatabaseIntegrityTest
php artisan test --filter=AprTransactionTest
php artisan test --filter=AprAuthorizationTest
```

Verificação de estilo e sintaxe (PowerShell, dentro de `backend`):

```powershell
.\vendor\bin\pint --test app bootstrap config routes database/factories database/seeders tests
Get-ChildItem ../frontend/js -Recurse -Filter *.js | ForEach-Object { node --check $_.FullName }
git -C .. diff --check
```

### Auditorias recomendadas

```bash
composer audit
composer check-platform-reqs
composer validate --strict
```

Na raiz do repositório, com Gitleaks instalado:

```bash
gitleaks git --redact=100 --no-banner --log-opts="--all" .
```

Auditorias anteriores foram registradas na evolução do projeto. Uma nova auditoria de dependências, credenciais e configuração da infraestrutura deve ser realizada antes de uso institucional.

---

## ⚙️ Instalação local

### Pré-requisitos

PHP compatível com as dependências bloqueadas no `composer.lock` (ambiente de referência: PHP 8.5), Composer, PostgreSQL 18, extensões PDO PostgreSQL e SQLite, Git, Python 3 para servir o Front-End e navegador atualizado. Node.js é opcional para a conferência de sintaxe JavaScript; não é necessário compilar o Front-End.

### 1. Clonar e instalar

```bash
git clone https://github.com/caiomarcellino11/sistema-apr.git
cd sistema-apr/backend
composer install
```

O acesso ao repositório depende das permissões concedidas no GitHub. Para trabalhar com os arquivos de implantação, consulte a branch `deploy/render`.

### 2. Configurar um ambiente novo

Windows (PowerShell):

```powershell
Copy-Item .env.example .env
```

Linux:

```bash
cp .env.example .env
```

Não sobrescreva um `.env` já configurado. Crie um banco PostgreSQL exclusivo para desenvolvimento e configure credenciais próprias. Exemplo sem credenciais reais:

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

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_DOMAIN=null
SESSION_PATH=/
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=false

SANCTUM_STATEFUL_DOMAINS=127.0.0.1:5500,127.0.0.1:8000
SANCTUM_EXPIRATION=120
CORS_ALLOWED_ORIGINS=http://127.0.0.1:5500
CACHE_STORE=database
QUEUE_CONNECTION=database
```

A configuração acima é para HTTP local. Não utilize cookies sem Secure em produção HTTPS. Nunca versione o `.env`.

### 3. Inicializar o banco e os catálogos

Somente para uma aplicação nova, com `.env` e banco devidamente configurados:

```bash
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan migrate:status
```

A conta utilizada para migrations deve possuir as permissões de alteração de esquema necessárias. Em ambiente permanente, separe essa responsabilidade da conta utilizada nas requisições normais. Não regenere a `APP_KEY` de uma instalação existente e não use `migrate:fresh` ou `migrate:reset` em bancos com dados importantes.

O Seeder principal inicializa os três catálogos. Em um banco novo sem dados adicionais, são esperados 60 modelos. Não cria uma conta de teste padrão; cadastre uma conta pela interface.

### 4. Iniciar o Back-End

Terminal 1, dentro de `backend`:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

### 5. Iniciar o Front-End

Terminal 2, também dentro de `backend`:

```bash
python -m http.server 5500 --bind 127.0.0.1 --directory ../frontend
```

No Linux, utilize `python3` se necessário.

| Serviço | Endereço local |
|---|---|
| Interface | http://127.0.0.1:5500/ |
| API | http://127.0.0.1:8000/api |

Use o mesmo hostname (`127.0.0.1`) nos dois serviços para manter os cookies e a configuração de autenticação consistentes. Evite o Live Server, que pode injetar scripts inline bloqueados pela CSP. Um retorno 401 na consulta inicial de `/api/user` antes do login é esperado; após autenticação bem-sucedida, confira se o perfil e o dashboard são carregados.

## 🚀 Implantação no Render

A implantação da demonstração utiliza a branch `deploy/render`. Os arquivos `Dockerfile`, `.dockerignore`, `deploy/apache.conf` e `deploy/start.sh` ficam na raiz do repositório, fora de `backend`.

### Configuração dos serviços

| Campo | Valor utilizado |
|---|---|
| Repositório | `caiomarcellino11/sistema-apr` |
| Branch | `deploy/render` |
| Runtime | Docker |
| Root Directory | Vazio (raiz do repositório) |
| Dockerfile Path | `./Dockerfile` |
| Região | Oregon |
| Web Service | `sistema-apr` |
| PostgreSQL | `sistema-apr-db`, versão 18 |
| Porta interna padrão | 10000 |
| Health check recomendado | `/up` |

Crie o PostgreSQL e o Web Service na mesma região. Utilize um banco exclusivo da demonstração e não copie os dados do ambiente local. Conceda ao Render acesso apenas ao repositório necessário.

### Variáveis de ambiente

| Variável | Configuração |
|---|---|
| `APP_KEY` | Chave exclusiva do ambiente hospedado, mantida entre deploys |
| `DB_URL` | Internal Database URL do banco hospedado |
| `APP_URL` | Preenchida pelo script a partir de `RENDER_EXTERNAL_URL` |
| `SANCTUM_STATEFUL_DOMAINS` | Preenchida a partir de `RENDER_EXTERNAL_HOSTNAME` |
| `CORS_ALLOWED_ORIGINS` | Origem HTTPS da aplicação, definida pelo script |
| `APP_ENV` | `production`, por padrão no Dockerfile |
| `APP_DEBUG` | `false` |
| `DB_CONNECTION` | `pgsql` |
| `SESSION_DRIVER` | `database` |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_HTTP_ONLY` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `warning` |

Para gerar uma nova chave de implantação sem substituir a chave local, execute no ambiente de desenvolvimento:

```bash
php artisan key:generate --show
```

Insira a chave e a URL de conexão diretamente no painel de variáveis do Render. Não publique nenhuma delas no repositório, README, logs ou capturas de tela. Não importe o `.env` local para o serviço.

### Fluxo de inicialização

1. O Render constrói a imagem PHP 8.5/Apache e instala as dependências bloqueadas do Composer.
2. O Front-End é copiado para o diretório público do Laravel.
3. A CSP da imagem é ajustada para comunicação somente com a origem hospedada.
4. O script valida a configuração, executa `package:discover`, `migrate --force` e `db:seed --force`.
5. O Apache inicia o atendimento HTTP na porta configurada, atrás do proxy HTTPS do Render.

O script não recria o banco nem gera uma nova chave em cada inicialização. Como migrations e seeders são executados em cada início do contêiner, devem permanecer compatíveis com a reexecução. Em uma futura produção, é recomendável separar a etapa administrativa de migração do processo web.

### Conferência após deploy

- [x] PostgreSQL online disponível.
- [x] Primeiro build e deploy Docker concluídos.
- [x] Endereço público informado.
- [ ] Registrar teste funcional online de cadastro, login e logout.
- [ ] Registrar teste online de catálogos, criação, pesquisa, reutilização e PDF.
- [ ] Confirmar isolamento de dados entre contas de teste e cookies de sessão HTTPS.
- [ ] Executar regressão final após as alterações de catálogo e implantação.

Documentação da plataforma: [Render](https://render.com/docs) · [Primeiro deploy](https://render.com/docs/your-first-deploy) · [Limitações do plano gratuito](https://render.com/docs/free).

---

## 📈 Roadmap e limitações

| Etapa | Estado |
|---|---|
| Estrutura inicial, CRUDs e emissão da APR | Implementada |
| Revisão de autenticação, autorização, validação e integridade | Implementada e testada nos cenários registrados |
| Transações, concorrência, auditoria e organização em Services | Implementada |
| Catálogo pesquisável de 58 ambientes | Implementado |
| Catálogo de 60 modelos em 19 categorias | Implementado e inicialização local validada |
| Código público exclusivo e pesquisa | Implementado |
| Modernização visual e navegação | Implementada |
| Sugestões contextuais por ambiente | Implementadas; associações técnicas a validar |
| Implantação Docker no Render | Primeiro deploy concluído |
| Documentação técnica | Atualizada em 01/12/2026 |
| Validação funcional completa da demonstração online | Pendente de registro |

### Próximas evoluções

- Validar o conteúdo dos catálogos e as associações das salas com os instrutores responsáveis.
- Avaliar cadastro relacional de ambientes e turmas, sem presumir a função das salas numeradas.
- Evoluir a edição de APRs na interface e as funcionalidades administrativas.
- Ampliar testes de acessibilidade, navegador, concorrência e carga em PostgreSQL.
- Executar auditoria final de dependências e infraestrutura.
- Separar credenciais de migrations e aplicação na hospedagem permanente.
- Configurar scheduler, monitoramento e armazenamento durável de auditoria.
- Definir estratégia de backup e testar restauração integral.
- Revisar privacidade, retenção de dados, HTTPS e disponibilidade antes de uso real.

### Marcos de versionamento

| Commit | Implementação |
|---|---|
| `632cedf` | Padronização e revisão de segurança |
| `1eb8b72` | Catálogo pesquisável de salas |
| `5077d00` | Ampliação inicial dos riscos e pesquisa |
| `767f598` | Identificação pública exclusiva das APRs |
| `d900b13` | Modernização visual e navegação |
| `fb30045` | Catálogo complementar e sugestões por ambiente |
| `0fb7754` | Preparação do deploy no Render |

### Boas práticas

Nunca compartilhe segredos, utilize bancos separados por ambiente, faça backups antes de operações administrativas e mantenha os controles de autorização mesmo quando houver códigos públicos. Não utilize a demonstração como sistema de segurança do trabalho em produção. Submeta todo conteúdo técnico das APRs à revisão de profissionais qualificados.

---

## 👥 Autores do projeto

Projeto desenvolvido em equipe no curso técnico de Desenvolvimento de Sistemas do SENAI Americana.

| Autor | GitHub |
| --- | --- |
| Caio Martins Marcellino | [![GitHub](https://img.shields.io/badge/GitHub-caiomarcellino11-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/caiomarcellino11) |
| Felipe Rua | A adicionar <!-- GitHub de Felipe Rua --> |
| Caio Araujo | A adicionar <!-- GitHub de Caio Araujo --> |
| Gabriel da Costa | A adicionar <!-- GitHub de Gabriel da Costa --> |
| Davi | A adicionar <!-- GitHub de Davi --> |

### Conhecimentos aplicados

Programação orientada a objetos, desenvolvimento de APIs REST, Laravel, modelagem relacional, PostgreSQL, autenticação, autorização, criptografia, transações, concorrência, testes automatizados, controle de versão, arquitetura de software, Docker e implantação em nuvem.

---

<div align="center">

**Sistema APR — SENAI Americana**

Projeto educacional desenvolvido com foco em organização, segurança, qualidade de software e evolução contínua.

[Acessar demonstração](https://sistema-apr.onrender.com/)

</div>