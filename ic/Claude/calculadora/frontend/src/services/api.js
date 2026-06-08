import axios from 'axios'

// Base URL aponta para o proxy Vite → Laravel
const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  timeout: 10000,
})

/**
 * Envia expressão para a API e retorna o resultado.
 * @param {string} expression  Ex: "log(100) + sqrt(25) * 2"
 * @returns {Promise<{success: boolean, result?: number, error?: string}>}
 */
export async function calculate(expression) {
  const { data } = await api.post('/calculate', { expression })
  return data
}

/**
 * Resolve equação de segundo grau ax² + bx + c = 0
 * @param {number} a
 * @param {number} b
 * @param {number} c
 * @returns {Promise<object>}
 */
export async function solveQuadratic(a, b, c) {
  const { data } = await api.post('/quadratic', { a, b, c })
  return data
}

export default api