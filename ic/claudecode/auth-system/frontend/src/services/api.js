import axios from 'axios'

const api = axios.create({
  baseURL: '/api',          // Vite proxy redireciona para Laravel
  headers: {
    'Content-Type': 'application/json',
    'Accept':       'application/json',
  },
})

// Injeta token JWT em todas as requisições autenticadas
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('jwt_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Trata respostas de erro globalmente
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('jwt_token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

// ── Funções de serviço ───────────────────────────────────

/** Cadastra um novo usuário */
export const cadastrarUsuario = (dados) =>
  api.post('/usuarios', dados)

/** Autentica e armazena o token */
export const loginUsuario = async (dados) => {
  const resposta = await api.post('/auth/login', dados)
  const { token } = resposta.data
  localStorage.setItem('jwt_token', token)
  return resposta
}

/** Remove o token e faz logout */
export const logoutUsuario = async () => {
  try { await api.post('/auth/logout') } catch {}
  localStorage.removeItem('jwt_token')
}

export default api
