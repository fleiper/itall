export default function Display({ expressao, resultado }) {
  return (
    <div>
      <input value={expressao} readOnly />
      <h2>{resultado}</h2>
    </div>
  );
}