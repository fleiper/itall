import { useState } from 'react'
import reactLogo from './assets/react.svg'
import viteLogo from './assets/vite.svg'
import heroImg from './assets/hero.png'
import './App.css'
import Quadratic from './pages/Quadratic'
import Calculator from './pages/Calculator'

function App() {
  const [count, setCount] = useState(0)

  return (
    <>
  <Calculator />
       <Quadratic />
        </>
  )
}

export default App
