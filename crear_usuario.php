<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Crear Usuario</title>
  <style>
    body {
      display: flex;
      justify-content: center; 
      align-items: center;     
      min-height: 100vh;
      background: url('fondo.jpg') no-repeat center center/cover;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    .logo {
      display: block;
      margin: 0 auto 1.5rem auto;
      height: 100px;
    }

    .login-form {
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      width: 90%;
      max-width: 450px;
      box-sizing: border-box;
    }

    .login-form label {
      display: block;
      margin-bottom: 1rem;
    }

    .login-form input,
    .login-form select {
      width: 100%;
      padding: 0.7rem;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
      margin-bottom: 1rem;
      box-sizing: border-box;
    }

    .login-form .btn {
      width: 100%;
      padding: 0.7rem;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }

    .login-form .btn:hover {
      background: #0056b3;
    }

    .register-link {
      text-align: center;
      margin-top: 1rem;
    }

    .register-link a {
      color: #007bff;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <form class="login-form" action="guardar_usuario.php" method="POST">
    <img src="Captura de pantalla 2025-07-12 212358.png" alt="Logo" class="logo" />

    <label>
      <input type="text" name="cedula" placeholder="Cédula de documento 🪪" required />
    </label>

    <label>
      <input type="text" name="nombre" placeholder="Nombre completo 👤" required />
    </label>

    <label>
      <input type="email" name="email" placeholder="Correo electrónico 📧" required />
    </label>

    <label>
      <input type="password" name="password" placeholder="Contraseña 🔒" required />
    </label>

    <label>
      <select name="rol" required>
        <option value="" disabled selected>Seleccionar rol ⚙️</option>
        <option value="admin">Administrador</option>
        <option value="profesor">Profesor</option>
        <option value="alumno">Alumno</option>
        <option value="auxiliar">Auxiliar</option>
      </select>
    </label>

    <button type="submit" class="btn">Crear Usuario</button>

    <div class="register-link">
      <a href="index.html">Volver al login</a>
    </div>
  </form>

</body>
</html>
