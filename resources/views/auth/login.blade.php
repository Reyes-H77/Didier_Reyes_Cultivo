<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Administrador</title>
  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #d4edda, #a8d5ba); /* tonos verdes suaves */
    }
    .btn-success {
      background-color: #4caf50; /* verde vivo */
      border: none;
    }
    .btn-success:hover {
      background-color: #388e3c; /* verde más oscuro al pasar el mouse */
    }
    .form-control:focus {
      border-color: #4caf50;
      box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
    }
    a {
      color: #2e7d32;
    }
    a:hover {
      color: #1b5e20;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 rounded-4" style="width: 100%; max-width: 400px;">
    <h2 class="text-center mb-4">Iniciar Sesión</h2>

    <form method="POST">
      @csrf

      <div class="form-floating mb-3">
        <input type="email" name="email" class="form-control" id="email" placeholder="Correo" required>
        <label for="email">Correo</label>
      </div>

      <div class="form-floating mb-3">
        <input type="password" name="password" class="form-control" id="password" placeholder="Contraseña" required>
        <label for="password">Contraseña</label>
      </div>

      <button type="submit" class="btn btn-success w-100 mb-3">Ingresar</button>
    </form>

    <div class="text-center">
      <span class="text-muted">¿No tienes cuenta?</span>
      <a href="/register" class="ms-1">Regístrate</a>
    </div>
  </div>
</div>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
