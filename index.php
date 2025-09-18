<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Início - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; height: 100%;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1); /* gradiente roxo suave */
    color: #e0e7ff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
  }

  h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    animation: fadeInDown 1s ease forwards;
    color: #c4b5fd;
    text-shadow: 0 0 8px rgba(124, 58, 237, 0.7);
  }

  p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    animation: fadeInDown 1.2s ease forwards;
    color: #d6bcfa;
  }

  a.button {
    background: #7c3aed;
    padding: 1rem 2rem;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    font-size: 1.1rem;
    box-shadow: 0 8px 15px rgba(124, 58, 237, 0.5);
    transition: background 0.3s ease, box-shadow 0.3s ease;
    animation: fadeInUp 1.4s ease forwards;
  }

  a.button:hover {
    background: #9333ea;
    box-shadow: 0 12px 25px rgba(147, 51, 234, 0.7);
  }

  @keyframes fadeInDown {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  @keyframes fadeInUp {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }
</style>
</head>
<body>
  <h1>Bem-vindo ao GestorPro</h1>
  <p>Gerencie seus funcionários, projetos e alocações com facilidade e eficiência.</p>
  <a href="dashboard.php" class="button" aria-label="Ir para o dashboard">Ir para Dashboard</a>
</body>
</html>