/**
 * HistoricoLista — exibe o histórico de cálculos.
 *
 * Props:
 *   itens: Array<{id, expressao, resultado, criado_em}>
 *   onSelecionar(expressao: string) → reutiliza expressão no campo
 */
export default function HistoricoLista({ itens, onSelecionar }) {
  if (itens.length === 0) {
    return <p className="historico-vazio">Nenhum cálculo realizado ainda.</p>
  }

  return (
    <ul className="historico-lista">
      {itens.map((item) => (
        <li
          key={item.id}
          className="historico-item"
          onClick={() => onSelecionar(item.expressao)}
          title="Clique para reutilizar esta expressão"
        >
          <span className="historico-expressao">{item.expressao}</span>
          <span className="historico-resultado">{item.resultado}</span>
          <span className="historico-data">
            {new Date(item.criado_em).toLocaleTimeString('pt-BR')}
          </span>
        </li>
      ))}
    </ul>
  )
}