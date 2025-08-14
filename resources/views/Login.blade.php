<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="">
</head>
<style>
    body {
    margin: 0;
    font-family: 'Roboto Mono', monospace;
    background-color: #0d1117;
    color: #c9d1d9;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    overflow: hidden;
}

.login-container {
    background-color: #161b22;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 255, 255, 0.2), 0 0 40px rgba(0, 255, 255, 0.1);
    width: 350px;
    text-align: center;
    border: 1px solid #30363d;
    position: relative;
    overflow: hidden;
    animation: fadeIn 1s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.agent-logo {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    background: #0d1117;
    padding: 10px 20px;
    border-radius: 50px;
    border: 2px solid #00ffff;
    box-shadow: 0 0 10px #00ffff;
    z-index: 10;
}

.logo-text {
    font-size: 1.2em;
    font-weight: bold;
    letter-spacing: 3px;
    color: #00ffff;
    text-shadow: 0 0 5px #00ffff;
}

.title {
    font-size: 1.8em;
    font-weight: 700;
    color: #fff;
    margin-top: 50px;
    margin-bottom: 5px;
    text-shadow: 0 0 5px rgba(0, 255, 255, 0.5);
}

.subtitle {
    font-size: 0.9em;
    color: #8b949e;
    margin-bottom: 30px;
}

.input-group {
    margin-bottom: 20px;
    text-align: left;
}

.input-group label {
    display: block;
    font-size: 0.9em;
    margin-bottom: 5px;
    color: #8b949e;
}

.input-group input {
    width: 100%;
    padding: 12px;
    background-color: #21262d;
    border: 1px solid #30363d;
    border-radius: 5px;
    color: #fff;
    font-size: 1em;
    box-sizing: border-box;
    transition: all 0.3s ease;
}

.input-group input::placeholder {
    color: #484f58;
}

.input-group input:focus {
    border-color: #00ffff;
    box-shadow: 0 0 8px rgba(0, 255, 255, 0.5);
    outline: none;
}

.login-btn {
    width: 100%;
    padding: 15px;
    background-color: #00ffff;
    border: none;
    border-radius: 5px;
    color: #0d1117;
    font-size: 1em;
    font-weight: bold;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 2px;
    transition: all 0.3s ease;
    position:relative;
    overflow: hidden;
}

.login-btn:hover {
    background-color: #00e5e5;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.7);
}

.login-btn .btn-text {
    position: relative;
    z-index: 2;
}

.login-btn .btn-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.3s ease;
}

.login-btn:hover .btn-icon {
    opacity: 1;
    right: 25px;
}
</style>
<body>
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Agente</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    @csrf
    <div class="login-container">
        <div class="agent-logo">
            <span class="logo-text">Mini Agente Bancario</span>
        </div>
        <form class="login-form">
            <h2 class="title">Acceso de Agente</h2>
            <p class="subtitle">Ingrese sus credenciales de seguridad</p>
            <div class="input-group">
                <label for="username">Nombre de Agente</label>
                <input type="text" id="username" name="username" placeholder="Clave de Agente" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Código de Acceso" required>
            </div>
            <button type="submit" class="login-btn">
                <span class="btn-text">INICIAR SESIÓN</span>
                <span class="btn-icon">➔</span>
            </button>
        </form>
    </div>
</body>
</html>
</body>
</html>
