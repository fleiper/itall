/**
 * Teclado — teclado numérico completo da calculadora.
 *
 * Props:
 *   onTecla(valor: string)  → chamado ao pressionar qualquer tecla
 *   onDel()                 → apaga último caractere
 *   onAc()                  → limpa expressão
 *   onCalcular()            → envia expressão para cálculo
 */
export default function Teclado({ onTecla, onDel, onAc, onCalcular }) {
  // ── Layout das teclas ───────────────────────────────────────────────────
  const linhas = [
    // Funções científicas
    [
      { label: 'sqrt', valor: 'sqrt(' },
      { label: 'log',  valor: 'log('  },
      { label: 'ln',   valor: 'ln('   },
      { label: 'xⁿ',  valor: 'pow('  },
    ],
    [
      { label: 'fat',   valor: 'fat(' },
      { label: 'n!',    valor: '!'    },
      { label: 'x²',   valor: '^2'   },
      { label: 'quad',  valor: 'quad('},
    ],
    // Operadores e parênteses
    [
      { label: '(',  valor: '(' },
      { label: ')',  valor: ')' },
      { label: ',',  valor: ',' },
      { label: '÷',  valor: '/' },
    ],
    // Dígitos e operadores básicos
    [
      { label: '7', valor: '7' },
      { label: '8', valor: '8' },
      { label: '9', valor: '9' },
      { label: '×', valor: '*' },
    ],
    [
      { label: '4', valor: '4' },
      { label: '5', valor: '5' },
      { label: '6', valor: '6' },
      { label: '−', valor: '-' },
    ],
    [
      { label: '1', valor: '1' },
      { label: '2', valor: '2' },
      { label: '3', valor: '3' },
      { label: '+', valor: '+' },
    ],
    [
      { label: '0',   valor: '0'  },
      { label: '.',   valor: '.'  },
      { label: 'DEL', valor: null, acao: 'del'      },
      { label: 'AC',  valor: null, acao: 'ac'       },
    ],
  ]

  function handleClick(tecla) {
    if (tecla.acao === 'del')      onDel()
    else if (tecla.acao === 'ac')  onAc()
    else                           onTecla(tecla.valor)
  }

  function classeExtra(tecla) {
    if (tecla.acao === 'ac')  return 'tecla-ac'
    if (tecla.acao === 'del') return 'tecla-del'
    if (['+', '−', '×', '÷'].includes(tecla.label)) return 'tecla-op'
    if (['sqrt','log','ln','xⁿ','fat','n!','x²','quad'].includes(tecla.label)) return 'tecla-fn'
    return ''
  }

  return (
    <div className="teclado">
      {linhas.map((linha, li) => (
        <div className="teclado-linha" key={li}>
          {linha.map((tecla) => (
            <button
              key={tecla.label}
              className={`tecla ${classeExtra(tecla)}`}
              onClick={() => handleClick(tecla)}
              title={tecla.label}
            >
              {tecla.label}
            </button>
          ))}
        </div>
      ))}

      {/* Botão calcular ocupa largura total */}
      <button className="tecla tecla-igual" onClick={onCalcular}>
        =
      </button>
    </div>
  )
}