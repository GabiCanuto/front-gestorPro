<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Pesquisa - GestorPro</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4c51bf, #6b46c1);
    color: #e0e7ff;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem;
  }

  h2 {
    margin-bottom: 1.5rem;
    font-weight: 600;
    color: #c4b5fd;
  }

  .search-container {
    width: 100%;
    max-width: 700px;
    min-height: 400px;
    background: rgba(31, 41, 55, 0.85);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem 2.5rem;
    box-shadow: 0 12px 40px rgba(107, 70, 193, 0.6);
    display: flex;
    gap: 2rem;
  }

  .search-section {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  input[type="text"] {
    width: 100%;
    padding: 1rem;
    border-radius: 12px;
    border: none;
    font-size: 1rem;
    background: #5a4fcf;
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

  .results {
    margin-top: 1.5rem;
    flex: 1;
    overflow-y: auto;
  }

  .result-group {
    margin-bottom: 1.5rem;
  }

  .result-group h3 {
    border-bottom: 2px solid #7c3aed;
    padding-bottom: 0.25rem;
    margin-bottom: 0.75rem;
    color: #c4b5fd;
    font-weight: 600;
  }

  ul {
    list-style: none;
    padding-left: 0;
  }

  li {
    background: rgba(124, 58, 237, 0.15);
    margin-bottom: 0.5rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    transition: background 0.3s ease;
    color: #e0e7ff;
    cursor: pointer;
  }

  li:hover {
    background: rgba(124, 58, 237, 0.3);
  }

  /* Painel de detalhes */
  .detail-panel {
    flex: 1;
    background: rgba(92, 71, 255, 0.15);
    border-radius: 20px;
    padding: 1.5rem;
    color: #e0e7ff;
    box-shadow: 0 8px 30px rgba(92, 71, 255, 0.5);
    display: none;
    flex-direction: column;
  }

  .detail-panel.active {
    display: flex;
  }

  .detail-panel h3 {
    margin-top: 0;
    margin-bottom: 1rem;
    color: #c4b5fd;
  }

  .detail-panel p {
    margin-bottom: 0.5rem;
  }

  .close-btn {
    align-self: flex-end;
    background: transparent;
    border: none;
    color: #c4b5fd;
    font-size: 1.5rem;
    cursor: pointer;
    margin-bottom: 1rem;
  }

  .close-btn:hover {
    color: #fff;
  }
</style>
</head>
<body>
  <h2>Pesquisar Funcionários e Projetos</h2>
  <div class="search-container" role="search" aria-label="Pesquisar funcionários e projetos">
    <div class="search-section">
      <input type="text" id="searchInput" placeholder="Digite o nome para pesquisar..." aria-label="Campo de pesquisa" oninput="pesquisar()" />
      <div class="results" aria-live="polite" aria-atomic="true">
        <div class="result-group">
          <h3>Funcionários</h3>
          <ul id="funcResults">
            <li>Nenhum funcionário encontrado.</li>
          </ul>
        </div>
        <div class="result-group">
          <h3>Projetos</h3>
          <ul id="projResults">
            <li>Nenhum projeto encontrado.</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="detail-panel" id="detailPanel" aria-live="polite" aria-atomic="true" aria-label="Detalhes do item selecionado">
      <button class="close-btn" aria-label="Fechar detalhes" onclick="fecharDetalhes()">×</button>
      <h3 id="detailTitle"></h3>
      <div id="detailContent"></div>
    </div>
  </div>

<script>
  const funcionarios = [
    { id: 1, nome: "Ana Silva", cargo: "Analista", email: "ana@exemplo.com", telefone: "(11) 99999-1111", departamento: "Financeiro" },
    { id: 2, nome: "Carlos Souza", cargo: "Desenvolvedor", email: "carlos@exemplo.com", telefone: "(11) 98888-2222", departamento: "TI" },
    { id: 3, nome: "Mariana Lima", cargo: "Designer", email: "mariana@exemplo.com", telefone: "(11) 97777-3333", departamento: "Marketing" },
    { id: 4, nome: "João Pereira", cargo: "Gerente", email: "joao@exemplo.com", telefone: "(11) 96666-4444", departamento: "Operações" }
  ];

  const projetos = [
    { id: 1, nome: "Projeto Alpha", descricao: "Projeto de desenvolvimento Alpha", status: "Em andamento", prazo: "2025-12-31", gerente: "João Pereira" },
    { id: 2, nome: "Projeto Beta", descricao: "Projeto Beta para marketing", status: "Planejamento", prazo: "2025-09-30", gerente: "Mariana Lima" },
    { id: 3, nome: "Projeto Gama", descricao: "Projeto Gama finalizado", status: "Concluído", prazo: "2024-06-15", gerente: "Carlos Souza" }
  ];

  function pesquisar() {
    const termo = document.getElementById('searchInput').value.toLowerCase();
    const funcResults = funcionarios.filter(f => f.nome.toLowerCase().includes(termo));
    const projResults = projetos.filter(p => p.nome.toLowerCase().includes(termo));

    const funcList = document.getElementById('funcResults');
    const projList = document.getElementById('projResults');

    funcList.innerHTML = '';
    projList.innerHTML = '';

    if (funcResults.length === 0) {
      funcList.innerHTML = '<li>Nenhum funcionário encontrado.</li>';
    } else {
      funcResults.forEach(f => {
        const li = document.createElement('li');
        li.textContent = `${f.nome} - ${f.cargo} - ${f.email}`;
        li.tabIndex = 0;
        li.setAttribute('role', 'button');
        li.onclick = () => mostrarDetalhes('funcionario', f.id);
        li.onkeypress = (e) => { if(e.key === 'Enter') mostrarDetalhes('funcionario', f.id); };
        funcList.appendChild(li);
      });
    }

    if (projResults.length === 0) {
      projList.innerHTML = '<li>Nenhum projeto encontrado.</li>';
    } else {
      projResults.forEach(p => {
        const li = document.createElement('li');
        li.textContent = `${p.nome} - ${p.status} - ${p.descricao}`;
        li.tabIndex = 0;
        li.setAttribute('role', 'button');
        li.onclick = () => mostrarDetalhes('projeto', p.id);
        li.onkeypress = (e) => { if(e.key === 'Enter') mostrarDetalhes('projeto', p.id); };
        projList.appendChild(li);
      });
    }
  }

  function mostrarDetalhes(tipo, id) {
    const panel = document.getElementById('detailPanel');
    const title = document.getElementById('detailTitle');
    const content = document.getElementById('detailContent');

    if (tipo === 'funcionario') {
      const f = funcionarios.find(x => x.id === id);
      title.textContent = `Funcionário: ${f.nome}`;
      content.innerHTML = `
        <p><strong>Cargo:</strong> ${f.cargo}</p>
        <p><strong>Email:</strong> ${f.email}</p>
        <p><strong>Telefone:</strong> ${f.telefone}</p>
        <p><strong>Departamento:</strong> ${f.departamento}</p>
      `;
    } else if (tipo === 'projeto') {
      const p = projetos.find(x => x.id === id);
      title.textContent = `Projeto: ${p.nome}`;
      content.innerHTML = `
        <p><strong>Status:</strong> ${p.status}</p>
        <p><strong>Descrição:</strong> ${p.descricao}</p>
        <p><strong>Prazo:</strong> ${p.prazo}</p>
        <p><strong>Gerente:</strong> ${p.gerente}</p>
      `;
    }

    panel.classList.add('active');
  }

  function fecharDetalhes() {
    const panel = document.getElementById('detailPanel');
    panel.classList.remove('active');
  }

  // Inicializa com lista vazia
  window.onload = () => {
    pesquisar();
  };
</script>
</body>
</html>