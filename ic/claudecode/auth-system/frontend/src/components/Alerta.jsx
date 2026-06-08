import React from 'react'

/**
 * Componente de alerta de erro ou sucesso.
 */
export default function Alerta({ tipo = 'erro', mensagem }) {
  if (!mensagem) return null
  return (
    <div className={`alerta alerta--${tipo}`} role="alert" aria-live="polite">
      {mensagem}
    </div>
  )
}
