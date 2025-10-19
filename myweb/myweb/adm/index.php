<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['mensaje'])) {
    $mensaje = urldecode($_GET['mensaje']);
} else {
    $mensaje = "Por favor, ingrese sus credenciales";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Inicio de Sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap y fuentes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tu fondo verde -->
    <link href="css/login-style.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            background-attachment: fixed;
            overflow: hidden; /* evita scroll por la animación */
        }

        .login-container {
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(10px);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 255, 128, 0.5);
            max-width: 400px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1.2s ease;
            z-index: 2;
            position: relative;
        }

        .login-container:hover {
            box-shadow: 0 0 35px rgba(0, 255, 128, 0.8);
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            color: #00ff80;
            text-shadow: 0 0 10px #00ff80;
            margin-bottom: 25px;
        }

        #mensaje {
            background: rgba(0, 255, 128, 0.12);
            border: 1px solid #00ff80;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            color: #00ff80;
            margin-bottom: 15px;
        }

        input.form-control {
            background-color: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 8px;
            color: #fff;
            margin-bottom: 15px;
            padding: 12px;
            font-size: 15px;
        }

        input.form-control::placeholder {
            color: #ddd;
        }

        input.form-control:focus {
            outline: none;
            box-shadow: 0 0 10px #00ff80;
        }

        .btn-primary {
            background: linear-gradient(90deg, #00ff80, #00bfa5);
            border: none;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px #00ff80;
        }

        .links-footer {
            margin-top: 15px;
            font-size: 14px;
        }

        .links-footer a {
            color: #00ff80;
            text-decoration: none;
        }

        .links-footer a:hover {
            text-shadow: 0 0 8px #00ff80;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #ccc;
            margin-top: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Fondo animado */
        #backgroundAnimation {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1;
            width: 100%;
            height: 100%;
            background: transparent;
        }
    </style>
</head>

<body>
    <!-- CANVAS de partículas -->
    <canvas id="backgroundAnimation"></canvas>

    <!-- Login -->
    <div class="login-container">
        <h1 class="welcome-title">Bienvenido Xavier</h1>

        <form name='sesion' action='login.php' method='POST'>
            <div id="mensaje"><?php echo $mensaje; ?></div>

            <input type="text" name="users" class="form-control" placeholder="Nombre de Usuario" required>
            <input type="password" name="pass" class="form-control" placeholder="Contraseña" required>

            <div class="text-center my-2">
                <img src='script/generax.php?img=true' width="120" height="28" alt="Captcha">
            </div>

            <input type="text" name="clave" class="form-control" placeholder="Escriba la imagen" required>

            <div class="checkbox text-start mb-3">
                <label><input type="checkbox"> Recuérdame</label>
            </div>

            <button type="submit" name="button" class="btn btn-primary">
                Ingresar <i class="fa fa-sign-in ms-2"></i>
            </button>
        </form>

        <div class="links-footer mt-3">
            <div>¿No tienes una cuenta? <a href="registro.php">Inscribirse</a></div>
            <div><a href="recuperar.php">¿Olvidaste tu contraseña?</a></div>
        </div>

        <div class="footer mt-4">
            © 2025 Sistema de Inicio de Sesión | Diseño adaptado por <strong>Xavier Estofanero</strong>
        </div>
    </div>

    <!-- Scripts principales -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/generax.js"></script>

    <!-- Script de fondo animado -->
    <script>
    const canvas = document.getElementById("backgroundAnimation");
    const ctx = canvas.getContext("2d");
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const particlesArray = [];
    const numParticles = 80;

    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 3 + 1;
            this.speedX = Math.random() * 2 - 1;
            this.speedY = Math.random() * 2 - 1;
            this.color = "rgba(0, 255, 128, 0.8)";
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            if (this.x < 0 || this.x > canvas.width) this.speedX *= -1;
            if (this.y < 0 || this.y > canvas.height) this.speedY *= -1;
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = this.color;
            ctx.shadowColor = "#00ff99";
            ctx.shadowBlur = 10;
            ctx.fill();
        }
    }

    function init() {
        for (let i = 0; i < numParticles; i++) {
            particlesArray.push(new Particle());
        }
    }

    function connectParticles() {
        for (let a = 0; a < particlesArray.length; a++) {
            for (let b = a; b < particlesArray.length; b++) {
                const dx = particlesArray[a].x - particlesArray[b].x;
                const dy = particlesArray[a].y - particlesArray[b].y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                if (distance < 120) {
                    ctx.strokeStyle = "rgba(0, 255, 128, 0.1)";
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                    ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                    ctx.stroke();
                }
            }
        }
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let particle of particlesArray) {
            particle.update();
            particle.draw();
        }
        connectParticles();
        requestAnimationFrame(animate);
    }

    init();
    animate();

    window.addEventListener("resize", () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });
    </script>
</body>
</html>
