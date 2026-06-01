## Rotas de Autenticação

| Rota | Método | Middleware | Descrição |
|-----|-----|-----|-----|
| /api/auth/register | POST | - | Registro de novo usuário |
| /api/auth/login | POST | - | Login com email e senha |
| /api/auth/logout | POST | auth:sanctum | Logout (revoga token) |
| /api/auth/me | GET | auth:sanctum | Retorna dados do usuário autenticado |
| /api/auth/forgot-password | POST | - | Solicita código de redefinição |
| /api/auth/verify-code | POST | - | Verifica código de redefinição |
| /api/auth/reset-password | POST | - | Redefine senha com código |

## Banco de Dados

### Estrutura das Tabelas

### Tabela users

| Campo | Descrição |
|-----|-----|
| id | Identificador único (int, PK) |
| nome | Nome do usuário (string, 120) |
| email | Email único (string, 150) |
| documento | Documento único (string, 18) |
| endereco | Endereço completo (string, 255) |
| telefone | Telefone de contato (string, 20) |
| password | Senha criptografada (string) |
| role | Papel do usuário (admin, catador, gerador) |
| active | Status de ativação (boolean, padrão: true) |
| password_reset_code | Código de redefinição (string, 6, opcional) |
| password_reset_expires_at | Expiração do código (timestamp, opcional) |
| created_at | Data de criação |
| updated_at | Data de atualização |

### Tabela chamados

| Campo | Descrição |
|-----|-----|
| id | Identificador único (int, PK) |
| gerador_id | ID do usuário que criou (FK para users) |
| catador_id | ID do usuário que aceitou (FK para users, opcional) |
| titulo | Título do chamado (string, 150) |
| descricao | Descrição detalhada (texto, opcional) |
| material | Tipo de material (string, 120) |
| peso | Peso estimado (decimal, 10,2, opcional) |
| endereco | Endereço da coleta (string, 255) |
| foto | URL da foto (string, 255, opcional) |
| status | Status do chamado (disponivel, aceito, recusado, finalizado, cancelado) |
| data_coleta | Data agendada da coleta (timestamp, opcional) |
| created_at | Data de criação |
| updated_at | Data de atualização |

### Tabela avaliacoes

| Campo | Descrição |
|-----|-----|
| id | Identificador único (int, PK) |
| chamado_id | ID do chamado avaliado (FK para chamados) |
| gerador_id | ID do usuário que avaliou (FK para users) |
| catador_id | ID do usuário avaliado (FK para users) |
| nota | Nota de 1 a 5 (int) |
| comentario | Comentário opcional (texto) |
| created_at | Data da avaliação |
| updated_at | Data de atualização |

### Tabela historicos

| Campo | Descrição |
|-----|-----|
| id | Identificador único (int, PK) |
| chamado_id | ID do chamado relacionado (FK para chamados) |
| user_id | ID do usuário que realizou a ação (FK para users) |
| tipo_evento | Tipo da ação (criado, aceito, recusado, finalizado, cancelado) |
| status_anterior | Status antes da mudança (string, opcional) |
| status_novo | Status depois da mudança (string, opcional) |
| descricao | Descrição da ação (texto, opcional) |
| data_evento | Data/hora do evento (timestamp) |
| created_at | Data de criação |
| updated_at | Data de atualização |

## Controladores

### Estrutura Real da API

| Controller | Responsabilidade |
|-----|-----|
| AuthController | Registro, login, logout, recuperação de senha |
| ProfileController | Gerenciamento do perfil do usuário autenticado |
| UserController | Gerenciamento de usuários (admin) |
| ChamadoController | CRUD de chamados, aceitar, recusar, avaliar |
| HistoricoController | Histórico de ações do usuário |
| ReportController | Relatórios administrativos |

## Rotas de Perfil

| Rota | Método | Controller | Método | Descrição |
|-----|-----|-----|-----|-----|
| /api/profile | GET | ProfileController | show | Retorna perfil do usuário autenticado |
| /api/profile | PUT | ProfileController | update | Atualiza perfil do usuário autenticado |
| /api/profile | DELETE | ProfileController | destroy | Desativa o perfil do usuário |

### Obter Perfil

**Endpoint:** GET /api/profile

**Descrição:** Retorna o perfil do usuário autenticado.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Perfil autenticado",
  "data": {
    "id": 1,
    "nome": "João Silva",
    "email": "joao@exemplo.com",
    "documento": "12345678901",
    "endereco": "Rua das Flores, 123",
    "telefone": "11987654321",
    "role": "catador",
    "active": true,
    "created_at": "2024-01-01T00:00:00.000Z",
    "updated_at": "2024-01-01T00:00:00.000Z"
  }
}
```

### Atualizar Perfil

**Endpoint:** PUT /api/profile

**Descrição:** Atualiza o perfil do usuário autenticado.

**Headers:**

```http
Authorization: Bearer {token}
Content-Type: application/json
```

**Body (todos opcionais):**

```json
{
  "nome": "João Silva Atualizado",
  "email": "joao.novo@exemplo.com",
  "documento": "98765432100",
  "endereco": "Rua Nova, 456",
  "telefone": "11912345678"
}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Perfil atualizado",
  "data": { ... dados atualizados ... }
}
```

## Rotas de Chamados

| Rota | Método | Descrição |
|-----|-----|-----|
| /api/chamados/disponiveis | GET | Lista chamados disponíveis para aceitação |
| /api/chamados | GET | Lista chamados do usuário autenticado |
| /api/chamados | POST | Cria um novo chamado (apenas gerador) |
| /api/chamados/{id} | GET | Detalhes de um chamado específico |
| /api/chamados/{id}/aceitar | POST | Aceita um chamado (apenas catador) |
| /api/chamados/{id}/recusar | POST | Recusa um chamado (apenas catador) |
| /api/chamados/{id}/avaliacao | POST | Avalia um chamado finalizado (apenas gerador) |

### Listar Chamados Disponíveis

**Endpoint:** GET /api/chamados/disponiveis

**Descrição:** Retorna uma lista de chamados disponíveis para aceitação.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Chamados disponíveis",
  "data": [
    {
      "id": 1,
      "titulo": "Coleta de papelão",
      "descricao": "10kg de papelão para reciclagem",
      "material": "papelão",
      "peso": 10.5,
      "endereco": "Rua da Coleta, 456",
      "status": "disponivel",
      "data": "2026-06-15T14:00:00.000Z",
      "gerador": {
        "id": 2,
        "nome": "Empresa XYZ",
        "email": "contato@xyz.com"
      },
      "catador": null,
      "avaliacao": null,
      "total_avaliacoes": 0,
      "pode_avaliar": false
    }
  ]
}
```

### Listar Meus Chamados

**Endpoint:** GET /api/chamados

**Descrição:** Retorna os chamados do usuário autenticado.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Meus chamados",
  "data": [
    {
      "id": 1,
      "titulo": "Coleta de papelão",
      "status": "aceito",
      "gerador": { "id": 2, "nome": "Empresa XYZ" },
      "catador": { "id": 1, "nome": "João Catador" },
      "avaliacao": null
    }
  ]
}
```

### Criar Chamado

**Endpoint:** POST /api/chamados

**Descrição:** Cria um novo chamado para o usuário autenticado.

**Headers:**

```http
Authorization: Bearer {token}
Content-Type: application/json
```

**Body:**

```json
{
  "titulo": "Coleta de papelão",
  "descricao": "10kg de papelão para reciclagem",
  "material": "papelão",
  "peso": 10.5,
  "endereco": "Rua da Coleta, 456",
  "foto": "https://...",
  "data_coleta": "2026-06-15 14:00:00"
}
```

### Aceitar Chamado

**Endpoint:** POST /api/chamados/{id}/aceitar

**Descrição:** Marca um chamado como aceito pelo catador.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Chamado aceito",
  "data": { ... chamado atualizado ... }
}
```

### Recusar Chamado

**Endpoint:** POST /api/chamados/{id}/recusar

**Descrição:** Registra a recusa de um chamado pelo catador.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Chamado recusado",
  "data": { ... chamado atualizado ... }
}
```

### Avaliar Chamado

**Endpoint:** POST /api/chamados/{id}/avaliacao

**Descrição:** Registra uma avaliação para um chamado finalizado.

**Headers:**

```http
Authorization: Bearer {token}
Content-Type: application/json
```

**Body:**

```json
{
  "nota": 5,
  "comentario": "Excelente trabalho!"
}
```

**Response (201):**

```json
{
  "status": true,
  "message": "Avaliação registrada",
  "data": {
    "id": 1,
    "chamado_id": 1,
    "gerador_id": 2,
    "catador_id": 1,
    "nota": 5,
    "comentario": "Excelente trabalho!"
  }
}
```

## Rotas de Histórico

| Rota | Método | Descrição |
|-----|-----|-----|
| /api/historico | GET | Lista histórico de ações do usuário |

### Listar Histórico

**Endpoint:** GET /api/historico

**Descrição:** Lista o histórico de ações do usuário autenticado.

**Headers:**

```http
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "status": true,
  "message": "Histórico do usuário",
  "data": [
    {
      "id": 1,
      "tipo_evento": "criado",
      "status": "disponivel",
      "data": "2026-06-01T10:00:00.000Z",
      "coleta": "Coleta de papelão",
      "gerador": { "id": 2, "nome": "Empresa XYZ" },
      "catador": null
    },
    {
      "id": 2,
      "tipo_evento": "aceito",
      "status": "aceito",
      "data": "2026-06-01T10:05:00.000Z",
      "coleta": "Coleta de papelão",
      "gerador": { "id": 2, "nome": "Empresa XYZ" },
      "catador": { "id": 1, "nome": "João Catador" }
    }
  ]
}
```

## Gerenciamento de Usuários (Admin)

| Rota | Método | Middleware | Descrição |
|-----|-----|-----|-----|
| /api/users | GET | role:admin | Lista todos os usuários |
| /api/users | POST | role:admin | Cria novo usuário |
| /api/users/{id} | GET | auth:sanctum | Detalhes de um usuário |
| /api/users/{id} | PUT | auth:sanctum | Atualiza usuário |
| /api/users/{id} | DELETE | role:admin | Remove usuário |

### Criar Usuário (Admin)

**Endpoint:** POST /api/users

**Descrição:** Cria um novo usuário com permissão de administrador.

**Body:**

```json
{
  "nome": "Novo Usuário",
  "email": "novo@exemplo.com",
  "documento": "12345678901",
  "endereco": "Rua Teste, 123",
  "telefone": "11999999999",
  "senha": "senha123",
  "role": "catador"
}
```

## Relatórios (Admin)

| Rota | Método | Descrição |
|-----|-----|-----|
| /api/reports/users-summary | GET | Resumo de usuários cadastrados |

**Response:**

```json
{
  "status": true,
  "message": "Relatório gerado com sucesso",
  "data": {
    "total_users": 100,
    "active_users": 95,
    "roles": {
      "admin": 5,
      "catador": 50,
      "gerador": 45
    }
  }
}
```

## Status dos Chamados (Valores Reais)

| Status | Descrição | Quem pode alterar |
|-----|-----|-----|
| disponivel | Aguardando um catador | Sistema (criação) |
| aceito | Catador aceitou a coleta | Catador |
| recusado | Catador recusou a coleta | Catador |
| finalizado | Coleta concluída com sucesso | Sistema (após confirmação) |
| cancelado | Chamado cancelado | Gerador ou Admin |

## Códigos de Erro

| Código | Significado |
|-----|-----|
| 200 | Sucesso |
| 201 | Criado com sucesso |
| 204 | Removido com sucesso |
| 400 | Requisição inválida |
| 401 | Não autenticado |
| 403 | Sem permissão |
| 404 | Recurso não encontrado |
| 409 | Conflito (ex: chamado já aceito) |
| 422 | Erro de validação |
