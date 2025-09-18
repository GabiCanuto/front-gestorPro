<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Alocação de Funcionário - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
  }

  .form-container {
    background: rgba(31, 41, 55, 0.85);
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
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  label {
    font-weight: 600;
    margin-bottom: 0.25rem;
  }

  select {
    padding: 0.9rem 1rem;
    border-radius: 12px;
    border: none;
    font-size: 1rem;
    background: #5a4fcf;
    color: #e0e7ff;
    transition: background-color 0.3s ease;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;charset=US-ASCII,%3csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white'%3e%3cpath d='M4 6l4 4 4-4z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 12px;
    cursor: pointer;
  }

  select:focus {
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
    transition: background 0.3s ease;
  }

  button:hover {
    background: #9333ea;
  }
</style>
<script>
  // Simulação dos dados do banco
  const funcionarios = [
    { id: 1, nome: "Ana Silva" },
    { id: 2, nome: "Carlos Souza" },
    { id: 3, nome: "Mariana Lima" },
    { id: 4, nome: "João Pereira" }
  ];

  const projetos = [
    { id: 1, nome: "Projeto Alpha" },
    { id: 2, nome: "Projeto Beta" },
    { id: 3, nome: "Projeto Gama" }
  ];

  function popularSelects() {
    const selectFuncionario = document.getElementById('funcionario');
    const selectProjeto = document.getElementById('projeto');

    funcionarios.forEach(f => {
      const option = document.createElement('option');
      option.value = f.id;
      option.textContent = f.nome;
      selectFuncionario.appendChild(option);
    });

    projetos.forEach(p => {
      const option = document.createElement('option');
      option.value = p.id;
      option.textContent = p.nome;
      selectProjeto.appendChild(option);
    });
  }

  function validarAlocacao() {
    const funcionario = document.forms["formAlocacao"]["funcionario"].value;
    const projeto = document.forms["formAlocacao"]["projeto"].value;

    if (!funcionario || !projeto) {
      alert("Por favor, selecione funcionário e projeto.");
      return false;
    }
    return true;
  }

  window.onload = popularSelects;
</script>
</head>
<body>
  <div class="form-container" role="main" aria-label="Formulário de alocação de funcionário a projeto">
    <h2>Alocar Funcionário a Projeto</h2>
    <form name="formAlocacao" method="POST" action="#" onsubmit="return validarAlocacao()">
      <label for="funcionario">Funcionário</label>
      <select id="funcionario" name="funcionario" required>
        <option value="" disabled selected>Selecione o funcionário</option>
      </select>

      <label for="projeto">Projeto</label>
      <select id="projeto" name="projeto" required>
        <option value="" disabled selected>Selecione o projeto</option>
      </select>

      <button type="submit">Alocar</button>
    </form>
  </div>
</body>
</html>