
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
![Ambientes](https://img.shields.io/badge/Ambientes-58-blue?style=flat-square)
![Catalogo](https://img.shields.io/badge/Modelos%20de%20Riscos-60-red?style=flat-square)

**Última atualização: 01/12/2026**

</div>

---

## 📖 Sobre o projeto

O **Sistema APR** é uma aplicação web desenvolvida no contexto do curso técnico de Desenvolvimento de Sistemas do SENAI Americana.

O projeto tem como finalidade digitalizar, organizar e facilitar a elaboração de Análises Preliminares de Risco (APR), reduzindo o preenchimento repetitivo de documentos e oferecendo recursos para consulta, reutilização e emissão de fichas.

A aplicação permite que usuários autenticados cadastrem clientes, selecionem ambientes do SENAI, consultem modelos de riscos, registrem etapas e executantes de uma atividade e emitam a ficha no formato original para impressão ou exportação em PDF pelo navegador.

Cada APR possui um código público aleatório, exclusivo e independente do identificador numérico interno utilizado pelo banco de dados.

O desenvolvimento combina:

- API REST em Laravel.
- Persistência relacional em PostgreSQL.
- Interface em HTML, CSS e JavaScript.
- Autenticação por sessão e Laravel Sanctum.
- Arquitetura organizada em camadas.
- Testes automatizados isolados em SQLite.
- Mecanismos de segurança em múltiplas camadas.
- Implantação em nuvem utilizando Docker e Render.

A aplicação de demonstração está hospedada na infraestrutura do Render, não dependendo de um computador local ligado para permanecer acessível.

> **Finalidade educacional:** os modelos do catálogo são referências de perigos potenciais e não constituem avaliações técnicas definitivas. O sistema não autoriza a execução de atividades nem substitui a avaliação do ambiente real, a orientação de instrutores ou a atuação de profissionais qualificados. Utilize somente dados fictícios na demonstração pública.

---

## 📑 Sumário

- [Demonstração online](#-demonstração-online)
- [Indicadores do projeto](#-indicadores-do-projeto)
- [Objetivos](#-objetivos)
- [Funcionalidades](#-funcionalidades)
- [Identidade visual](#-identidade-visual)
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
- [Estratégia de versionamento](#-estratégia-de-versionamento)
- [Roadmap e limitações](#-roadmap-e-limitações)
- [Autores do projeto](#-autores-do-projeto)

---

## 🌐 Demonstração online

<div align="center">

### Acesse o Sistema APR

[![Sistema APR](https://img.shields.io/badge/Acessar%20aplicação-sistema--apr.onrender.com-E30613?style=for-the-badge&logo=render&logoColor=white)](https://sistema-apr.onrender.com/)

</div>

**Endereço da aplicação:**

https://sistema-apr.onrender.com/

### Infraestrutura

| Indicador | Situação registrada |
|---|---|
| Plataforma | Render |
| Ambiente | Demonstração educacional |
| Web Service | Docker / Apache / PHP 8.5 |
| Banco de dados | Render PostgreSQL 18 |
| Região | Oregon — US West |
| Branch de implantação | `deploy/render` |
| Primeiro deploy | `0fb7754` |
| Data do primeiro deploy | 01/12/2026 |
| Resultado do primeiro deploy | Deploy succeeded / Live |
| Duração do primeiro deploy | 1 min 56 s |
| Planos selecionados | Free |
| Comunicação pública | HTTPS |

O primeiro deploy foi confirmado com sucesso no painel do Render.

A interface institucional também foi publicada posteriormente, com confirmação visual pelo desenvolvedor. A revisão completa das funcionalidades online permanece como uma etapa de validação.

A disponibilidade do endereço público não representa garantia de funcionamento contínuo ou certificação de segurança.

### Como experimentar

1. Acesse o endereço da demonstração.
2. Cadastre uma conta fictícia com senha exclusiva.
3. Realize o login.
4. Consulte os catálogos de ambientes e riscos.
5. Crie uma APR com informações fictícias.
6. Confira a listagem e os filtros disponíveis.
7. Visualize a ficha para impressão.
8. Encerre a sessão ao terminar.

Não utilize credenciais reaproveitadas de outras contas, informações pessoais de alunos ou dados de atividades reais na demonstração.

### Limitações da hospedagem gratuita

- O Web Service pode entrar em repouso após 15 minutos sem tráfego.
- A reativação após um período de inatividade pode levar aproximadamente um minuto.
- O PostgreSQL gratuito possui limite de armazenamento de 1 GB e expiração após 30 dias.
- O armazenamento local do contêiner é efêmero.
- Arquivos de auditoria locais podem ser perdidos durante reinicializações ou novos deploys.
- Existem limites de horas de instância, tráfego e minutos de build.

A hospedagem gratuita destina-se à demonstração acadêmica, não à operação institucional permanente.

Consulte as condições vigentes da plataforma:

[Render — Deploy for Free](https://render.com/docs/free)

---

## 📊 Indicadores do projeto

<div align="center">

| Indicador | Resultado registrado |
|:---|---:|
| Testes automatizados aprovados | **490** |
| Asserções | **3.163** |
| Falhas na última suíte | **0** |
| Tempo da última execução | **23,81 segundos** |
| Migrations confirmadas no banco local | **23** |
| Ambientes pesquisáveis | **58** |
| Modelos de riscos | **60** |
| Categorias de riscos | **19** |
| Arquivos JavaScript verificados | **4** |
| Integrantes da equipe | **5** |

</div>

Os indicadores correspondem aos resultados registrados durante o desenvolvimento e não representam métricas de cobertura integral ou certificação de segurança.

---

## 🎯 Objetivos

### Objetivo geral

Desenvolver uma aplicação web capaz de auxiliar na digitalização, organização e emissão de Análises Preliminares de Risco no contexto educacional do SENAI Americana.

### Objetivos específicos

- Centralizar o cadastro e a consulta de APRs.
- Reduzir tarefas repetitivas de preenchimento.
- Disponibilizar catálogos pesquisáveis.
- Facilitar a reutilização de documentos anteriores.
- Proteger o acesso aos registros de cada usuário.
- Preservar a integridade referencial dos dados.
- Aplicar conceitos de desenvolvimento Back-End.
- Implementar uma arquitetura organizada e reutilizável.
- Desenvolver mecanismos de segurança.
- Utilizar testes automatizados para detectar regressões.
- Disponibilizar uma demonstração pela internet.
- Preservar o modelo original da ficha APR.

---

## 🚀 Funcionalidades

| Módulo | Funcionalidades implementadas |
|---|---|
| Autenticação | Cadastro, login, logout, sessão via Sanctum e autenticação Bearer pela API |
| Usuários | Perfis aluno e administrador, proteção de rotas e isolamento de registros |
| Clientes | Cadastro, consulta, atualização e exclusão pela API |
| Cadastro de clientes | Cadastro e seleção diretamente pela interface |
| APRs | CRUD completo pela API e pela interface, incluindo criação, consulta, edição, reutilização e exclusão |
| Etapas | Campos dinâmicos e numeração das etapas |
| Executantes | Cadastro de participantes, funções e matrículas |
| Identificação | Código público exclusivo e permanente |
| Histórico | Consulta e reutilização de APRs anteriores |
| Pesquisa | Busca por código, cliente, atividade ou local |
| Filtros | Filtragem de APRs por local |
| Ambientes | 58 salas e espaços pesquisáveis |
| Riscos | 60 modelos distribuídos em 19 categorias |
| Sugestões | Priorização de modelos conforme ambientes associados |
| Emissão | Impressão e exportação em PDF pelo navegador |
| Interface | Identidade institucional e layout responsivo |
| Administração | Gerenciamento do catálogo restrito ao administrador na API |

A API oferece atualização de APRs com controle de versão.

O dashboard permite editar uma APR existente reutilizando o formulário completo de criação.

### Edição de APRs

A edição permite alterar:

- Cliente associado.
- Local do serviço.
- Ambiente selecionado.
- Atividade.
- Responsável técnico.
- Registro CREA/CFT.
- Data de emissão.
- Etapas da atividade.
- Riscos envolvidos.
- Medidas de controle.
- Executantes, funções e matrículas.

O formulário opera em dois modos:

| Modo | Método HTTP | Endpoint |
|---|---|---|
| Criação | POST | `/api/aprs` |
| Edição | PATCH | `/api/aprs/{id}` |

Durante a edição, o Front-End consulta a versão atual da APR e envia somente os campos modificados, acompanhados do controle de versão obrigatório.

O código público, o identificador interno e o proprietário permanecem protegidos.

Conflitos de atualização retornam HTTP 409, impedindo a sobrescrita de alterações mais recentes.

O preenchimento por reutilização de documentos permanece separado do modo de edição.

As etapas e os executantes são substituídos transacionalmente somente quando suas respectivas listas são modificadas.

A implementação preserva os mecanismos existentes de autenticação, autorização, CSRF, CSP e validação de dados.

O código público é exibido no sistema e não modifica o modelo original da ficha impressa.

---

## 🎨 Identidade visual

A interface foi reformulada com o objetivo de adotar uma aparência institucional, inspirada na identidade visual do SENAI-SP.

O projeto prioriza uma interface simples, organizada e funcional, evitando elementos decorativos desnecessários.

### Paleta de cores

| Cor | Código hexadecimal | Aplicação |
|---|---|---|
| Vermelho | `#E30613` | Identidade principal e botões |
| Vermelho escuro | `#B9000D` | Estados ativos e interações |
| Branco | `#FFFFFF` | Cabeçalhos e formulários |
| Cinza claro | `#E6E6E6` | Fundo da aplicação |
| Grafite | `#252525` | Textos principais |
| Cinza secundário | `#555555` | Informações complementares |

### Tela de acesso

- Cabeçalho institucional.
- Logotipo centralizado.
- Formulário de login independente.
- Formulário de cadastro independente.
- Alternância entre as abas de autenticação.
- Campos e botões padronizados.
- Mensagens de erro organizadas.
- Rodapé com identificação acadêmica.
- Layout adaptável a diferentes tamanhos de tela.

### Dashboard

- Cabeçalho padronizado.
- Identificação do usuário autenticado.
- Botão de encerramento da sessão.
- Histórico de APRs.
- Tabelas com organização visual.
- Campos de pesquisa e filtros.
- Formulários de cadastro.
- Catálogos integrados.
- Etapas e executantes dinâmicos.

### Diretrizes de estilização

- Redução de sombras e gradientes.
- Bordas retas ou discretas.
- Cores sólidas.
- Tipografia legível.
- Hierarquia visual consistente.
- Preservação das funcionalidades.
- Estilos armazenados em arquivos CSS externos.
- Ausência de CSS inline nas páginas verificadas.
- Manutenção da política CSP.

### Versionamento dos arquivos CSS e JavaScript

Para reduzir problemas causados pela reutilização de estilos desatualizados no cache do navegador, os arquivos CSS e o JavaScript do dashboard utilizam parâmetros de versionamento.

```html
<link rel="stylesheet" href="style.css?v=17.2">
```

No dashboard:

```html
<link rel="stylesheet" href="style.css?v=17.2">
<link rel="stylesheet" href="css/dashboard.css?v=25.2">
<script src="js/dashboard.js?v=25.2"></script>
```

Quando houver novas alterações nesses arquivos, o identificador da versão deverá ser atualizado.

Essa estratégia não desabilita a política CSP, não adiciona recursos externos e não altera os mecanismos de autenticação.

A reformulação visual preservou o modelo original de impressão da APR.

---

## 🗂️ Catálogos e sugestões por ambiente

### Indicadores

| Recurso | Quantidade |
|---|---:|
| Salas e espaços disponíveis | 58 |
| Modelos iniciais de riscos | 6 |
| Modelos adicionais de ambientes | 9 |
| Modelos complementares | 45 |
| Total de modelos | **60** |
| Categorias | **19** |

Os espaços podem ser pesquisados e selecionados diretamente no formulário da APR.

A seleção de um ambiente preenche automaticamente o campo de local do serviço, sem impedir que o usuário informe outro local manualmente.

O catálogo de ambientes permanece armazenado na interface. Atualmente, não existe um relacionamento relacional obrigatório entre salas, turmas e modelos de riscos.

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
| Têxtil, Costura_1 e Costura_2 | Têxtil e Costura |
| CNC | Máquinas e Equipamentos |
| Biblioteca e Auditório | Ambientes de Estudo |
| Salas sem associação confirmada | Catálogo completo |

O sistema reorganiza as opções disponíveis conforme as associações conhecidas, sem impedir a pesquisa nas demais categorias.

Nenhum modelo é aplicado automaticamente apenas pela seleção de uma sala.

Os modelos são referências educacionais e precisam ser avaliados pelo responsável técnico antes de qualquer utilização real.

### Inicialização dos catálogos

O `DatabaseSeeder` chama três seeders em sequência:

```text
CatalogoRiscoSeeder
CatalogoRiscoAmbientesSenaiSeeder
CatalogoRiscoComplementarSenaiSeeder
```

A execução integrada foi confirmada no PostgreSQL local.

Os seeders foram organizados para permitir novas execuções sem duplicar os registros catalogados nos cenários verificados.

A criação automática do usuário fictício padrão do Laravel foi removida do Seeder principal.

Contas existentes não são excluídas durante a inicialização dos catálogos.

---

## 🆔 Identificação das APRs

Cada APR possui uma identificação pública exclusiva.

Exemplo ilustrativo:

```text
APR-K8M4-X2P7
```

### Identificadores

| Identificador | Responsabilidade |
|---|---|
| `id` | Chave primária interna |
| `codigo_publico` | Identificação visível e pesquisável |
| `versao` | Controle de concorrência nas atualizações |

O código público é gerado pelo Back-End utilizando `random_int()`.

A geração utiliza oito caracteres de um alfabeto de 32 símbolos, evitando caracteres visualmente ambíguos.

O banco de dados aplica restrições de unicidade e obrigatoriedade.

O serviço prevê novas tentativas de geração caso ocorra conflito de código durante a criação.

### Características

- Geração realizada pelo servidor.
- Código exclusivo.
- Identificação permanente.
- Pesquisa pelo código público.
- Proteção por restrições no banco.
- Independência do ID numérico interno.
- Novo código ao criar uma APR a partir de outra existente.

A identificação pública não substitui a autenticação, a autorização ou a verificação de propriedade dos registros.

As rotas internas continuam utilizando identificadores numéricos quando necessário.

O código público não é inserido no modelo original da ficha impressa.

---

## 💻 Tecnologias

<div align="center">

<img src="https://skillicons.dev/icons?i=php,laravel,postgres,sqlite,html,css,js,docker,git,github" alt="Tecnologias utilizadas">

</div>

| Tecnologia | Responsabilidade |
|---|---|
| PHP 8.5 | Linguagem principal do Back-End |
| Laravel 13 | Framework de desenvolvimento |
| Laravel Sanctum | Autenticação |
| Eloquent ORM | Manipulação e persistência dos dados |
| PDO | Comunicação com bancos relacionais |
| PostgreSQL 18 | Banco de dados principal |
| SQLite | Banco isolado para testes |
| Composer | Gerenciamento de dependências |
| Artisan | Interface de comandos do Laravel |
| PHPUnit | Testes automatizados |
| Laravel Pint | Padronização de código PHP |
| HTML5 | Estrutura da interface |
| CSS3 | Estilização e responsividade |
| JavaScript ES6 | Interatividade e comunicação |
| Fetch API | Requisições HTTP |
| JSON | Formato de comunicação da API |
| Docker | Empacotamento da aplicação |
| Apache | Servidor HTTP |
| Render | Hospedagem em nuvem |
| Git | Controle de versão |
| GitHub | Armazenamento e colaboração |

O Front-End foi desenvolvido sem dependência de frameworks JavaScript ou etapas obrigatórias de compilação.

---

## 🏗️ Arquitetura

O sistema utiliza uma arquitetura organizada em camadas, separando responsabilidades de interface, comunicação HTTP, validação, regras de negócio e persistência.

### Visão geral

```mermaid
flowchart TD
    U[Usuário] --> F[Front-End HTML CSS JavaScript]
    F -->|HTTPS / JSON| R[Rotas da API REST]
    R --> M[Middlewares]
    M --> C[Controllers]
    C --> V[Form Requests]
    V --> S[Services]
    S --> E[Models e Eloquent ORM]
    E --> P[(PostgreSQL)]
    C --> J[Resources e respostas JSON]
    J --> F
    S --> A[Auditoria operacional]
```

O diagrama representa uma visão conceitual das responsabilidades. No Laravel, a validação dos Form Requests ocorre antes da execução do método correspondente do controller.

### Responsabilidades

| Camada | Responsabilidade |
|---|---|
| Front-End | Renderização, formulários, pesquisa e impressão |
| Rotas | Direcionamento das requisições |
| Middlewares | Autenticação, autorização e controles HTTP |
| Form Requests | Validação e normalização dos dados |
| Controllers | Coordenação das operações HTTP |
| Services | Regras de negócio e operações transacionais |
| Models | Entidades e relacionamentos |
| Resources | Controle dos dados retornados |
| Support | Componentes reutilizáveis |
| Logging | Tratamento e sanitização de registros |
| Banco de dados | Persistência e integridade |
| Tests | Validação automatizada de comportamentos |

### Arquitetura de implantação

```mermaid
flowchart LR
    B[Navegador] -->|HTTPS| R[Render Web Service]

    subgraph D[Contêiner Docker]
        A[Apache]
        F[Front-End estático]
        L[Laravel API]

        A --> F
        A --> L
    end

    R --> A
    L -->|Rede interna| P[(Render PostgreSQL 18)]
```

Na implantação hospedada, o Apache disponibiliza os arquivos estáticos do Front-End e encaminha as rotas da API ao Laravel.

A interface e a API utilizam a mesma origem HTTPS.

Em desenvolvimento local, os serviços são disponibilizados em portas diferentes, utilizando configuração explícita de CORS e Sanctum.

---

## 📂 Estrutura do projeto

Estrutura resumida do repositório, incluindo os arquivos de implantação presentes nas branches `main` e `deploy/render`:

```text
sistema-apr/
│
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
│   │
│   ├── bootstrap/
│   ├── config/
│   │
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   │
│   ├── public/
│   ├── routes/
│   ├── storage/
│   │
│   ├── tests/
│   │   ├── Feature/
│   │   └── Unit/
│   │
│   ├── .env.example
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── phpunit.xml
│
├── frontend/
│   ├── css/
│   │   ├── dashboard.css
│   │   └── imprimir.css
│   │
│   ├── img/
│   │
│   ├── js/
│   │   ├── api.js
│   │   ├── auth.js
│   │   ├── dashboard.js
│   │   └── imprimir.js
│   │
│   ├── index.html
│   ├── dashboard.html
│   ├── imprimir.html
│   └── style.css
│
├── deploy/
│   ├── apache.conf
│   └── start.sh
│
├── .dockerignore
├── .gitignore
├── Dockerfile
└── README.md
```

### Front-End

| Arquivo | Responsabilidade |
|---|---|
| `index.html` | Login e cadastro |
| `dashboard.html` | Área autenticada e gerenciamento das APRs |
| `imprimir.html` | Visualização da ficha original |
| `style.css` | Estilos compartilhados e página de acesso |
| `dashboard.css` | Estilização da área autenticada |
| `imprimir.css` | Estilização da ficha para impressão |
| `api.js` | Comunicação centralizada com a API |
| `auth.js` | Gerenciamento da autenticação |
| `dashboard.js` | Funcionalidades da área autenticada |
| `imprimir.js` | Renderização da ficha APR |

### Implantação

| Arquivo | Responsabilidade |
|---|---|
| `Dockerfile` | Construção da imagem da aplicação |
| `.dockerignore` | Exclusão de arquivos desnecessários ou sensíveis |
| `deploy/apache.conf` | Configuração do servidor Apache |
| `deploy/start.sh` | Validação da configuração e inicialização |

---

## 🗄️ Banco de dados

O sistema utiliza PostgreSQL como banco de dados principal.

Os testes automatizados utilizam SQLite em memória, mantendo isolamento em relação aos dados reais do ambiente de desenvolvimento.

### Entidades principais

| Entidade | Responsabilidade |
|---|---|
| User | Usuários e perfis |
| Cliente | Informações de clientes e propriedade |
| Apr | Documento, proprietário, código público e versão |
| EtapaApr | Etapas relacionadas à APR |
| ExecutanteApr | Participantes relacionados à APR |
| CatalogoRisco | Modelos de referência e categorias |

### Relacionamentos

```mermaid
erDiagram
    USER ||--o{ CLIENTE : possui
    USER ||--o{ APR : possui
    CLIENTE ||--o{ APR : vinculado
    APR ||--o{ ETAPA_APR : contem
    APR ||--o{ EXECUTANTE_APR : possui
```

O catálogo é utilizado como referência durante o preenchimento.

Os dados selecionados são registrados nas etapas da APR, sem criar uma associação obrigatória entre o documento e um registro do catálogo.

### Integridade referencial

- Chaves primárias.
- Chaves estrangeiras.
- Índices.
- Restrições de unicidade.
- Proprietário obrigatório.
- Compatibilidade entre usuário e cliente.
- Código público obrigatório.
- Controle de versão.
- Restrições de perfis.
- Normalização de e-mails.
- Numeração das etapas.
- Exclusão em cascata de dependentes.
- Proteção de registros vinculados.

Foram confirmadas 23 migrations executadas no PostgreSQL local.

### Separação dos ambientes

```mermaid
flowchart TD
    A[Sistema APR]

    A --> D[Desenvolvimento]
    A --> T[Testes automatizados]
    A --> R[Demonstração Render]

    D --> P1[(PostgreSQL local)]
    T --> S[(SQLite em memória)]
    R --> P2[(PostgreSQL hospedado)]
```

O banco hospedado é independente do banco local.

Credenciais e dados não devem ser compartilhados entre os ambientes.

### Administração

O ambiente local utiliza conta dedicada e princípios de menor privilégio, com intervenções administrativas realizadas separadamente quando necessário.

Backups preventivos foram realizados antes de alterações estruturais locais, incluindo verificação de leitura.

A restauração integral ainda deve ser ensaiada.

Na demonstração hospedada, o usuário de conexão precisa possuir as permissões necessárias para as migrations executadas durante a inicialização.

A separação definitiva entre credenciais administrativas e credenciais de execução permanece como melhoria futura.

---

## 🔌 API REST

A API utiliza JSON para comunicação e Laravel Sanctum para autenticação.

As operações privadas verificam a identidade do usuário e a autorização sobre os recursos.

### Autenticação

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | `/sanctum/csrf-cookie` | Inicialização do CSRF |
| POST | `/api/register` | Cadastro |
| POST | `/api/login` | Autenticação |
| POST | `/api/logout` | Encerramento da autenticação |
| GET | `/api/user` | Perfil autenticado |

### APRs

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | `/api/aprs` | Listar APRs do usuário |
| POST | `/api/aprs` | Criar APR |
| GET | `/api/aprs/{id}` | Consultar APR |
| PUT/PATCH | `/api/aprs/{id}` | Atualizar APR |
| DELETE | `/api/aprs/{id}` | Excluir APR |

As atualizações exigem a versão vigente do documento.

O servidor determina a próxima versão e controla os atributos internos.

### Clientes

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | `/api/clientes` | Listar clientes |
| POST | `/api/clientes` | Cadastrar cliente |
| GET | `/api/clientes/{id}` | Consultar cliente |
| PUT/PATCH | `/api/clientes/{id}` | Atualizar cliente |
| DELETE | `/api/clientes/{id}` | Excluir cliente |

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
| 200 | Operação bem-sucedida |
| 201 | Recurso criado |
| 204 | Operação sem conteúdo de resposta |
| 401 | Não autenticado |
| 403 | Acesso proibido |
| 404 | Recurso não encontrado ou indisponível |
| 409 | Conflito de versão ou integridade |
| 413 | Requisição acima do limite |
| 419 | Sessão ou CSRF inválido |
| 422 | Erro de validação |
| 429 | Limite de requisições excedido |
| 500 | Erro interno |
| 503 | Serviço indisponível |

### Consultar rotas

Dentro do diretório `backend`:

```bash
php artisan route:list --path=api
```

---

## 🔐 Segurança

A segurança foi tratada como uma prioridade durante o desenvolvimento.

Foram implementados controles em diferentes camadas, incluindo autenticação, autorização, validação, persistência, comunicação HTTP e renderização do Front-End.

Esses mecanismos reduzem riscos, mas não garantem ausência absoluta de vulnerabilidades.

### Controles implementados

| Controle | Implementação |
|---|---|
| Autenticação | Laravel Sanctum |
| Autorização | Perfis, middlewares e propriedade |
| Senhas | Hash bcrypt e política de comprimento |
| Rehash | Atualização automática de hashes |
| Concorrência de autenticação | Revalidação do hash dentro da operação protegida |
| Diferenças de tempo no login | Hash fictício e respostas uniformes |
| Tokens | Hash, expiração individual e revogação |
| Sessões | Persistência em banco e criptografia |
| Session Fixation | Regeneração do identificador |
| Cookies | HttpOnly, SameSite e Secure em HTTPS |
| CSRF | Proteção integrada ao Sanctum |
| CORS | Configuração explícita de origens |
| SQL Injection | ORM e consultas parametrizadas |
| XSS | APIs DOM seguras e CSP restritiva |
| IDOR | Verificação de propriedade |
| Mass Assignment | Controle de atributos permitidos |
| Rate Limiting | Limites por operação |
| Cache | Respostas privadas sem armazenamento |
| Cabeçalhos HTTP | CSP, nosniff e proteção contra frames |
| Tamanho das requisições | Limites na aplicação e servidor |
| Exposição de dados | Resources e tratamento de exceções |
| Auditoria | Registro de operações selecionadas |
| Rastreabilidade | Identificador de requisição |
| Credenciais | Variáveis de ambiente |
| Controle de arquivos | `.gitignore` e `.dockerignore` |

---

### Proteção contra XSS

A interface utiliza APIs do DOM que permitem inserir dados sem interpretá-los como HTML.

Entre os mecanismos utilizados estão:

- `textContent`.
- `createElement()`.
- `addEventListener()`.
- Templates HTML estáticos.
- Scripts externos armazenados localmente.
- Estilos externos armazenados localmente.
- Validação de caminhos de requisições.
- Política de segurança de conteúdo.

Nas verificações realizadas, não foram encontradas ocorrências dos seguintes padrões pesquisados:

```text
innerHTML
outerHTML
insertAdjacentHTML
document.write
eval(
new Function
```

Também não foram encontradas ocorrências de eventos JavaScript inline, estilos CSS inline ou das permissões CSP inseguras pesquisadas.

A reformulação visual preservou essas diretrizes.

As buscas estáticas não substituem testes específicos de segurança no navegador e revisão dos fluxos de dados.

---

### Content Security Policy

As páginas HTML possuem uma política CSP restritiva.

Configuração utilizada no ambiente local:

```text
default-src 'none';
script-src 'self';
style-src 'self';
img-src 'self';
font-src 'self';
connect-src 'self' http://127.0.0.1:8000;
object-src 'none';
base-uri 'none';
form-action 'none';
frame-src 'none';
```

Durante a construção da imagem Docker, a permissão de conexão com o servidor local é removida.

Na hospedagem, o Front-End comunica-se com a API utilizando a mesma origem HTTPS.

Não são utilizadas permissões `unsafe-inline` ou `unsafe-eval` nas políticas verificadas.

---

### Proteção contra CSRF

A autenticação por sessão utiliza os mecanismos de proteção CSRF disponibilizados pelo Laravel Sanctum.

A inicialização utiliza a rota:

```text
/sanctum/csrf-cookie
```

As requisições protegidas utilizam o token correspondente, de acordo com a configuração da sessão.

As verificações incluem:

- Inicialização do cookie CSRF.
- Validação do token.
- Rejeição de requisições inválidas.
- Regeneração de sessão.
- Invalidação após logout.

---

### Autorização e isolamento de dados

Os usuários possuem acesso aos recursos permitidos de acordo com o perfil e a propriedade dos registros.

A aplicação verifica a autorização nas operações de consulta, criação, atualização e exclusão.

O código público da APR não concede acesso ao documento.

As operações administrativas do catálogo são restritas aos usuários autorizados.

A autenticação não substitui a autorização individual de cada recurso.

---

### Política de senhas

- Hash bcrypt.
- Comprimento mínimo de 15 caracteres no cadastro.
- Comprimento máximo de 64 caracteres no cadastro.
- Validação de compatibilidade com os limites do algoritmo.
- Rejeição de caracteres nulos.
- Preservação dos espaços significativos.
- Rehash automático quando necessário.
- Proteção contra sobrescrita concorrente de hashes.

Senhas não são retornadas nos Resources da aplicação.

---

### Rate limiting

| Operação | Limite por minuto |
|---|---:|
| Login por IP | 30 |
| Login por e-mail e IP | 5 |
| Cadastro por IP | 5 |
| Consultas autenticadas por usuário | 120 |
| Gravações autenticadas por usuário | 30 |

Os limites de leitura e gravação são independentes.

O logout permanece disponível fora desses dois limitadores.

A identificação do IP real do visitante atrás do proxy do Render ainda deve ser validada, pois pode afetar os limites associados ao IP.

---

### Sessões e tokens

| Configuração | Valor padrão |
|---|---|
| Driver da sessão | Database |
| Criptografia da sessão | Habilitada |
| Duração configurada | 120 minutos |
| Expiração padrão dos tokens | 120 minutos |
| Cookie HttpOnly | Habilitado para sessão |
| SameSite | Lax |
| Secure em produção | Habilitado |

O Front-End utiliza autenticação por sessão e não depende do armazenamento de tokens Bearer no `localStorage`.

Os tokens da API possuem expiração individual e podem ser revogados.

O logout invalida a autenticação correspondente.

---

### Limites de requisições

| Operação | Limite |
|---|---|
| Login e cadastro | 16 KiB |
| API em geral | 8 MiB |

As requisições também estão sujeitas aos limites configurados no PHP e no servidor HTTP.

---

### Controle de exposição de dados

O `UserResource` limita os campos retornados aos atributos autorizados:

```text
id
name
email
role
email_verified_at
created_at
updated_at
```

Senhas e hashes não são retornados nesse recurso.

O tratamento de exceções busca impedir a exposição desnecessária de informações internas.

---

### Auditoria e rastreabilidade

O middleware `GerarRequestId` gera um identificador de requisição no servidor.

O identificador é disponibilizado pelo cabeçalho:

```text
X-Request-ID
```

O `AuditoriaService` registra eventos selecionados relacionados a:

- Cadastro.
- Login.
- Tentativas inválidas de autenticação.
- Logout.
- Criação de APRs.
- Atualização de APRs.
- Exclusão de APRs.
- Operações sobre clientes.
- Operações sobre o catálogo.

A auditoria não inclui deliberadamente senhas ou tokens.

A sanitização de logs reduz a exposição de dados sensíveis em contextos estruturados.

Entretanto, não garante a identificação de todos os segredos inseridos em mensagens de texto livre.

A auditoria é realizada em regime de melhor esforço e não constitui uma trilha imutável.

A persistência de arquivos de auditoria não é garantida no armazenamento efêmero da hospedagem gratuita.

---

### Segurança da hospedagem

- Comunicação externa por HTTPS.
- Integração entre Front-End e API na mesma origem.
- Publicação restrita ao diretório público do Laravel.
- Listagem de diretórios desabilitada.
- `APP_DEBUG=false`.
- Cookies Secure em produção.
- Sessões criptografadas.
- Validação das configurações essenciais.
- Credenciais armazenadas nas variáveis do Render.
- Banco separado do ambiente de desenvolvimento.

A configuração atual de proxy confia no cabeçalho de protocolo encaminhado, sem habilitar indiscriminadamente a confiança em cabeçalhos de IP, host ou porta.

Não devem ser desativadas proteções de autenticação, CSRF ou CSP para contornar problemas de implantação.

---

## 🔄 Transações e concorrência

O `AprService` concentra as operações de negócio relacionadas às APRs.

As operações de criação, atualização e exclusão utilizam transações.

### Atomicidade

Quando uma operação relacionada ao documento apresenta falha, as alterações transacionais correspondentes são revertidas.

Isso auxilia na prevenção de registros parcialmente gravados.

### Bloqueio pessimista

Registros pertinentes são bloqueados durante operações concorrentes para preservar a consistência dos dados.

O cliente associado à APR é revalidado dentro da transação.

### Controle otimista

O campo `versao` é utilizado para identificar atualizações concorrentes.

Quando a versão recebida não corresponde à versão persistida, a API retorna conflito HTTP 409.

### Geração de códigos

A criação de APRs prevê novas tentativas caso exista uma colisão no código público.

A unicidade também é aplicada pelo banco de dados.

### Autenticação concorrente

A atualização de hashes de senha possui mecanismos para evitar sobrescrita indevida durante operações concorrentes.

O cadastro e a emissão de tokens possuem tratamento transacional.

### Limitações dos testes de concorrência

Os cenários automatizados utilizam SQLite, incluindo simulações de concorrência e testes específicos de compatibilidade.

Esses resultados não substituem testes de concorrência e carga realizados diretamente no PostgreSQL hospedado.

---

## ⏰ Automação e manutenção

O Laravel Scheduler possui uma rotina relacionada à limpeza de tokens expirados.

Para consultar as tarefas agendadas:

```bash
php artisan schedule:list
```

Para executar o scheduler em desenvolvimento local:

```bash
php artisan schedule:work
```

Execute os comandos dentro do diretório `backend`.

O contêiner de demonstração inicia o Apache após executar as etapas de preparação da aplicação.

Atualmente, não é iniciado um processo separado do scheduler na hospedagem.

A execução agendada permanente e a retenção dos registros de auditoria permanecem como melhorias futuras.

---

## 🧪 Testes e qualidade

<div align="center">

![Tests](https://img.shields.io/badge/Testes-490-success?style=for-the-badge)
![Assertions](https://img.shields.io/badge/Asserções-3163-success?style=for-the-badge)
![Failures](https://img.shields.io/badge/Falhas-0-success?style=for-the-badge)

| Testes aprovados | Asserções | Falhas | Duração |
|:---:|:---:|:---:|:---:|
| **490** | **3.163** | **0** | **23,81s** |

</div>

### Última execução completa

Resultado registrado em 01/12/2026, após a implementação da edição completa de APRs pelo Front-End:

```text
PASS  Tests\Feature\UserResourceSecurityTest

✓ perfil retorna somente campos permitidos
✓ perfil nao expoe atributos internos
✓ perfil nao expoe relacionamentos
✓ login retorna campos permitidos
✓ cadastro retorna campos permitidos
✓ perfil administrativo preserva role

Tests:    490 passed (3163 assertions)
Duration: 23.81s
```

A suíte completa do Back-End foi executada após a implementação da edição de APRs, mantendo 490 testes aprovados, 3.163 asserções e nenhuma falha.

A edição também foi experimentada localmente pelo navegador. Os testes automatizados do Back-End não substituem a validação funcional completa da interface.

### Resultados complementares

| Verificação registrada | Resultado |
|---|---|
| DatabaseIntegrityTest | 18 testes e 50 asserções |
| Laravel Pint | 124 arquivos aprovados no escopo anterior |
| api.js | Sintaxe aprovada |
| auth.js | Sintaxe aprovada |
| dashboard.js | Sintaxe aprovada |
| imprimir.js | Sintaxe aprovada |
| Busca por métodos inseguros do DOM | Nenhuma ocorrência |
| Busca por eventos inline | Nenhuma ocorrência |
| Busca por CSS inline | Nenhuma ocorrência |
| Busca por permissões CSP inseguras | Nenhuma ocorrência |
| PostgreSQL local | 23 migrations |
| Seeders integrados | 60 modelos após reexecução |
| Primeiro deploy Docker | Bem-sucedido |
| Revisão do versionamento CSS | Links e espaços em branco alterados |
| Integração das branches | Fast-forward sem conflitos |

O escopo da última execução geral registrada do Laravel Pint incluiu `app`, `bootstrap`, `config`, `routes`, `database/factories`, `database/seeders` e `tests`, sem as migrations.

### Principais áreas testadas

| Área | Exemplos de classes |
|---|---|
| Autorização | `AprAuthorizationTest`, `ClienteAuthorizationTest`, `CatalogoRiscoAuthorizationTest` |
| Transações | `AprTransactionTest`, `AprDeletionTransactionTest`, `AprClientConsistencyTest` |
| Concorrência | `AprOptimisticLockingTest`, `AprVersionSecurityTest` |
| Integridade | `DatabaseIntegrityTest`, `DatabaseIsolationTest`, `PostgreSqlCompatibilityTest` |
| Autenticação | `AuthSecurityTest`, `AuthTimingSecurityTest`, `LoginConcurrencySecurityTest` |
| Senhas | `PasswordPolicyTest`, `PasswordRehashTest`, `PasswordRehashConcurrencyTest`, `PasswordWhitespaceSecurityTest` |
| Sessões | `SessionLifecycleSecurityTest`, `SessionEncryptionTest` |
| Tokens | `TokenIssuanceSecurityTest`, `TokenPruningTest` |
| Segurança HTTP | `CorsSecurityTest`, `CsrfProtectionTest`, `SecurityHeadersTest` |
| Cache e requisições | `ApiCacheSecurityTest`, `ApiRequestSizeSecurityTest` |
| Rate limiting | `AuthRateLimitingTest`, `ApiRateLimitingTest` |
| Exposição | `UserResourceSecurityTest` |
| Auditoria | `AprAuditSecurityTest`, `SanitizarExcecoesTest`, `RequestIdSecurityTest` |

### Executar os testes

Dentro do diretório `backend`, confirme primeiro que os testes estão configurados para utilizar SQLite em memória.

Não execute a suíte com configuração apontada para bancos que armazenam dados reais.

```bash
php artisan test --filter=DatabaseIsolationTest
```

Executar a suíte completa:

```bash
php artisan test
```

Executar testes específicos:

```bash
php artisan test --filter=DatabaseIntegrityTest
php artisan test --filter=AprTransactionTest
php artisan test --filter=AprAuthorizationTest
php artisan test --filter=UserResourceSecurityTest
```

### Verificação de qualidade PHP

PowerShell:

```powershell
.\vendor\bin\pint --test app bootstrap config routes database/factories database/seeders tests
```

### Verificação de sintaxe JavaScript

```powershell
Get-ChildItem ../frontend/js -Filter *.js -Recurse | ForEach-Object {
    Write-Host "Verificando: $($_.Name)"
    node --check $_.FullName
}
```

### Verificação de alterações

```bash
git diff --check
git diff --stat
```

### Verificações estáticas de segurança

Pesquisar métodos potencialmente inseguros de manipulação do DOM:

```powershell
git grep -n -E 'innerHTML|outerHTML|insertAdjacentHTML|document\.write|eval\(|new Function' -- :/frontend
```

Pesquisar eventos JavaScript e estilos inline:

```powershell
git grep -n -i -E '[[:space:]](style|on[a-z]+)[[:space:]]*=' -- ':/frontend/*.html'
```

Pesquisar permissões CSP inseguras:

```powershell
git grep -n -E 'unsafe-inline|unsafe-eval' -- :/frontend
```

Os comandos auxiliam na identificação de determinados padrões.

A ausência de ocorrências não comprova, isoladamente, a ausência de vulnerabilidades.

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

Uma nova auditoria de dependências, credenciais e infraestrutura deve ser realizada antes de qualquer utilização institucional.

---

## ⚙️ Instalação local

### Pré-requisitos

- PHP compatível com o `composer.lock`.
- PHP 8.5 como ambiente de referência.
- Composer.
- PostgreSQL 18.
- Extensões PDO PostgreSQL e SQLite.
- Git.
- Python 3.
- Navegador atualizado.
- Node.js opcional para verificação de sintaxe.

### 1. Clonar o repositório

```bash
git clone https://github.com/caiomarcellino11/sistema-apr.git
```

Acessar o Back-End:

```bash
cd sistema-apr/backend
```

Instalar as dependências:

```bash
composer install
```

O acesso ao repositório depende das permissões concedidas no GitHub.

A branch `main` contém os arquivos de implantação integrados em 01/12/2026.

### 2. Configurar as variáveis de ambiente

Windows:

```powershell
Copy-Item .env.example .env
```

Linux:

```bash
cp .env.example .env
```

Execute apenas se ainda não existir um `.env` configurado.

Não sobrescreva as credenciais de um ambiente existente.

Exemplo de configuração local sem credenciais reais:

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

A configuração de cookie sem Secure é destinada exclusivamente ao ambiente HTTP local.

Em produção HTTPS, utilize cookies Secure.

Nunca versione o arquivo `.env`.

### 3. Inicializar uma instalação nova

Somente para um ambiente novo, com banco exclusivo e devidamente configurado:

```bash
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan migrate:status
```

Não regenere a chave de uma instalação existente.

Não utilize comandos destrutivos de migrations em bancos com informações importantes.

A conta utilizada para executar migrations deve possuir as permissões necessárias.

Em um banco novo, sem registros adicionais, são esperados 60 modelos de riscos após a inicialização dos catálogos.

O usuário padrão de demonstração do Laravel não é criado automaticamente.

### 4. Iniciar o Back-End

Terminal 1, dentro de `backend`:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

### 5. Iniciar o Front-End

Terminal 2, dentro de `backend`:

```powershell
python -m http.server 5500 --bind 127.0.0.1 --directory ../frontend
```

Caso o terminal esteja na raiz do projeto:

```powershell
python -m http.server 5500 --bind 127.0.0.1 --directory frontend
```

No Linux, utilize `python3` se necessário.

### Endereços locais

| Serviço | Endereço |
|---|---|
| Interface | `http://127.0.0.1:5500/` |
| API | `http://127.0.0.1:8000/api` |

Utilize o mesmo hostname nos dois serviços.

Evite alternar entre `localhost` e `127.0.0.1`, pois isso pode interferir na configuração de cookies e autenticação.

O Live Server pode inserir scripts inline bloqueados pela CSP.

Por esse motivo, recomenda-se utilizar o servidor HTTP simples do Python no ambiente local.

Um retorno HTTP 401 na consulta inicial de `/api/user`, antes do login, é esperado.

---

## 🚀 Implantação no Render

A demonstração utiliza um Web Service com Docker e um banco PostgreSQL separado.

A branch conectada à hospedagem é:

```text
deploy/render
```

### Configuração dos serviços

| Campo | Configuração |
|---|---|
| Repositório | `caiomarcellino11/sistema-apr` |
| Branch | `deploy/render` |
| Runtime | Docker |
| Root Directory | Vazio |
| Dockerfile Path | `./Dockerfile` |
| Região | Oregon |
| Web Service | `sistema-apr` |
| PostgreSQL | `sistema-apr-db` |
| Versão PostgreSQL | 18 |
| Porta interna padrão | 10000 |
| Health Check recomendado | `/up` |

O Web Service e o banco devem estar na mesma região.

Utilize um banco exclusivo para a demonstração.

Não importe dados pessoais ou credenciais do ambiente local.

### Variáveis de ambiente

| Variável | Configuração |
|---|---|
| `APP_KEY` | Chave exclusiva do ambiente hospedado |
| `DB_URL` | Internal Database URL |
| `APP_URL` | Definida a partir de `RENDER_EXTERNAL_URL` |
| `SANCTUM_STATEFUL_DOMAINS` | Definida a partir de `RENDER_EXTERNAL_HOSTNAME` |
| `CORS_ALLOWED_ORIGINS` | Origem HTTPS da aplicação |
| `APP_ENV` | `production` |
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

Os valores confidenciais são configurados diretamente no painel do Render.

Para gerar uma chave destinada a uma nova instalação hospedada sem alterar a chave local:

```bash
php artisan key:generate --show
```

Não publique o valor gerado.

A chave deve permanecer estável entre deploys de uma mesma instalação.

Nunca compartilhe a `APP_KEY`, a `DB_URL` ou credenciais reais no README, no GitHub ou em capturas de tela.

### Processo de implantação

```mermaid
flowchart TD
    A[Commit no GitHub]
    A --> B[Branch deploy/render]
    B --> C[Render]
    C --> D[Build da imagem Docker]
    D --> E[Instalação das dependências]
    E --> F[Preparação do Front-End]
    F --> G[Validação das configurações]
    G --> H[Execução das migrations]
    H --> I[Inicialização dos catálogos]
    I --> J[Inicialização do Apache]
    J --> K[Aplicação disponível]
```

### Inicialização do contêiner

O processo de inicialização:

1. Prepara a imagem PHP e Apache.
2. Instala as dependências bloqueadas do Composer.
3. Copia o Front-End para o diretório público.
4. Ajusta a política CSP para o ambiente hospedado.
5. Valida as configurações necessárias.
6. Executa a descoberta dos pacotes.
7. Executa as migrations.
8. Executa os seeders.
9. Inicia o Apache.

O processo não recria o banco de dados e não gera uma nova chave da aplicação em cada inicialização.

Como migrations e seeders são executados em novos inícios do contêiner, essas operações devem permanecer compatíveis com a reexecução.

### Atualizações da aplicação

Depois de implementar e validar uma alteração localmente, o deploy pode ser atualizado pela branch conectada ao Render.

Se o deploy automático estiver habilitado, novos commits nessa branch iniciam uma nova implantação.

O computador do desenvolvedor não precisa permanecer ligado para que a aplicação hospedada esteja acessível.

### Conferência após implantação

- [x] PostgreSQL hospedado disponível.
- [x] Primeiro build Docker concluído.
- [x] Primeiro deploy concluído.
- [x] Endereço HTTPS informado.
- [x] Reformulação visual publicada.
- [x] Problema visual de cache identificado.
- [x] Versionamento dos arquivos CSS publicado no GitHub.
- [x] Regressão completa após a reformulação visual.
- [x] Implementação da edição completa de APRs.
- [x] Regressão do Back-End após a edição: 490 testes aprovados.
- [x] Verificação de arquivos .env rastreados pelo Git.
- [ ] Validar a edição completa no ambiente hospedado.
- [x] Executar testes manuais das rotas no Thunder Client.
- [ ] Registrar confirmação da última implantação no painel.
- [ ] Registrar teste completo de cadastro, login e logout online.
- [ ] Registrar teste online dos catálogos e criação de APR.
- [ ] Registrar teste online de pesquisa, reutilização e impressão.
- [ ] Confirmar isolamento entre contas fictícias no ambiente hospedado.
- [ ] Validar cookies de sessão HTTPS.
- [ ] Revisar a identificação do IP real no ambiente hospedado.

### Documentação da plataforma

- [Render](https://render.com/docs)
- [Primeiro deploy](https://render.com/docs/your-first-deploy)
- [Hospedagem gratuita](https://render.com/docs/free)

---

## 🌿 Estratégia de versionamento

O projeto utiliza Git e GitHub para organização das alterações e preservação do histórico de desenvolvimento.

### Branches

| Branch | Responsabilidade |
|---|---|
| `main` | Versão principal do projeto |
| `deploy/render` | Branch conectada à hospedagem |

Durante a preparação do deploy, as alterações foram inicialmente desenvolvidas na branch `deploy/render`, preservando a versão principal.

Após a preparação da hospedagem, reformulação visual e revisão do versionamento CSS, as alterações foram integradas à `main`.

### Integração final

A integração ocorreu em 01/12/2026 utilizando merge fast-forward.

| Informação | Resultado registrado |
|---|---|
| Branch de origem | `deploy/render` |
| Branch de destino | `main` |
| Commit anterior da main | `0b92284` |
| Commit integrado | `f80b71b` |
| Tipo de merge | Fast-forward |
| Conflitos | Nenhum |
| Estado do repositório | Working tree clean |
| Push | Concluído |

No momento da integração, as duas branches apontavam para o mesmo commit.

Commits posteriores exclusivos de documentação podem alterar essa situação sem modificar o código executado na hospedagem.

### Histórico da integração

```mermaid
gitGraph
    commit id: "Catalogos integrados"
    branch deploy/render
    checkout deploy/render
    commit id: "Docker e Render"
    commit id: "Documentacao"
    commit id: "Login institucional"
    commit id: "Dashboard institucional"
    commit id: "Versionamento CSS"
    checkout main
    merge deploy/render id: "Integracao"
```

O diagrama representa conceitualmente a sequência de desenvolvimento e integração. O merge real foi fast-forward e não criou um commit adicional de merge.

### Padrão de commits

| Prefixo | Finalidade |
|---|---|
| `feat` | Novas funcionalidades |
| `fix` | Correções |
| `refactor` | Refatoração |
| `style` | Alterações de apresentação |
| `test` | Testes |
| `docs` | Documentação |
| `chore` | Manutenção |

### Diretrizes

- Validar alterações antes de publicar.
- Evitar mudanças não relacionadas no mesmo commit.
- Não versionar credenciais.
- Não utilizar push forçado sem necessidade.
- Preservar o histórico.
- Conferir os resultados dos testes.
- Revisar diferenças antes de commits.
- Manter a branch de hospedagem disponível enquanto estiver conectada ao Render.

---

## 📈 Roadmap e limitações

### Etapas implementadas

| Etapa | Estado |
|---|---|
| Estrutura inicial | Implementada |
| CRUDs da API | Implementados |
| CRUD de APRs pela interface | Implementado |
| Edição completa de APRs | Implementada |
| Autenticação | Implementada |
| Autorização | Implementada |
| Segurança da aplicação | Controles implementados |
| Refatoração arquitetural | Implementada |
| Services e organização de responsabilidades | Implementados |
| Transações | Implementadas |
| Controle de concorrência | Implementado |
| Auditoria | Implementada com limitações |
| Catálogo de ambientes | 58 espaços |
| Catálogo de riscos | 60 modelos |
| Categorias | 19 categorias |
| Sugestões contextuais | Implementadas |
| Identificação pública | Implementada |
| Emissão da ficha APR | Implementada |
| Login e cadastro institucionais | Implementados |
| Dashboard institucional | Implementado |
| Responsividade | Implementada; cobertura a ampliar |
| Versionamento do CSS e JavaScript do dashboard | Implementado |
| Testes automatizados | 490 aprovados |
| Docker | Implementado |
| Hospedagem Render | Primeiro deploy concluído |
| PostgreSQL hospedado | Configurado |
| Integração à main | Concluída |
| Documentação técnica | Atualizada |
| Validação funcional online completa | Pendente de registro |

### Próximas evoluções

- Validar os catálogos com os instrutores responsáveis.
- Revisar as associações entre ambientes e modelos.
- Implementar cadastro relacional de ambientes e turmas.
- Ampliar os testes de edição de APRs no navegador.
- Ampliar funcionalidades administrativas.
- Ampliar os testes de navegador.
- Melhorar a acessibilidade.
- Realizar testes de carga em PostgreSQL.
- Realizar testes de concorrência no ambiente hospedado.
- Executar auditorias de dependências.
- Ampliar o monitoramento da aplicação.
- Configurar armazenamento durável para auditoria.
- Configurar execução permanente do scheduler.
- Separar credenciais de migrations e execução.
- Definir uma estratégia permanente de backup.
- Ensaiar a restauração integral do banco.
- Revisar privacidade e retenção de dados.
- Avaliar hospedagem permanente.

### Marcos de versionamento

| Commit | Implementação |
|---|---|
| `632cedf` | Padronização e revisão de segurança |
| `1eb8b72` | Catálogo pesquisável de salas |
| `5077d00` | Ampliação inicial dos riscos |
| `767f598` | Identificação pública exclusiva |
| `d900b13` | Modernização visual inicial |
| `fb30045` | Catálogo complementar e sugestões |
| `0b92284` | Integração dos catálogos ao Seeder principal |
| `0fb7754` | Preparação da implantação no Render |
| `6e65877` | Documentação completa e implantação |
| `f54ae13` | Reformulação institucional do login e cadastro |
| `0e241e6` | Identidade visual institucional do dashboard |
| `f80b71b` | Versionamento dos arquivos CSS |

### Limitações conhecidas

O Sistema APR é um projeto acadêmico em evolução.

A implementação dos controles de segurança e a aprovação dos testes não constituem garantia absoluta contra vulnerabilidades.

A hospedagem gratuita possui limitações de disponibilidade, armazenamento e persistência.

Os catálogos não substituem avaliações profissionais de riscos.

A utilização institucional permanente depende de revisão técnica, validação de segurança, testes adicionais, adequação de privacidade e infraestrutura apropriada.

---

## 👥 Autores do projeto

Projeto desenvolvido em equipe no curso técnico de Desenvolvimento de Sistemas do SENAI Americana.

| Autor | GitHub |
|---|---|
| Caio Martins Marcellino | [![GitHub](https://img.shields.io/badge/GitHub-caiomarcellino11-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/caiomarcellino11) |
| Felipe Rua | [![GitHub](https://img.shields.io/badge/GitHub-Ferua2010-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/Ferua2010) |
| Caio Araujo | [![GitHub](https://img.shields.io/badge/GitHub-CaioCaminoto-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/CaioCaminoto) |
| Gabriel da Costa | [![GitHub](https://img.shields.io/badge/GitHub-GabrielFernandes2009-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/GabrielFernandes2009) |
| Davi | [![GitHub](https://img.shields.io/badge/GitHub-davizanquin--coder-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/davizanquin-coder) |

### Instituição

**SENAI Americana**

Curso Técnico em Desenvolvimento de Sistemas.

Projeto acadêmico desenvolvido em 2026.

### Conhecimentos aplicados

- Lógica de programação.
- Programação orientada a objetos.
- Desenvolvimento Back-End.
- Desenvolvimento Front-End.
- Desenvolvimento de APIs REST.
- Arquitetura de software.
- Laravel.
- Modelagem de banco de dados.
- PostgreSQL.
- SQL.
- Autenticação e autorização.
- Segurança de aplicações web.
- Validação de dados.
- Criptografia.
- Transações.
- Concorrência.
- Testes automatizados.
- Refatoração.
- Controle de versão.
- Docker.
- Implantação em nuvem.
- Documentação técnica.
- Desenvolvimento colaborativo.

---

<div align="center">

# Sistema APR

### SENAI Americana — Desenvolvimento de Sistemas

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat-square&logo=docker&logoColor=white)
![Render](https://img.shields.io/badge/Render-000000?style=flat-square&logo=render&logoColor=white)

**Projeto educacional desenvolvido com foco em organização, segurança, qualidade de software e evolução contínua.**

[![Acessar demonstração](https://img.shields.io/badge/Acessar-Sistema%20APR-E30613?style=for-the-badge)](https://sistema-apr.onrender.com/)

[![Repositório](https://img.shields.io/badge/Repositório-GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/caiomarcellino11/sistema-apr)

**2026 — Sistema APR**

</div>
