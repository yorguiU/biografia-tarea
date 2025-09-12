<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Origen</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e0eafc, #cfdef3);
      color: #333;
    }

    header {
      background: #1e3c72;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2.5rem;
    }

    .container {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
    }

    .section {
      margin-bottom: 40px;
    }

    .section h2 {
      color: #1e3c72;
      border-bottom: 2px solid #1e3c72;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }

    .city {
      text-align: center;
    }

    .city img {
      max-width: 100%;
      border-radius: 15px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
    }

    .parents {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      flex: 1 1 250px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
    }

    footer {
      text-align: center;
      background: #1e3c72;
      color: #fff;
      padding: 15px;
      margin-top: 30px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Mi Origen</h1>
  </header>

  <div class="container">
    <div class="section city">
      <h2>Lugar de nacimiento</h2>
      <p>Nací en Bucaramanga, Santander</p>
      <img src="https://upload.wikimedia.org/wikipedia/commons/f/f9/Bucaramanga_ciudad_bonita.png" alt="Bucaramanga">
    </div>

    <div class="section">
      <h2>Mis Padres</h2>
      <div class="parents">
        <div class="card">
          <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" alt="Doctora Neurocirujana">
          <h3>Claudia Lucia Meléndez Cordero</h3>
          <p>Doctora Neurocirujana</p>
        </div>
        <div class="card">
          <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png" alt="Abogado">
          <h3>Pedro Ferney Sánchez Silva</h3>
          <p>Abogado</p>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Mi Biografía</p>
  </footer>
</body>
</html>
