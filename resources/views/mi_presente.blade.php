<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Presente</title>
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
    }

    .card {
      background: #fff;
      color: #333;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      max-width: 800px;
      width: 90%;
      padding: 30px;
      display: flex;
      align-items: center;
      gap: 30px;
      animation: fadeIn 1.5s ease-in-out;
    }

    .card img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #1e3c72;
    }

    .info h1 {
      margin: 0;
      font-size: 2rem;
      color: #1e3c72;
    }

    .info p {
      margin: 8px 0;
      font-size: 1.1rem;
    }

    .tags {
      margin-top: 15px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .tag {
      background: #1e3c72;
      color: #fff;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: bold;
    }

    footer {
      position: absolute;
      bottom: 15px;
      text-align: center;
      width: 100%;
      color: #ddd;
      font-size: 0.9rem;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png" alt="Foto de perfil">
    <div class="info">
      <h1>Yorgui Sneider Sánchez Meléndez</h1>
      <p><strong>Edad:</strong> 20 años</p>
      <p><strong>Actualmente:</strong> Estudiante de Ingeniería de Sistemas</p>
      <p>Me dedico al desarrollo de aplicaciones y proyectos tecnológicos, 
         trabajando con <strong>Laravel, Android (Jetpack Compose), Firebase y Firestore</strong>. 
         También administro mi negocio <strong>Tienda Móvil</strong>, 
         donde ayudo a las personas a acceder a la mejor tecnología con facilidades de pago.</p>
      <div class="tags">
        <div class="tag">Laravel</div>
        <div class="tag">Android</div>
        <div class="tag">Firebase</div>
        <div class="tag">Firestore</div>
        <div class="tag">QR Apps</div>
        <div class="tag">Tienda Móvil</div>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2025 Mi Biografía - Presente
  </footer>
</body>
</html>
