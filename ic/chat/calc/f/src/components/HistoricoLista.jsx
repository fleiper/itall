export default function HistoricoLista({
  historico,
  reutilizar
}) {
  return (
    <div>
      <h3>Histórico</h3>

      {historico.map((item) => (
        <div
          key={item.id}
          onClick={() => reutilizar(item.expressao)}
          style={{ cursor: "pointer" }}
        >
          {item.expressao} = {item.resultado}
        </div>
      ))}
    </div>
  );
}