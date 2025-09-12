<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Niñez</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #fdfbfb, #ebedee);
      color: #333;
    }

    header {
      background: #ff7f50;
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

    .timeline {
      position: relative;
      max-width: 1100px;
      margin: 50px auto;
      padding: 20px 0;
    }

    /* Línea central */
    .timeline::after {
      content: '';
      position: absolute;
      width: 6px;
      background-color: #ff7f50;
      top: 0;
      bottom: 0;
      left: 50%;
      margin-left: -3px;
      border-radius: 3px;
    }

    .container {
      padding: 20px 40px;
      position: relative;
      width: 50%;
    }

    /* Círculos */
    .container::before {
      content: '';
      position: absolute;
      width: 25px;
      height: 25px;
      right: -17px;
      background-color: #fff;
      border: 4px solid #ff7f50;
      top: 30px;
      border-radius: 50%;
      z-index: 1;
    }

    .right::before {
      left: -17px;
    }

    .left {
      left: 0;
    }

    .right {
      left: 50%;
    }

    .content {
      padding: 20px;
      background-color: #fff;
      position: relative;
      border-radius: 12px;
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
      transition: transform 0.3s;
    }

    .content:hover {
      transform: scale(1.03);
    }

    .content h2 {
      margin-top: 0;
      color: #ff7f50;
    }

    .content p {
      margin: 10px 0;
      font-size: 1.1rem;
    }

    .content img {
      max-width: 100%;
      border-radius: 10px;
      margin-top: 15px;
    }

    footer {
      text-align: center;
      background: #ff7f50;
      color: #fff;
      padding: 20px;
      margin-top: 40px;
    }

    @media screen and (max-width: 768px) {
      .timeline::after {
        left: 31px;
      }

      .container {
        width: 100%;
        padding-left: 70px;
        padding-right: 25px;
      }

      .container::before {
        left: 15px;
      }

      .right {
        left: 0;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Mi Niñez</h1>
  </header>

  <div class="timeline">
    <div class="container left">
      <div class="content">
        <h2>Primeros años</h2>
        <p>Fui un niño curioso, siempre explorando cada rincón y aprendiendo del mundo que me rodeaba.</p>
        <img src="https://cdn-icons-png.flaticon.com/512/2784/2784596.png" alt="Bebé">
      </div>
    </div>

    <div class="container right">
      <div class="content">
        <h2>Juegos en casa</h2>
        <p>Disfrutaba jugar con mis juguetes y compartir momentos de diversión en casa con mi familia.</p>
        <img src="https://cdn-icons-png.flaticon.com/512/2564/2564762.png" alt="Juguetes">
      </div>
    </div>

    <div class="container left">
      <div class="content">
        <h2>Etapa escolar</h2>
        <p>En la primaria me gustaba aprender, participar en clase y hacer nuevos amigos.</p>
        <img src="https://cdn-icons-png.flaticon.com/512/201/201818.png" alt="Escuela">
      </div>
    </div>

    <div class="container right">
      <div class="content">
        <h2>Juegos al aire libre</h2>
        <p>Montar bicicleta, correr y jugar con mis amigos del barrio eran mis momentos favoritos.</p>
        <img src="https://cdn-icons-png.flaticon.com/512/1968/1968663.png" alt="Bicicleta">
      </div>
    </div>

    <div class="container left">
      <div class="content">
        <h2>Recuerdos felices</h2>
        <p>Siempre guardo en mi corazón los momentos de alegría que viví en mi niñez.</p>
        <img src="https://cdn-icons-png.flaticon.com/512/3006/3006876.png" alt="Recuerdos felices">
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Mi Biografía</p>
  </footer>
</body>
</html>
