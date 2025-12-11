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
            text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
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
            <img src="{{asset('imagenes/logoBlancoCorto.png')}}" alt="OFFSIDE Logo" onerror="this.onerror=null; this.src='https://placehold.co/250x75/2b2b2b/4CAF50?text=OFFSIDE+Logo';" />
        </div>
        <h2>Cambio De Contraseña</h2>
        <!-- Formulario para establecer la nueva contraseña -->
        <form id="setPasswordForm">
            <p style="text-align: center; color: var(--text-medium); margin-bottom: 25px;">Introduce tu email y tu nueva contraseña.</p>
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="newPassword">Nueva Contraseña</label>
                <input type="password" id="newPassword" name="newPassword" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="confirmNewPassword">Confirmar Contraseña</label>
                <input type="password" id="confirmNewPassword" name="confirmNewPassword" required autocomplete="new-password">
            </div>
            <!-- Campo oculto para el token de restablecimiento -->
            <input type="hidden" id="resetToken" name="resetToken">
            
            <button type="submit">Cambiar Contraseña</button>
        </form>
    </div>

    <!-- Custom Message Box -->
    <div id="messageBox" class="message-box">
        <p id="messageText"></p>
    </div>

    <script>
        // Función para mostrar mensajes personalizados
        function showMessage(message, duration = 3000) {
            const messageBox = document.getElementById('messageBox');
            const messageText = document.getElementById('messageText');
            messageText.textContent = message;
            messageBox.classList.add('show');
            setTimeout(() => {
                messageBox.classList.remove('show');
            }, duration);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('setPasswordForm');
            const emailInput = document.getElementById('email'); // Ahora es visible y editable
            const newPasswordInput = document.getElementById('newPassword');
            const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
            const resetTokenInput = document.getElementById('resetToken');
            
            // Obtener el token de los parámetros de la URL (query string)
            const urlParams = new URLSearchParams(window.location.search);
            const token = urlParams.get('token');
            const emailFromUrl = urlParams.get('email'); // Email de la URL, opcional para pre-llenado

            // Si hay un token en la URL, asignarlo al campo oculto
            if (token) {
                resetTokenInput.value = token;
            } else {
                showMessage('Error crítico: Token de restablecimiento no encontrado en la URL. No se puede continuar.', 7000);
                form.querySelector('button[type="submit"]').disabled = true; // Deshabilitar el botón si no hay token
            }

            // Si hay un email en la URL, pre-llenar el campo de email (el usuario aún puede cambiarlo)
            if (emailFromUrl) {
                emailInput.value = emailFromUrl;
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault(); // Prevenir el envío tradicional del formulario

                const userEmail = emailInput.value; // Obtener el email del campo de entrada del usuario
                const newPassword = newPasswordInput.value;
                const confirmNewPassword = confirmNewPasswordInput.value;
                const resetToken = resetTokenInput.value; // El token viene del campo oculto (de la URL)

                // Validar que las contraseñas coincidan en el cliente
                if (newPassword !== confirmNewPassword) {
                    showMessage('Las contraseñas no coinciden. Por favor, asegúrate de que ambos campos sean idénticos.', 5000);
                    return;
                }

                // Validar que token y email del usuario estén presentes antes de enviar la solicitud
                if (!resetToken || !userEmail) {
                    showMessage('Error: No se pudo procesar la solicitud. Falta información de token o email.', 5000);
                    return;
                }

                try {
                    // Realizar la solicitud POST a tu API de restablecimiento de contraseña
                    const response = await fetch('/api/password/reset', { // Asegúrate que esta ruta POST existe en tu api.php
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json' // Para recibir JSON del backend
                        },
                        body: JSON.stringify({
                            email: userEmail,         // Enviar el email que el usuario ha introducido
                            token: resetToken,        // Enviar el token de la URL
                            password: newPassword,
                            password_confirmation: confirmNewPassword // Necesario para la validación 'confirmed' de Laravel
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        showMessage('¡Contraseña restablecida exitosamente! Serás redirigido a la página de inicio de sesión.', 6000);
                        // Redirigir al usuario a la página de login después de un breve retraso
                        setTimeout(() => {
                            window.location.href = '/login'; // Ajusta esto a tu ruta de inicio de sesión
                        }, 2000);
                    } else {
                        // Manejar errores de la API (ej. token inválido, errores de validación)
                        let detailedMessage = '';
                        if (data.errors) {
                            // Si el backend envía errores de validación específicos
                            detailedMessage += '<ul>';
                            for (const key in data.errors) {
                                if (data.errors.hasOwnProperty(key)) {
                                    detailedMessage += `<li><strong>${key}:</strong> ${data.errors[key].join(', ')}</li>`;
                                }
                            }
                            detailedMessage += '</ul>';
                            showMessage(`Errores de validación: ${detailedMessage}`, 7000);
                        } else {
                            // Mensaje genérico del servidor o error inesperado
                            detailedMessage = data.message || 'Ocurrió un error inesperado al restablecer la contraseña. Por favor, inténtalo de nuevo.';
                            showMessage(`Error: ${detailedMessage}`, 6000);
                        }
                        console.error('Error al restablecer contraseña:', data);
                    }
                } catch (error) {
                    // Manejar errores de red
                    showMessage('¡Ups! Parece que hay un problema de conexión. Verifica tu internet e inténtalo de nuevo.', 7000);
                    console.error('Error de red:', error);
                }
            });
        });
    </script>
</body>
</html>
