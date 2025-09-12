<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Adolescencia</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #dfe9f3, #ffffff);
      color: #333;
    }

    header {
      background: #1e90ff;
      color: #fff;
      padding: 25px;
      text-align: center;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
    }

    header h1 {
      margin: 0;
      font-size: 2.8rem;
      letter-spacing: 2px;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
    }

    .card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.15);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
    }

    .card img {
      width: 120px;
      height: 120px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .card h2 {
      margin: 10px 0;
      color: #1e90ff;
    }

    .card p {
      font-size: 1rem;
      line-height: 1.5;
    }

    footer {
      text-align: center;
      background: #1e90ff;
      color: #fff;
      padding: 20px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Mi Adolescencia</h1>
  </header>

  <div class="container">
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Amigos">
      <h2>Amistades</h2>
      <p>En mi adolescencia compartí grandes momentos con mis amigos, aprendiendo de cada experiencia juntos.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3132/3132693.png" alt="Estudios">
      <h2>Estudios</h2>
      <p>Los años de colegio me ayudaron a descubrir mis talentos y fortalecer mi disciplina académica.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3556/3556383.png" alt="Deportes">
      <h2>Deportes</h2>
      <p>Practicar deportes fue una de mis pasiones, me enseñó a trabajar en equipo y a superarme constantemente.</p>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/4208/4208980.png" alt="Sueños">
      <h2>Sueños</h2>
      <p>Durante esta etapa empecé a imaginar lo que quería ser en el futuro, llenándome de aspiraciones.</p>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Mi Biografía</p>
  </footer>
</body>
</html>
