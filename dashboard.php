<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; height: 100%;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1); /* gradiente roxo suave */
    color: #e0e7ff;
  }

  header {
    background: #7c3aed;
    color: white;
    padding: 1.5rem 2rem;
    font-weight: 600;
    font-size: 1.5rem;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.6);
    border-radius: 0 0 20px 20px;
  }

  main {
    padding: 2rem;
    max-width: 1200px;
    margin: 2rem auto;
    background: rgba(31, 41, 55, 0.85); /* fundo escuro translúcido */
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(107, 70, 193, 0.6);
  }

  h2 {
    margin-bottom: 1.5rem;
    font-weight: 600;
    color: #c4b5fd;
  }

  .cards {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
    gap: 1.5rem;
  }

  .card {
    background: #5a4fcf; /* roxo escuro */
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    color: #e0e7ff;
  }

  .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(124, 58, 237, 0.7);
  }

  .card h3 {
    margin-bottom: 0.5rem;
    color: #c4b5fd;
  }

  .card p {
    font-size: 1.1rem;
    color: #d6bcfa;
  }

  nav {
    margin-top: 2.5rem;
    text-align: center;
  }

  nav a {
    margin: 0 1rem;
    color: #c4b5fd;
    font-weight: 600;
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: 12px;
    background: rgba(124, 58, 237, 0.3);
    transition: background 0.3s ease, color 0.3s ease;
  }

  nav a:hover {
    color: #fff;
    background: #9333ea;
    text-decoration: none;
  }
</style>
</head>
<body>
  <header>Dashboard GestorPro</header>
  <main>
    <h2>Visão Geral</h2>
    <div class="cards" aria-label="Resumo do sistema">
      <div class="card" tabindex="0">
        <h3>Funcionários</h3>
        <p>25 cadastrados</p>
      </div>
      <div class="card" tabindex="0">
        <h3>Projetos</h3>
        <p>8 em andamento</p>
      </div>
      <div class="card" tabindex="0">
        <h3>Alocações</h3>
        <p>15 alocações ativas</p>
      </div>
    </div>

    <nav aria-label="Navegação principal">
      <a href="cad_funcionarios.php">Cadastrar Funcionário</a>
      <a href="cad_projeto.php">Cadastrar Projeto</a>
      <a href="alocacao.php">Alocar Funcionário</a>
      <a href="pesquisa.php">Pesquisar</a>
    </nav>
  </main>
</body>
</html>