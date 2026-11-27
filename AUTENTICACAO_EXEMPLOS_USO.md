# Exemplos de Uso - Controlador de Autenticação

## Usando cURL

### 1. Fazer Login
```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "password": "sua_senha"
  }'
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Login realizado com sucesso",
  "dados": {
    "usuario": {
      "id": 1,
      "nome": "João Silva",
      "email": "usuario@exemplo.com"
    },
    "token": "1|abcdef123456...",
    "tipo_token": "Bearer",
    "expira_em": "2026-11-27T23:17:01.000000Z"
  }
}
```

**Salvar o token:**
```bash
TOKEN="1|abcdef123456..."
```

---

### 2. Obter Dados do Usuário Autenticado
```bash
curl -X GET http://localhost:8000/api/v1/me \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Usuário autenticado recuperado com sucesso",
  "dados": {
    "id": 1,
    "nome": "João Silva",
    "email": "usuario@exemplo.com",
    "email_verificado_em": "2026-11-26T20:00:00.000000Z",
    "criado_em": "2026-11-25T10:00:00.000000Z"
  }
}
```

---

### 3. Alterar Senha (Autenticado)
```bash
curl -X POST http://localhost:8000/api/v1/alterar-senha \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "senha_atual": "senha_atual",
    "senha_nova": "nova_senha_segura_8c",
    "senha_nova_confirmation": "nova_senha_segura_8c"
  }'
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Senha alterada com sucesso"
}
```

---

### 4. Renovar Token
```bash
curl -X POST http://localhost:8000/api/v1/renovar-token \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Token renovado com sucesso",
  "dados": {
    "token": "2|xyz789...",
    "tipo_token": "Bearer",
    "expira_em": "2026-11-28T23:17:01.000000Z"
  }
}
```

**Atualizar token:**
```bash
TOKEN="2|xyz789..."
```

---

### 5. Fazer Logout
```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Logout realizado com sucesso"
}
```

---

### 6. Solicitar Recuperação de Senha
```bash
curl -X POST http://localhost:8000/api/v1/recuperar-senha \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com"
  }'
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Email de recuperação enviado com sucesso",
  "dados": {}
}
```

**Em modo debug, o link é retornado:**
```json
{
  "dados": {
    "link_recuperacao": "http://frontend.local/recuperar-senha?email=usuario%40exemplo.com&token=abc123..."
  }
}
```

---

### 7. Validar Token de Recuperação
```bash
curl -X POST http://localhost:8000/api/v1/validar-token-recuperacao \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "token": "abc123..."
  }'
```

**Resposta (Válido):**
```json
{
  "sucesso": true,
  "mensagem": "Token válido",
  "dados": {
    "email": "usuario@exemplo.com"
  }
}
```

**Resposta (Expirado):**
```json
{
  "sucesso": false,
  "mensagem": "Token expirado. Solicite um novo."
}
```

---

### 8. Redefinir Senha
```bash
curl -X POST http://localhost:8000/api/v1/redefinir-senha \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "token": "abc123...",
    "senha": "nova_senha_segura_8c",
    "senha_confirmation": "nova_senha_segura_8c"
  }'
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Senha redefinida com sucesso"
}
```

---

### 9. Revogar Todos os Tokens
```bash
curl -X POST http://localhost:8000/api/v1/revogar-todos-tokens \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Todos os tokens foram revogados com sucesso"
}
```

---

## Usando Postman

### Configuração de Variáveis

1. **Criar uma collection** chamada "Autenticação API"
2. **Criar uma environment** com as seguintes variáveis:
   - `base_url`: `http://localhost:8000`
   - `api_version`: `v1`
   - `token`: (será preenchido automaticamente)

### Request: Login
```
POST {{base_url}}/api/{{api_version}}/login
Content-Type: application/json

{
  "email": "usuario@exemplo.com",
  "password": "sua_senha"
}
```

**Script de Teste (adicionar na aba Tests):**
```javascript
if (pm.response.code === 200) {
    var jsonData = pm.response.json();
    pm.environment.set("token", jsonData.dados.token);
}
```

### Request: Obter Usuário (Requer Token)
```
GET {{base_url}}/api/{{api_version}}/me
Authorization: Bearer {{token}}
```

---

## Usando JavaScript (Fetch API)

```javascript
const BASE_URL = 'http://localhost:8000/api/v1';
let token = localStorage.getItem('auth_token');

// 1. Login
async function login(email, password) {
  const response = await fetch(`${BASE_URL}/login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password })
  });

  const data = await response.json();

  if (data.sucesso) {
    token = data.dados.token;
    localStorage.setItem('auth_token', token);
    return data.dados.usuario;
  }

  throw new Error(data.mensagem);
}

// 2. Função auxiliar para requisições autenticadas
async function makeAuthRequest(endpoint, options = {}) {
  const response = await fetch(`${BASE_URL}${endpoint}`, {
    ...options,
    headers: {
      ...options.headers,
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    }
  });

  return response.json();
}

// 3. Obter usuário autenticado
async function getProfile() {
  return makeAuthRequest('/me');
}

// 4. Alterar senha
async function changePassword(currentPassword, newPassword) {
  return makeAuthRequest('/alterar-senha', {
    method: 'POST',
    body: JSON.stringify({
      senha_atual: currentPassword,
      senha_nova: newPassword,
      senha_nova_confirmation: newPassword
    })
  });
}

// 5. Logout
async function logout() {
  const response = await makeAuthRequest('/logout', { method: 'POST' });
  
  if (response.sucesso) {
    localStorage.removeItem('auth_token');
    token = null;
  }

  return response;
}

// 6. Renovar token
async function refreshToken() {
  const data = await makeAuthRequest('/renovar-token', { method: 'POST' });

  if (data.sucesso) {
    token = data.dados.token;
    localStorage.setItem('auth_token', token);
  }

  return data;
}

// 7. Recuperar senha
async function requestPasswordReset(email) {
  const response = await fetch(`${BASE_URL}/recuperar-senha`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email })
  });

  return response.json();
}

// 8. Redefinir senha
async function resetPassword(email, token, newPassword) {
  const response = await fetch(`${BASE_URL}/redefinir-senha`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email,
      token,
      senha: newPassword,
      senha_confirmation: newPassword
    })
  });

  return response.json();
}

// Exemplo de uso:
(async () => {
  try {
    // Login
    const usuario = await login('teste@exemplo.com', 'senha123456');
    console.log('Usuário logado:', usuario);

    // Obter perfil
    const perfil = await getProfile();
    console.log('Perfil:', perfil);

    // Alterar senha
    const mudanca = await changePassword('senha123456', 'nova_senha_123');
    console.log('Senha alterada:', mudanca);

    // Logout
    const logout_result = await logout();
    console.log('Logout:', logout_result);
  } catch (error) {
    console.error('Erro:', error.message);
  }
})();
```

---

## Usando Axios (Node.js / React)

```javascript
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  headers: {
    'Content-Type': 'application/json'
  }
});

// Interceptor para adicionar token automaticamente
api.interceptors.request.use(
  config => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  error => Promise.reject(error)
);

// Interceptor para renovar token se expirado
api.interceptors.response.use(
  response => response,
  async error => {
    const original = error.config;

    if (error.response?.status === 401 && !original._retry) {
      original._retry = true;

      try {
        const { data } = await api.post('/renovar-token');
        localStorage.setItem('auth_token', data.dados.token);
        
        return api(original);
      } catch (err) {
        // Token inválido, fazer logout
        localStorage.removeItem('auth_token');
        window.location.href = '/login';
        return Promise.reject(err);
      }
    }

    return Promise.reject(error);
  }
);

// Funções de autenticação
export const authAPI = {
  login: (email, password) =>
    api.post('/login', { email, password }),

  logout: () =>
    api.post('/logout'),

  getProfile: () =>
    api.get('/me'),

  changePassword: (senhaAtual, senhaNova) =>
    api.post('/alterar-senha', {
      senha_atual: senhaAtual,
      senha_nova: senhaNova,
      senha_nova_confirmation: senhaNova
    }),

  refreshToken: () =>
    api.post('/renovar-token'),

  requestPasswordReset: (email) =>
    api.post('/recuperar-senha', { email }),

  validateResetToken: (email, token) =>
    api.post('/validar-token-recuperacao', { email, token }),

  resetPassword: (email, token, password) =>
    api.post('/redefinir-senha', {
      email,
      token,
      senha: password,
      senha_confirmation: password
    })
};

// Exemplo de uso
async function handleLogin() {
  try {
    const { data } = await authAPI.login('teste@exemplo.com', 'senha123456');
    localStorage.setItem('auth_token', data.dados.token);
    console.log('Login realizado:', data.dados.usuario);
  } catch (error) {
    console.error('Erro no login:', error.response?.data?.mensagem);
  }
}
```

---

## Integração com React (Hook)

```javascript
import { useState, useCallback, useEffect } from 'react';
import { authAPI } from './authAPI';

export function useAuth() {
  const [usuario, setUsuario] = useState(null);
  const [loading, setLoading] = useState(false);
  const [erro, setErro] = useState(null);
  const [isAutenticado, setIsAutenticado] = useState(false);

  // Verificar se há token ao carregar
  useEffect(() => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      setIsAutenticado(true);
      carregarPerfil();
    }
  }, []);

  const carregarPerfil = useCallback(async () => {
    try {
      setLoading(true);
      const { data } = await authAPI.getProfile();
      setUsuario(data.dados);
      setErro(null);
    } catch (error) {
      setErro(error.response?.data?.mensagem || 'Erro ao carregar perfil');
      setIsAutenticado(false);
      localStorage.removeItem('auth_token');
    } finally {
      setLoading(false);
    }
  }, []);

  const login = useCallback(async (email, password) => {
    try {
      setLoading(true);
      setErro(null);
      const { data } = await authAPI.login(email, password);
      
      localStorage.setItem('auth_token', data.dados.token);
      setUsuario(data.dados.usuario);
      setIsAutenticado(true);
      
      return data;
    } catch (error) {
      const mensagem = error.response?.data?.mensagem || 'Erro ao fazer login';
      setErro(mensagem);
      throw new Error(mensagem);
    } finally {
      setLoading(false);
    }
  }, []);

  const logout = useCallback(async () => {
    try {
      setLoading(true);
      await authAPI.logout();
    } catch (error) {
      console.error('Erro ao fazer logout:', error);
    } finally {
      localStorage.removeItem('auth_token');
      setUsuario(null);
      setIsAutenticado(false);
      setLoading(false);
    }
  }, []);

  const alterarSenha = useCallback(async (senhaAtual, senhaNova) => {
    try {
      setLoading(true);
      setErro(null);
      await authAPI.changePassword(senhaAtual, senhaNova);
    } catch (error) {
      const mensagem = error.response?.data?.mensagem || 'Erro ao alterar senha';
      setErro(mensagem);
      throw new Error(mensagem);
    } finally {
      setLoading(false);
    }
  }, []);

  return {
    usuario,
    loading,
    erro,
    isAutenticado,
    login,
    logout,
    carregarPerfil,
    alterarSenha
  };
}

// Uso em componente
function LoginPage() {
  const { login, loading, erro } = useAuth();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  async function handleSubmit(e) {
    e.preventDefault();
    try {
      await login(email, password);
      // Redirecionar para dashboard
    } catch (error) {
      // Erro já está em `erro`
    }
  }

  return (
    <form onSubmit={handleSubmit}>
      <input
        type="email"
        value={email}
        onChange={(e) => setEmail(e.target.value)}
        placeholder="Email"
      />
      <input
        type="password"
        value={password}
        onChange={(e) => setPassword(e.target.value)}
        placeholder="Senha"
      />
      {erro && <div className="error">{erro}</div>}
      <button type="submit" disabled={loading}>
        {loading ? 'Entrando...' : 'Login'}
      </button>
    </form>
  );
}
```

---

## Integração com Vue 3 (Composable)

```javascript
import { ref, computed } from 'vue';
import { authAPI } from './authAPI';

export function useAuth() {
  const usuario = ref(null);
  const loading = ref(false);
  const erro = ref(null);
  const token = ref(localStorage.getItem('auth_token') || null);

  const isAutenticado = computed(() => !!token.value);

  async function login(email, password) {
    try {
      loading.value = true;
      erro.value = null;
      
      const { data } = await authAPI.login(email, password);
      
      token.value = data.dados.token;
      usuario.value = data.dados.usuario;
      
      localStorage.setItem('auth_token', token.value);
      
      return data;
    } catch (error) {
      const mensagem = error.response?.data?.mensagem || 'Erro ao fazer login';
      erro.value = mensagem;
      throw new Error(mensagem);
    } finally {
      loading.value = false;
    }
  }

  async function logout() {
    try {
      loading.value = true;
      await authAPI.logout();
    } catch (error) {
      console.error('Erro ao fazer logout:', error);
    } finally {
      token.value = null;
      usuario.value = null;
      localStorage.removeItem('auth_token');
      loading.value = false;
    }
  }

  async function carregarPerfil() {
    try {
      loading.value = true;
      const { data } = await authAPI.getProfile();
      usuario.value = data.dados;
      erro.value = null;
    } catch (error) {
      erro.value = error.response?.data?.mensagem || 'Erro ao carregar perfil';
      await logout();
    } finally {
      loading.value = false;
    }
  }

  async function alterarSenha(senhaAtual, senhaNova) {
    try {
      loading.value = true;
      erro.value = null;
      await authAPI.changePassword(senhaAtual, senhaNova);
    } catch (error) {
      const mensagem = error.response?.data?.mensagem || 'Erro ao alterar senha';
      erro.value = mensagem;
      throw new Error(mensagem);
    } finally {
      loading.value = false;
    }
  }

  return {
    usuario,
    loading,
    erro,
    token,
    isAutenticado,
    login,
    logout,
    carregarPerfil,
    alterarSenha
  };
}

// Uso em componente Vue
// <script setup>
// import { useAuth } from './composables/useAuth';

// const { usuario, isAutenticado, logout } = useAuth();
// </script>

// <template>
//   <div v-if="isAutenticado">
//     <p>Bem-vindo, {{ usuario.nome }}!</p>
//     <button @click="logout">Logout</button>
//   </div>
// </template>
```

---

## Testando com Artisan Tinker

```bash
# Entrar no tinker
php artisan tinker

# Criar usuário de teste
$usuario = \App\Models\User::factory()->create(['email_verified_at' => now()]);

# Gerar token
$token = $usuario->createToken('api-token')->plainTextToken;

# Usar em requisições
$response = \Illuminate\Support\Facades\Http::withToken($token)->get('http://localhost:8000/api/v1/me');
$response->json();
```

---

## Troubleshooting

### "Unauthorized" (401)
- Verifique se o token está incluído no header
- Verifique se o token não expirou (24 horas)
- Faça login novamente para obter um novo token

### "Email não verificado" (403)
- O usuário precisa verificar seu email
- Implemente um endpoint de verificação de email

### "Token expirado" na recuperação de senha
- O token é válido por 60 minutos apenas
- Solicite um novo token de recuperação

### CORS Error
- Configure CORS no `.env`:
```env
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,127.0.0.1
```

---

## Recomendações de Segurança

1. ✅ Sempre use HTTPS em produção
2. ✅ Armazene o token em localStorage ou cookies seguros
3. ✅ Implemente rate limiting em endpoints de login
4. ✅ Adicione 2FA (Two-Factor Authentication)
5. ✅ Revogue tokens antigos regularmente
6. ✅ Log todas as tentativas de login
7. ✅ Use senhas fortes (mínimo 8 caracteres com complexidade)

---

## Links Úteis

- [Laravel Sanctum Docs](https://laravel.com/docs/sanctum)
- [HTTP Authentication](https://laravel.com/docs/authentication)
- [API Tokens](https://laravel.com/docs/sanctum#api-token-authentication)
