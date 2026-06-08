import axios from 'axios'

/**
 * Instância axios configurada para a API Laravel.
 * Toda comunicação HTTP passa por aqui — nunca direto nos componentes.
 */
const api = axios.create({
  baseURL: 'http://localhost:8001/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

/**
 * Envia a expressão para avaliação.
 *
 * @param {string} expressao  Expressão a calcular
 * @returns {Promise<{expressao: string, resultado: string, criado_em: string}>}
 */
export async function calcular(expressao) {
  const { data } = await api.post('/calcular', { expressao })
  return data
}

/**
 * Busca o histórico completo de cálculos.
 *
 * @returns {Promise<Array<{id: number, expressao: string, resultado: string, criado_em: string}>>}
 */
export async function buscarHistorico() {
  const { data } = await api.get('/historico')
  return data
}