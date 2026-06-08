import { useState } from "react";
import { Link,useNavigate }
from "react-router-dom";

import api from "../services/api";

export default function Register(){

  const navigate = useNavigate();

  const [nome,setNome] =
  useState("");

  const [email,setEmail] =
  useState("");

  const [password,setPassword] =
  useState("");

  const [success,setSuccess] =
  useState("");

  const [error,setError] =
  useState("");

  async function cadastrar(){

    try{

      setError("");

      await api.post("/register",{
        nome,
        email,
        password
      });

      setSuccess(
        "Usuário criado com sucesso"
      );

      setTimeout(()=>{
        navigate("/");
      },1500);

    }catch(error){

      setError(
        error.response?.data?.message ||
        "Erro ao cadastrar"
      );
    }
  }

  return(

    <div className="container">

      <div className="card">

        <h2>Cadastro</h2>

        {success &&
          <p className="success">
            {success}
          </p>
        }

        {error &&
          <p className="error">
            {error}
          </p>
        }

        <input
          placeholder="Nome"
          value={nome}
          onChange={(e)=>
            setNome(e.target.value)
          }
        />

        <input
          placeholder="Email"
          value={email}
          onChange={(e)=>
            setEmail(e.target.value)
          }
        />

        <input
          type="password"
          placeholder="Senha"
          value={password}
          onChange={(e)=>
            setPassword(e.target.value)
          }
        />

        <button
          onClick={cadastrar}
        >
          Cadastrar
        </button>

        <br/>

        <Link to="/">
          Voltar para Login
        </Link>

      </div>

    </div>
  );
}