<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Establecer Nueva Contraseña OFFSIDE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400&display=swap');

        :root {
            --primary-dark: #2b2b2b; /* Fondo principal oscuro */
            --secondary-accent: #4CAF50; /* Verde vibrante */
            --text-light: #e0e0e0; /* Texto claro principal */
            --bg-medium-dark: #3c3c3c; /* Fondos de tarjetas/secciones un poco más claros que el principal */
            --text-medium: #b0b0b0; /* Texto secundario gris medio */
            --white: #ffffff; /* Blanco para elementos muy específicos o iconos */
            --hover-lift: translateY(-5px);
            --transition-speed: 0.4s ease-in-out;
            --border-radius: 12px;
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--primary-dark);
            color: var(--text-light);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            align-items: center; /* Centrar contenido horizontalmente */
            justify-content: center; /* Centrar contenido verticalmente */
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 450px; /* Ancho máximo para el formulario */
            margin: 20px auto;
            padding: 30px;
            box-sizing: border-box;
            background-color: var(--bg-medium-dark);
            border-radius: var(--border-radius);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            width: 90%; /* Ancho fluido para adaptarse a pantallas más pequeñas */
        }

        /* Logo styling */
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            max-width: 250px; /* Tamaño del logo para el formulario */
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
            width: 100%; /* Make it responsive */
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            color: var(--secondary-accent);
            text-align: center;
            margin-bottom: 25px;
            font-size: 2em;
            text-shadow: 1px 1px 3px rgba(0,0:0,0.4);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-light);
            font-size: 1.05em;
        }

        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--primary-dark);
            border-radius: 8px;
            background-color: var(--primary-dark);
            color: var(--text-light);
            font-size: 1em;
            box-sizing: border-box; /* Incluir padding en el ancho */
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input[type="email"]:focus,
        .form-group input[type="password"]:focus {
            border-color: var(--secondary-accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.5); /* Sombra de enfoque con el color de acento */
        }

        /* Estilo específico para campos de solo lectura */
        .form-group input[readonly] {
            background-color: #555555; /* Un fondo más oscuro para indicar que es de solo lectura */
            cursor: not-allowed;
        }

        button[type="submit"] {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--secondary-accent);
            color: var(--primary-dark);
            border: none;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-weight: bold;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        button[type="submit"]:hover {
            background-color: #45a049; /* Un poco más oscuro al pasar el ratón */
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
        }

        button[type="submit"]:disabled {
            background-color: #666666;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* Custom Message Box Styles */
        .message-box {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--bg-medium-dark);
            color: var(--text-light);
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            z-index: 1000;
            display: none; /* Oculto por defecto */
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            border: 2px solid var(--secondary-accent);
            text-align: center;
        }

        .message-box.show {
            display: block;
            opacity: 1;
        }

        .message-box p {
            margin: 0;
            font-size: 1.1em;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }

            .logo-container img {
                max-width: 200px;
            }

            h2 {
                font-size: 1.7em;
            }

            .form-group input {
                padding: 10px 12px;
                font-size: 0.95em;
            }

            button[type="submit"] {
                padding: 12px;
                font-size: 1em;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="logo-container">
            <img src="https://apioffside.com/imagenes/logoBlancoCorto.png" alt="OFFSIDE Logo" onerror="this.onerror=null; this.src='https://placehold.co/250x75/2b2b2b/4CAF50?text=OFFSIDE+Logo';" />
        </div>
        <h2>Restablecer Contraseña</h2>
        <form id="setPasswordForm">
            <p style="text-align: center; color: var(--text-medium); margin-bottom: 25px;">
                Introduce tu email y tu nueva contraseña.
            </p>
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required autocomplete="email" readonly>
            </div>
            <div class="form-group">
                <label for="newPassword">Nueva Contraseña</label>
                <input type="password" id="newPassword" name="password" required minlength="6" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="confirmNewPassword">Confirmar Contraseña</label>
                <input type="password" id="confirmNewPassword" name="password_confirmation" required minlength="6" autocomplete="new-password">
            </div>
            <input type="hidden" id="token" name="token">
            
            <button type="submit" id="submitButton">Cambiar Contraseña</button>
        </form>
    </div>

    <div id="messageBox" class="message-box">
        <p id="messageText"></p>
    </div>

    <script>
        // Función para mostrar mensajes personalizados
        function showMessage(message, type = 'info', duration = 3000) {
            const messageBox = document.getElementById('messageBox');
            const messageText = document.getElementById('messageText');
            
            messageText.innerHTML = message;
            // Estilos para los tipos de mensaje (éxito, error, info)
            if (type === 'error') {
                messageBox.style.borderColor = '#cc0000';
                messageBox.style.color = '#c53030';
                messageBox.style.backgroundColor = '#fed7d7';
            } else if (type === 'success') {
                messageBox.style.borderColor = '#4CAF50';
                messageBox.style.color = '#2f855a';
                messageBox.style.backgroundColor = '#c6f6d5';
            } else { // info
                messageBox.style.borderColor = '#b0b0b0';
                messageBox.style.color = 'var(--text-light)';
                messageBox.style.backgroundColor = 'var(--bg-medium-dark)';
            }
            
            messageBox.classList.add('show');
            if (duration > 0) { // Si duration es 0, el mensaje permanece hasta que se actualice
                setTimeout(() => {
                    messageBox.classList.remove('show');
                }, duration);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('setPasswordForm');
            const emailInput = document.getElementById('email');
            const newPasswordInput = document.getElementById('newPassword');
            const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
            const tokenInput = document.getElementById('token');
            const submitButton = document.getElementById('submitButton');

            // Obtener el token y el email de los parámetros de la URL
            const urlParams = new URLSearchParams(window.location.search);
            const userEmail = urlParams.get('email');
            const resetToken = urlParams.get('token');

            // Si hay un token y un Email en la URL, asignarlos a los campos
            if (userEmail && resetToken) {
                emailInput.value = userEmail;
                tokenInput.value = resetToken;
                emailInput.readOnly = true; // Hacer el campo de email de solo lectura
            } else {
                showMessage('Error: Enlace de restablecimiento de contraseña inválido o incompleto. Por favor, solicita uno nuevo.', 'error', 7000);
                submitButton.disabled = true; // Deshabilita el botón
                emailInput.disabled = true;
                newPasswordInput.disabled = true;
                confirmNewPasswordInput.disabled = true;
                return; // Detener la ejecución si no hay datos esenciales
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault(); // Prevenir el envío tradicional del formulario

                submitButton.disabled = true; // Deshabilita el botón durante el envío
                showMessage('Procesando su solicitud...', 'info', 0); // Muestra un mensaje de carga sin auto-ocultar

                const password = newPasswordInput.value;
                const password_confirmation = confirmNewPasswordInput.value;
                const email = emailInput.value;
                const token = tokenInput.value;

                // Validaciones básicas del lado del cliente
                if (password !== password_confirmation) {
                    showMessage('Las contraseñas no coinciden. Por favor, asegúrate de que ambos campos sean idénticos.', 'error', 5000);
                    submitButton.disabled = false; // Habilita el botón
                    return;
                }
                if (password.length < 6) { // Coincide con la validación 'min:6' de tu backend
                    showMessage('La nueva contraseña debe tener al menos 6 caracteres.', 'error', 5000);
                    submitButton.disabled = false; // Habilita el botón
                    return;
                }

                try {
                    // **IMPORTANTE: Define la URL base de tu API**
                    // Si estás desarrollando localmente, podría ser 'http://localhost:8000'
                    // Si ya tienes tu API desplegada, usa tu dominio real
                    const API_BASE_URL = 'https://apioffside.com'; 

                    const response = await fetch(`${API_BASE_URL}/api/password/reset`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email,
                            password: password,
                            password_confirmation: password_confirmation,
                            token: token // **Enviar el token es crucial**
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        showMessage('¡Contraseña actualizada exitosamente! Serás redirigido en breve.', 'success', 6000);
                        // Redirigir a la página de inicio de sesión o a otra página deseada
                        setTimeout(() => {
                            window.location.href = `${API_BASE_URL}/login`; // Ajusta esta URL a tu página de inicio de sesión real
                        }, 2000);
                    } else {
                        let detailedMessage = data.message || 'Ocurrió un error inesperado al cambiar la contraseña. Por favor, inténtalo de nuevo.';
                        if (data.errors) {
                            detailedMessage = 'Errores de validación:<br><ul>';
                            for (const key in data.errors) {
                                if (data.errors.hasOwnProperty(key)) {
                                    detailedMessage += `<li><strong>${key}:</strong> ${data.errors[key].join(', ')}</li>`;
                                }
                            }
                            detailedMessage += '</ul>';
                        }
                        showMessage(`Error: ${detailedMessage}`, 'error', 6000);
                        console.error('Error al cambiar contraseña:', data);
                    }
                } catch (error) {
                    showMessage('¡Ups! Parece que hay un problema de conexión. Verifica tu internet e inténtalo de nuevo.', 'error', 7000);
                    console.error('Error de red o CORS:', error);
                } finally {
                    submitButton.disabled = false;
                }
            });
        });
    </script>
</body>
</html>