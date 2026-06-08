import React, { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { cadastrarUsuario } from '../services/api'
import InputField from '../components/InputField'
import Alerta     from '../components/Alerta'
import './Auth.css'

export default function Cadastro() {
  const navigate = useNavigate()

  const [form, setForm]           = useState({ nome: '', email: '', senha: '' })
  const [errosCampo, setErros]    = useState({})
  const [alerta, setAlerta]       = useState({ tipo: '', msg: '' })
  const [carregando, setCarreg]   = useState(false)

  const atualizar = (campo) => (e) =>
    setForm((f) => ({ ...f, [campo]: e.target.value }))

  const validar = () => {
    const e = {}
    if (!form.nome.trim())                      e.nome  = 'Nome é obrigatório.'
    if (!form.email.trim())                     e.email = 'E-mail é obrigatório.'
    else if (!/\S+@\S+\.\S+/.test(form.email)) e.email = 'E-mail inválido.'
    if (!form.senha)                            e.senha = 'Senha é obrigatória.'
    else if (form.senha.length < 6)             e.senha = 'Mínimo de 6 caracteres.'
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
      await cadastrarUsuario(form)
      setAlerta({ tipo: 'sucesso', msg: 'Conta criada! Redirecionando para o login...' })
      setTimeout(() => navigate('/login'), 1800)
    } catch (err) {
      const data = err.response?.data
      if (data?.erros) {
        const apiErros = {}
        Object.entries(data.erros).forEach(([k, v]) => {
          apiErros[k] = Array.isArray(v) ? v[0] : v
        })
        setErros(apiErros)
      } else {
        setAlerta({ tipo: 'erro', msg: data?.mensagem || 'Erro ao cadastrar. Tente novamente.' })
      }
    } finally {
      setCarreg(false)
    }
  }

  return (
    <div className="auth-shell">
      <div className="auth-card">

        {/* Decoração lateral */}
        <div className="auth-deco" aria-hidden="true">
          <span className="deco-label">cadastro</span>
          <div className="deco-orb deco-orb--1" />
          <div className="deco-orb deco-orb--2" />
        </div>

        {/* Formulário */}
        <div className="auth-form-side">
          <header className="auth-header">
            <p className="auth-tagline">Bem-vindo(a)</p>
            <h1 className="auth-title">Criar conta</h1>
          </header>

          <Alerta tipo={alerta.tipo} mensagem={alerta.msg} />

          <form onSubmit={handleSubmit} noValidate>
            <InputField
              id="nome" label="Nome completo" value={form.nome}
              onChange={atualizar('nome')} erro={errosCampo.nome}
              placeholder="Seu nome" autoComplete="name"
            />
            <InputField
              id="email" label="E-mail" type="email" value={form.email}
              onChange={atualizar('email')} erro={errosCampo.email}
              placeholder="voce@email.com" autoComplete="email"
            />
            <InputField
              id="senha" label="Senha" type="password" value={form.senha}
              onChange={atualizar('senha')} erro={errosCampo.senha}
              placeholder="Mínimo 6 caracteres" autoComplete="new-password"
            />

            <button type="submit" className="btn-primary" disabled={carregando}>
              {carregando ? 'Cadastrando...' : 'Criar conta'}
            </button>
          </form>

          <p className="auth-switch">
            Já tem conta?{' '}
            <Link to="/login">Entrar</Link>
          </p>
        </div>
      </div>
    </div>
  )
}
