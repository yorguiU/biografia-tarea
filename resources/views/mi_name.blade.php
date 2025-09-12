<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biografía - Yorgui Sánchez</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    .container {
      text-align: center;
      animation: fadeIn 2s ease-in-out;
    }

    h1 {
      font-size: 3rem;
      margin: 0;
      letter-spacing: 2px;
      text-transform: uppercase;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    }

    p {
      margin-top: 10px;
      font-size: 1.3rem;
      opacity: 0.9;
    }

    button {
      margin-top: 25px;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      background: #ffcc00;
      color: #333;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #ffaa00;
      transform: scale(1.05);
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 id="nombre">Yorgui Sneider Sánchez Meléndez</h1>
    <p>20 años</p>
    <p>Estudiante de Ingeniería de Sistemas</p>
    <button onclick="cambiarColor()">Cambiar Color</button>
  </div>

  <script>
    function cambiarColor() {
      const colores = ["#ff4757", "#1e90ff", "#2ed573", "#ffa502", "#3742fa"];
      const nombre = document.getElementById("nombre");
      const colorAleatorio = colores[Math.floor(Math.random() * colores.length)];
      nombre.style.color = colorAleatorio;
    }
  </script>
</body>
</html>
