import React, { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { loginUsuario } from '../services/api'
import InputField from '../components/InputField'
import Alerta     from '../components/Alerta'
import './Auth.css'

export default function Login() {
  const navigate = useNavigate()

  const [form, setForm]         = useState({ email: '', senha: '' })
  const [errosCampo, setErros]  = useState({})
  const [alerta, setAlerta]     = useState({ tipo: '', msg: '' })
  const [carregando, setCarreg] = useState(false)

  const atualizar = (campo) => (e) =>
    setForm((f) => ({ ...f, [campo]: e.target.value }))

  const validar = () => {
    const e = {}
    if (!form.email.trim())                     e.email = 'E-mail é obrigatório.'
    else if (!/\S+@\S+\.\S+/.test(form.email)) e.email = 'E-mail inválido.'
    if (!form.senha)                            e.senha = 'Senha é obrigatória.'
    return e
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setAlerta({ tipo: '', msg: '' })

    const erros = validar()
    setErros(erros)
    if (Object.keys(erros).length) return

    setCarreg(true)
    try {
      const res = await loginUsuario(form)
      const { usuario } = res.data
      setAlerta({ tipo: 'sucesso', msg: `Bem-vindo(a), ${usuario.nome}!` })
      setTimeout(() => navigate('/dashboard'), 1200)
    } catch (err) {
      const data = err.response?.data
      if (data?.erros) {
        const apiErros = {}
        Object.entries(data.erros).forEach(([k, v]) => {
          apiErros[k] = Array.isArray(v) ? v[0] : v
        })
        setErros(apiErros)
      } else {
        setAlerta({ tipo: 'erro', msg: data?.mensagem || 'E-mail ou senha incorretos.' })
      }
    } finally {
      setCarreg(false)
    }
  }

  return (
    <div className="auth-shell">
      <div className="auth-card">

        <div className="auth-deco" aria-hidden="true">
          <span className="deco-label">login</span>
          <div className="deco-orb deco-orb--1" />
          <div className="deco-orb deco-orb--2" />
        </div>

        <div className="auth-form-side">
          <header className="auth-header">
            <p className="auth-tagline">Olá, de volta</p>
            <h1 className="auth-title">Entrar</h1>
          </header>

          <Alerta tipo={alerta.tipo} mensagem={alerta.msg} />

          <form onSubmit={handleSubmit} noValidate>
            <InputField
              id="email" label="E-mail" type="email" value={form.email}
              onChange={atualizar('email')} erro={errosCampo.email}
              placeholder="voce@email.com" autoComplete="email"
            />
            <InputField
              id="senha" label="Senha" type="password" value={form.senha}
              onChange={atualizar('senha')} erro={errosCampo.senha}
              placeholder="Sua senha" autoComplete="current-password"
            />

            <button type="submit" className="btn-primary" disabled={carregando}>
              {carregando ? 'Entrando...' : 'Entrar'}
            </button>
          </form>

          <p className="auth-switch">
            Não tem conta?{' '}
            <Link to="/cadastro">Criar conta</Link>
          </p>
        </div>
      </div>
    </div>
  )
}
