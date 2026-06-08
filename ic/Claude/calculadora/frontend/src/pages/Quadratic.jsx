import { useState } from 'react'
import { solveQuadratic } from '../services/api'
import styles from '../styles/Quadratic.module.css'

export default function Quadratic() {
  const [a, setA] = useState('')
  const [b, setB] = useState('')
  const [c, setC] = useState('')
  const [result, setResult] = useState(null)
  const [error, setError]   = useState(null)
  const [loading, setLoading] = useState(false)

  const handleSolve = async () => {
    if (a === '' || b === '' || c === '') {
      setError('Preencha os coeficientes a, b e c.')
      return
    }

    setLoading(true)
    setError(null)
    setResult(null)

    try {
      const data = await solveQuadratic(Number(a), Number(b), Number(c))

      if (data.success) {
        setResult(data)
      } else {
        setError(data.error || 'Erro ao resolver.')
      }
    } catch (err) {
      setError(err.response?.data?.error || 'Erro ao conectar na API.')
    } finally {
      setLoading(false)
    }
  }

  const handleReset = () => {
    setA('')
    setB('')
    setC('')
    setResult(null)
    setError(null)
  }

  const rootLabel = {
    two_real: 'Duas raízes reais distintas',
    one_real:  'Raiz dupla (única raiz real)',
    complex:   'Raízes complexas (sem raízes reais)',
  }

  return (
    <div className={styles.wrapper}>
      <div className={styles.card}>
        <h2 className={styles.title}>Equação do 2º Grau</h2>
        <p className={styles.formula}>ax² + bx + c = 0</p>

        <div className={styles.coefficients}>
          <div className={styles.field}>
            <label htmlFor="coef-a">a</label>
            <input
              id="coef-a"
              type="number"
              value={a}
              onChange={(e) => { setA(e.target.value); setResult(null); setError(null) }}
              placeholder="ex: 1"
              step="any"
            />
          </div>
          <div className={styles.field}>
            <label htmlFor="coef-b">b</label>
            <input
              id="coef-b"
              type="number"
              value={b}
              onChange={(e) => { setB(e.target.value); setResult(null); setError(null) }}
              placeholder="ex: -5"
              step="any"
            />
          </div>
          <div className={styles.field}>
            <label htmlFor="coef-c">c</label>
            <input
              id="coef-c"
              type="number"
              value={c}
              onChange={(e) => { setC(e.target.value); setResult(null); setError(null) }}
              placeholder="ex: 6"
              step="any"
            />
          </div>
        </div>

        <div className={styles.actions}>
          <button className={styles.btnSolve} onClick={handleSolve} disabled={loading}>
            {loading ? 'Resolvendo…' : 'Resolver →'}
          </button>
          <button className={styles.btnReset} onClick={handleReset}>
            AC
          </button>
        </div>

        {error && (
          <div className={styles.error}>
            <span>⚠</span> {error}
          </div>
        )}

        {result && (
          <div className={styles.resultCard}>
            <div className={styles.resultExpr}>{result.expression}</div>

            <div className={styles.discriminant}>
              Δ = b² − 4ac = <strong>{result.discriminant}</strong>
            </div>

            <div className={`${styles.rootBadge} ${styles[result.roots]}`}>
              {rootLabel[result.roots]}
            </div>

            <div className={styles.roots}>
              <div className={styles.root}>
                <span className={styles.rootLabel}>x₁</span>
                <span className={styles.rootValue}>{result.x1}</span>
              </div>
              {result.roots !== 'one_real' && (
                <div className={styles.root}>
                  <span className={styles.rootLabel}>x₂</span>
                  <span className={styles.rootValue}>{result.x2}</span>
                </div>
              )}
            </div>
          </div>
        )}
      </div>
    </div>
  )
}
