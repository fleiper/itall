import { useState } from "react";
import api from "../services/api";

export default function Login(){

 const [email,setEmail] = useState("");
 const [password,setPassword] = useState("");

 async function entrar(){

   const response = await api.post("/login",{
      email,
      password
   });

   localStorage.setItem(
      "token",
      response.data.token
   );
 }

 return (
  <>
   <input
    placeholder="Email"
    onChange={(e)=>setEmail(e.target.value)}
   />

   <input
    type="password"
    placeholder="Senha"
    onChange={(e)=>setPassword(e.target.value)}
   />

   <button onClick={entrar}>
      Entrar
   </button>
  </>
 );
}