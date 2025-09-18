<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Cadastro de Projetos - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1); /* gradiente roxo suave */
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
  }

  .form-container {
    background: rgba(31, 41, 55, 0.85); /* fundo escuro translúcido */
    backdrop-filter: blur(20px);
    padding: 2.5rem 3rem;
    border-radius: 20px;
    width: 450px;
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
    font-size: 1.8rem;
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
  input[type="date"],
  select,
  textarea {
    padding: 1rem 1.25rem;
    border-radius: 12px;
    border: none;
    font-size: 1rem;
    background: #5a4fcf; /* fundo roxo escuro */
    color: #e0e7ff;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    resize: vertical;
  }

  input::placeholder,
  textarea::placeholder {
    color: #c4b5fd;
  }

  input:focus,
  select:focus,
  textarea:focus {
    outline: none;
    background: #7c6ff5;
    box-shadow: 0 0 10px #9f7aea;
  }

  select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;charset=US-ASCII,%3csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white'%3e%3cpath d='M4 6l4 4 4-4z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 12px;
    cursor: pointer;
  }

  button {
    margin-top: 1.5rem;
    padding: 1rem;
    border-radius: 12px;
    border: none;
    background: #7c3aed;
    font-weight: 700;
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
  function validarProjeto() {
    const nome = document.forms["cadProjeto"]["nome"].value.trim();
    const descricao = document.forms["cadProjeto"]["descricao"].value.trim();
    const status = document.forms["cadProjeto"]["status_projeto"].value;
    const prazo = document.forms["cadProjeto"]["prazo"].value;

    if (!nome || !descricao || !status || !prazo) {
      alert("Por favor, preencha todos os campos.");
      return false;
    }

    const hoje = new Date().toISOString().split('T')[0];
    if (prazo < hoje) {
      alert("O prazo não pode ser uma data passada.");
      return false;
    }

    return true;
  }
</script>
</head>
<body>
  <div class="form-container" role="main" aria-label="Formulário de cadastro de projetos">
    <h2>Cadastro de Projeto</h2>
    <form name="cadProjeto" method="POST" action="#" onsubmit="return validarProjeto()">
      <label for="nome">Nome do Projeto</label>
      <input type="text" id="nome" name="nome" placeholder="Nome do projeto" required />

      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" rows="4" placeholder="Descrição detalhada" required></textarea>

      <label for="status_projeto">Status do Projeto</label>
      <select id="status_projeto" name="status_projeto" required>
        <option value="" disabled selected>Selecione o status</option>
        <option value="planejamento">Planejamento</option>
        <option value="andamento">Em andamento</option>
        <option value="concluido">Concluído</option>
        <option value="cancelado">Cancelado</option>
      </select>

      <label for="prazo">Prazo</label>
      <input type="date" id="prazo" name="prazo" required />

      <button type="submit">Cadastrar</button>
    </form>
  </div>
</body>
</html>