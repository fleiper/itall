import { useState, useEffect } from 'react'

/**
 * Hook simples de autenticação baseado em JWT no localStorage.
 * Em produção, prefira Context API ou Zustand para estado global.
 */
export function useAuth() {
  const [autenticado, setAutenticado] = useState(false)
  const [carregando, setCarregando]   = useState(true)

  useEffect(() => {
    const token = localStorage.getItem('jwt_token')
    setAutenticado(!!token)
    setCarregando(false)
  }, [])

  return { autenticado, carregando }
}
