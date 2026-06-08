import { useState, useEffect, useCallback } from 'react'
import Teclado from '../components/Teclado'
import HistoricoLista from '../components/HistoricoLista'
import { calcular, buscarHistorico } from '../services/calculadoraApi'

/**
 * CalculadoraPage — tela principal da calculadora científica.
 *
 * Estado:
 *   expressao  → conteúdo editável do campo de entrada
 *   resultado  → último resultado exibido
 *   erro       → mensagem de erro (ou null)
 *   historico  → lista de cálculos anteriores
 *   carregando → indica requisição em andamento
 */
export default function CalculadoraPage() {
  const [expressao,  setExpressao]  = useState('')
  const [resultado,  setResultado]  = useState(null)
  const [erro,       setErro]       = useState(null)
  const [historico,  setHistorico]  = useState([])
  const [carregando, setCarregando] = useState(false)

  // ── Carrega histórico ao montar ─────────────────────────────────────────
  useEffect(() => {
    carregarHistorico()
  }, [])

  async function carregarHistorico() {
    try {
      const dados = await buscarHistorico()
      setHistorico(dados)
    } catch {
      // histórico indisponível não impede uso da calculadora
    }
  }

  // ── Handlers do teclado ─────────────────────────────────────────────────
  const handleTecla = useCallback((valor) => {
    setExpressao((prev) => prev + valor)
    setErro(null)
  }, [])

  const handleDel = useCallback(() => {
    setExpressao((prev) => prev.slice(0, -1))
  }, [])

  const handleAc = useCallback(() => {
    setExpressao('')
    setResultado(null)
    setErro(null)
  }, [])

  const handleCalcular = useCallback(async () => {
    if (!expressao.trim()) {
      setErro('Digite uma expressão antes de calcular.')
      return
    }

    setCarregando(true)
    setErro(null)
    setResultado(null)

    try {
      const dados = await calcular(expressao)
      setResultado(dados.resultado)
      await carregarHistorico()
    } catch (e) {
      const mensagem =
        e?.response?.data?.erro ?? 'Erro ao conectar com o servidor.'
      setErro(mensagem)
    } finally {
      setCarregando(false)
    }
  }, [expressao])

  // ── Reutiliza expressão do histórico ────────────────────────────────────
  function handleSelecionar(expr) {
    setExpressao(expr)
    setResultado(null)
    setErro(null)
  }

  // ── Permite digitar no campo diretamente ─────────────────────────────────
  function handleCampoChange(e) {
    setExpressao(e.target.value)
    setErro(null)
  }

  // ── Enter no campo dispara cálculo ──────────────────────────────────────
  function handleCampoKeyDown(e) {
    if (e.key === 'Enter') handleCalcular()
  }

  // ── Render ───────────────────────────────────────────────────────────────
  return (
    <div className="pagina">
      <header className="cabecalho">
        <h1 className="titulo">Calculadora Científica</h1>
        <p className="subtitulo">Laravel · React · SQLite</p>
      </header>

      <main className="conteudo">
        {/* ── Painel da calculadora ── */}
        <section className="painel-calc">
          {/* Display */}
          <div className="display">
            <input
              className="display-input"
              type="text"
              value={expressao}
              onChange={handleCampoChange}
              onKeyDown={handleCampoKeyDown}
              placeholder="Digite ou use o teclado…"
              aria-label="Expressão matemática"
            />

            {resultado !== null && (
              <div className="display-resultado">
                <span className="display-igual">=</span>
                <span className="display-valor">{resultado}</span>
              </div>
            )}

            {erro && (
              <div className="display-erro" role="alert">
                {erro}
              </div>
            )}
          </div>

          {/* Teclado */}
          <Teclado
            onTecla={handleTecla}
            onDel={handleDel}
            onAc={handleAc}
            onCalcular={handleCalcular}
          />

          {carregando && <p className="carregando">Calculando…</p>}
        </section>

        {/* ── Painel do histórico ── */}
        <section className="painel-historico">
          <h2 className="historico-titulo">Histórico</h2>
          <HistoricoLista
            itens={historico}
            onSelecionar={handleSelecionar}
          />
        </section>
      </main>
    </div>
  )
}