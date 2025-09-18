<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Cadastro de Funcionários - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1); /* gradiente roxo suave */
    display: flex;
    justify-content: center;
    align-items: center;
    color: #e0e7ff;
  }

  .form-container {
    background: rgba(31, 41, 55, 0.85); /* fundo escuro translúcido */
    backdrop-filter: blur(20px);
    padding: 2.5rem 3rem;
    border-radius: 20px;
    width: 400px;
    box-shadow: 0 12px 40px rgba(107, 70, 193, 0.6);
    animation: fadeInUp 0.8s ease forwards;
  }

  @keyframes fadeInUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
  }

  h2 {
    text-align: center;
    margin-bottom: 2rem;
    font-weight: 600;
    color: #c4b5fd;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  label {
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: #a78bfa;
  }

  input[type="text"],
  input[type="email"],
  input[type="number"] {
    padding: 0.9rem 1rem;
    border-radius: 12px;
    border: none;
    font-size: 1rem;
    background: #5a4fcf; /* fundo roxo escuro */
    color: #e0e7ff;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }

  input::placeholder {
    color: #c4b5fd;
  }

  input:focus {
    outline: none;
    background: #7c6ff5;
    box-shadow: 0 0 10px #9f7aea;
  }

  button {
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 12px;
    border: none;
    background: #7c3aed;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    color: white;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.5);
    transition: background 0.3s ease, box-shadow 0.3s ease;
  }

  button:hover {
    background: #9333ea;
    box-shadow: 0 12px 30px rgba(147, 51, 234, 0.7);
  }
</style>
<script>
  function validarFormulario() {
    const nome = document.forms["cadFuncionario"]["nome"].value.trim();
    const cargo = document.forms["cadFuncionario"]["cargo"].value.trim();
    const salario = document.forms["cadFuncionario"]["salario"].value.trim();
    const email = document.forms["cadFuncionario"]["email"].value.trim();

    if (!nome || !cargo || !salario || !email) {
      alert("Por favor, preencha todos os campos.");
      return false;
    }

    if (isNaN(salario) || Number(salario) <= 0) {
      alert("Salário deve ser um número positivo.");
      return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      alert("Email inválido.");
      return false;
    }

    return true;
  }
</script>
</head>
<body>
  <div class="form-container" role="main" aria-label="Formulário de cadastro de funcionários">
    <h2>Cadastro de Funcionário</h2>
    <form name="cadFuncionario" method="POST" action="#" onsubmit="return validarFormulario()">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" placeholder="Nome completo" required />

      <label for="cargo">Cargo</label>
      <input type="text" id="cargo" name="cargo" placeholder="Cargo" required />

      <label for="salario">Salário</label>
      <input type="number" id="salario" name="salario" placeholder="Salário mensal" step="0.01" min="0" required />

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Email" required />

      <button type="submit">Cadastrar</button>
    </form>
  </div>
</body>
</html>