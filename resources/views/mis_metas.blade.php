<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Metas y Aspiraciones</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #141E30, #243B55);
      color: #fff;
    }

    header {
      text-align: center;
      padding: 40px 20px;
      background: rgba(0,0,0,0.5);
      border-bottom: 3px solid #00c6ff;
    }

    header h1 {
      font-size: 2.5rem;
      margin: 0;
      color: #00c6ff;
    }

    .timeline {
      position: relative;
      max-width: 900px;
      margin: 50px auto;
      padding: 0 20px;
    }

    .timeline::after {
      content: '';
      position: absolute;
      width: 6px;
      background: #00c6ff;
      top: 0;
      bottom: 0;
      left: 50%;
      margin-left: -3px;
    }

    .container {
      padding: 20px 30px;
      position: relative;
      background: inherit;
      width: 50%;
    }

    .container.left { left: 0; }
    .container.right { left: 50%; }

    .content {
      padding: 20px;
      background: #1c2b40;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.3);
      position: relative;
      transition: transform 0.3s ease;
    }

    .content:hover {
      transform: translateY(-5px);
    }

    .container.left .content { margin-left: 0; margin-right: auto; }
    .container.right .content { margin-left: auto; margin-right: 0; }

    .content img {
      width: 60px;
      height: 60px;
      margin-bottom: 10px;
    }

    .content h2 {
      margin: 0 0 10px;
      color: #00c6ff;
    }

    .content p {
      margin: 0;
      line-height: 1.5;
      font-size: 1rem;
    }

    footer {
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      background: rgba(0,0,0,0.5);
      border-top: 2px solid #00c6ff;
    }
  </style>
</head>
<body>
  <header>
    <h1>Mis Metas y Aspiraciones</h1>
  </header>

  <div class="timeline">
    <div class="container left">
      <div class="content">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Graduación">
        <h2>Graduarme de Ingeniería de Sistemas</h2>
        <p>Finalizar mi carrera universitaria con excelencia y ampliar mis conocimientos en desarrollo de software.</p>
      </div>
    </div>

    <div class="container right">
      <div class="content">
        <img src="https://cdn-icons-png.flaticon.com/512/4359/4359963.png" alt="Negocio">
        <h2>Hacer crecer Tienda Móvil</h2>
        <p>Convertir mi local en una empresa sólida y reconocida, brindando soluciones tecnológicas a más personas.</p>
      </div>
    </div>

    <div class="container left">
      <div class="content">
        <img src="https://cdn-icons-png.flaticon.com/512/6062/6062646.png" alt="Desarrollador">
        <h2>Ser un gran desarrollador</h2>
        <p>Dominar nuevas tecnologías como IA, apps móviles y sistemas escalables para aportar en grandes proyectos.</p>
      </div>
    </div>

    <div class="container right">
      <div class="content">
        <img src="https://cdn-icons-png.flaticon.com/512/3132/3132693.png" alt="Futuro">
        <h2>Dejar huella</h2>
        <p>Impactar positivamente en la vida de las personas a través de la tecnología y mi trabajo.</p>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Mi Biografía - Futuro</p>
  </footer>
</body>
</html>
