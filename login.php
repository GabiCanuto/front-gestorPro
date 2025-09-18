<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    margin: 0; padding: 0; box-sizing: border-box;
  }

  body, html {
    height: 100%;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1); /* gradiente roxo suave */
    display: flex;
    justify-content: center;
    align-items: center;
    color: #e0e7ff;
  }

  .login-container {
    background: rgba(31, 41, 55, 0.85); /* fundo escuro translúcido */
    backdrop-filter: blur(20px);
    padding: 3rem 2.5rem;
    border-radius: 20px;
    width: 350px;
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
    letter-spacing: 1.2px;
    color: #c4b5fd;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  input[type="email"],
  input[type="password"] {
    padding: 1rem;
    border-radius: 12px;
    border: none;
    font-size: 1rem;
    background: #5a4fcf; /* fundo roxo escuro */
    color: #e0e7ff;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }

  input[type="email"]::placeholder,
  input[type="password"]::placeholder {
    color: #c4b5fd;
  }

  input[type="email"]:focus,
  input[type="password"]:focus {
    outline: none;
    background: #7c6ff5;
    box-shadow: 0 0 10px #9f7aea;
  }

  button {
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

  .footer-text {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.9rem;
    color: #a78bfa;
  }

  .footer-text a {
    color: #c4b5fd;
    text-decoration: none;
    font-weight: 600;
  }

  .footer-text a:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>
  <div class="login-container" role="main" aria-label="Tela de login GestorPro">
    <h2>Login GestorPro</h2>
    <form id="loginForm" method="POST" action="#">
      <input type="email" name="email" placeholder="Email" required aria-label="Email" />
      <input type="password" name="senha" placeholder="Senha" required aria-label="Senha" />
      <button type="submit">Entrar</button>
    </form>
    <p class="footer-text">Não tem conta? <a href="cad_funcionarios.php">Cadastre-se</a></p>
  </div>
</body>
</html>