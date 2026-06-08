import { useState, useCallback, useEffect } from 'react'
import { calculate } from '../services/api'
import styles from '../styles/Calculator.module.css'

// ─── Layout dos botões ─────────────────────────────────────────
const BUTTONS = [
  // Linha 1 — funções científicas
  { label: 'sin',   action: 'fn',  value: 'sin(',  wide: false, variant: 'fn' },
  { label: 'cos',   action: 'fn',  value: 'cos(',  wide: false, variant: 'fn' },
  { label: 'tan',   action: 'fn',  value: 'tan(',  wide: false, variant: 'fn' },
  { label: 'log',   action: 'fn',  value: 'log(',  wide: false, variant: 'fn' },
  { label: 'ln',    action: 'fn',  value: 'ln(',   wide: false, variant: 'fn' },

  // Linha 2
  { label: '√',     action: 'fn',  value: 'sqrt(', wide: false, variant: 'fn' },
  { label: 'x²',    action: 'fn',  value: '^2',    wide: false, variant: 'fn' },
  { label: 'xʸ',    action: 'fn',  value: '^',     wide: false, variant: 'fn' },
  { label: 'π',     action: 'fn',  value: 'PI',    wide: false, variant: 'fn' },
  { label: 'e',     action: 'fn',  value: 'e',     wide: false, variant: 'fn' },

  // Linha 3 — controle + núm
  { label: 'AC',    action: 'ac',  value: '',      wide: false, variant: 'danger' },
  { label: '(',     action: 'fn',  value: '(',     wide: false, variant: 'op' },
  { label: ')',     action: 'fn',  value: ')',     wide: false, variant: 'op' },
  { label: '%',     action: 'fn',  value: '%',     wide: false, variant: 'op' },
  { label: '÷',     action: 'fn',  value: '/',     wide: false, variant: 'op' },

  // Linha 4
  { label: '7',     action: 'num', value: '7',     wide: false, variant: 'num' },
  { label: '8',     action: 'num', value: '8',     wide: false, variant: 'num' },
  { label: '9',     action: 'num', value: '9',     wide: false, variant: 'num' },
  { label: '⌫',    action: 'del', value: '',      wide: false, variant: 'op' },
  { label: '×',     action: 'fn',  value: '*',     wide: false, variant: 'op' },

  // Linha 5
  { label: '4',     action: 'num', value: '4',     wide: false, variant: 'num' },
  { label: '5',     action: 'num', value: '5',     wide: false, variant: 'num' },
  { label: '6',     action: 'num', value: '6',     wide: false, variant: 'num' },
  { label: '+',     action: 'fn',  value: '+',     wide: false, variant: 'op' },
  { label: '−',     action: 'fn',  value: '-',     wide: false, variant: 'op' },

  // Linha 6
  { label: '1',     action: 'num', value: '1',     wide: false, variant: 'num' },
  { label: '2',     action: 'num', value: '2',     wide: false, variant: 'num' },
  { label: '3',     action: 'num', value: '3',     wide: false, variant: 'num' },
  { label: '.',     action: 'fn',  value: '.',     wide: false, variant: 'num' },
  { label: '=',     action: 'eq',  value: '',      wide: false, variant: 'eq' },

  // Linha 7
  { label: '0',     action: 'num', value: '0',     wide: true,  variant: 'num' },
  { label: 'abs',   action: 'fn',  value: 'abs(',  wide: false, variant: 'fn' },
  { label: 'ceil',  action: 'fn',  value: 'ceil(', wide: false, variant: 'fn' },
  { label: 'floor', action: 'fn',  value: 'floor(',wide: false, variant: 'fn' },
]

export default function Calculator() {
  const [expression, setExpression] = useState('')
  const [result, setResult]         = useState(null)
  const [error, setError]           = useState(null)
  const [loading, setLoading]       = useState(false)
  const [prevExpr, setPrevExpr]     = useState('')

  // ── Handlers ──────────────────────────────────────────────────

  const handleButton = useCallback(async (btn) => {
    switch (btn.action) {
      case 'ac':
        setExpression('')
        setResult(null)
        setError(null)
        setPrevExpr('')
        break

      case 'del':
        setExpression(prev => prev.slice(0, -1))
        setResult(null)
        setError(null)
        break

      case 'num':
      case 'fn':
        setExpression(prev => prev + btn.value)
        setResult(null)
        setError(null)
        break

      case 'eq':
        await handleCalculate()
        break
    }
  }, [expression]) // eslint-disable-line

  const handleCalculate = useCallback(async () => {
    if (!expression.trim()) return

    setLoading(true)
    setError(null)

    try {
      const data = await calculate(expression)

      if (data.success) {
        setPrevExpr(expression)
        setResult(data.result)
        // Coloca o resultado no campo para encadeamento
        setExpression(String(data.result))
      } else {
        setError(data.error || 'Erro desconhecido.')
      }
    } catch (err) {
      const msg = err.response?.data?.error || 'Erro ao conectar na API.'
      setError(msg)
    } finally {
      setLoading(false)
    }
  }, [expression])

  // ── Teclado físico ────────────────────────────────────────────
  useEffect(() => {
    const handler = (e) => {
      if (e.key === 'Enter') handleCalculate()
      if (e.key === 'Escape') {
        setExpression('')
        setResult(null)
        setError(null)
      }
    }
    window.addEventListener('keydown', handler)
    return () => window.removeEventListener('keydown', handler)
  }, [handleCalculate])

  // ── Render ────────────────────────────────────────────────────
  return (
    <div className={styles.wrapper}>
      {/* Display */}
      <div className={styles.display}>
        <div className={styles.prevExpr}>{prevExpr || '\u00A0'}</div>

        <input
          className={styles.expressionInput}
          value={expression}
          onChange={(e) => {
            setExpression(e.target.value)
            setResult(null)
            setError(null)
          }}
          placeholder="Digite ou use o teclado..."
          spellCheck={false}
          autoComplete="off"
        />

        <div className={styles.resultRow}>
          {loading && <span className={styles.loading}>calculando…</span>}
          {!loading && error && <span className={styles.error}>{error}</span>}
          {!loading && !error && result !== null && (
            <span className={styles.result}>{result}</span>
          )}
        </div>
      </div>

      {/* Teclado */}
      <div className={styles.keypad}>
        {BUTTONS.map((btn, idx) => (
          <button
            key={idx}
            className={`${styles.btn} ${styles[btn.variant]} ${btn.wide ? styles.wide : ''}`}
            onClick={() => handleButton(btn)}
            aria-label={btn.label}
          >
            {btn.label}
          </button>
        ))}
      </div>

      <p className={styles.hint}>
        Dica: use o teclado físico · <kbd>Enter</kbd> para calcular · <kbd>Esc</kbd> para limpar
      </p>
    </div>
  )
}
