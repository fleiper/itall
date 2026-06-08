import React from 'react'

/**
 * Campo de formulário reutilizável com label acessível e exibição de erro.
 */
export default function InputField({
  id, label, type = 'text', value, onChange, erro, placeholder, autoComplete
}) {
  return (
    <div className="field-group">
      <label htmlFor={id}>{label}</label>
      <input
        id={id}
        type={type}
        value={value}
        onChange={onChange}
        placeholder={placeholder}
        autoComplete={autoComplete}
        aria-describedby={erro ? `${id}-erro` : undefined}
        aria-invalid={!!erro}
      />
      {erro && (
        <span id={`${id}-erro`} className="field-erro" role="alert">
          {erro}
        </span>
      )}
    </div>
  )
}
