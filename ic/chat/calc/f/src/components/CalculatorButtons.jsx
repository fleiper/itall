export default function CalculatorButtons({
  adicionar
}) {

  const botoes = [
    "7","8","9","/",
    "4","5","6","*",
    "1","2","3","-",
    "0",".","+",
    "sqrt(","log(","ln(",
    "pow(","fat(","^"
  ];

  return (
    <div>
      {botoes.map((botao) => (
        <button
          key={botao}
          onClick={() => adicionar(botao)}
        >
          {botao}
        </button>
      ))}
    </div>
  );
}