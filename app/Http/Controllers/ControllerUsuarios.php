<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException; // Importar ValidationException

// Importar los traits necesarios de Laravel para el restablecimiento de contraseñas
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ControllerUsuarios extends Controller
{
    // Usar los traits para heredar los métodos necesarios (como credentials, validateEmail, etc.)
    use SendsPasswordResetEmails, ResetsPasswords;

    public function login(Request $request)
    {
        // Validamos los campos que esperamos recibir
        try {
            $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            // Capturamos la excepción de validación y devolvemos una respuesta JSON
            return response()->json([
                'mensaje' => 'Faltan campos por rellenar o los campos no son válidos',
                'errores' => $e->errors()
            ], 422);
        }

        // Intentamos obtener el usuario con ese email
        $user = User::where('email', $request->email)->first();

        // Verificamos si el usuario existe y la contraseña es correcta
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Las credenciales proporcionadas son incorrectas'
            ], 401);
        }

        // Generamos un token de acceso para el usuario
        $token = $user->createToken('auth_token')->plainTextToken;

        // Devolvemos una respuesta JSON con el token de acceso y el usuario
        return response()->json([
            'mensaje' => 'Inicio de sesión exitoso',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Sesión cerrada'], 200);
    }

    /**
     * Muestra todos los usuarios.
     */
    public function index()
    {
        return response()->json(User::all());
    }

    /**
     * Muestra un usuario específico.
     */
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($user);
    }

    /**
     * Crea un nuevo usuario.
     */
    public function store(Request $request)
    {
        try {
            
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|max:255|unique:users,email', // Email debe ser único
                'password' => 'required|string|min:6',
                'telf'     => 'required|string|max:15',
                'nom_ape'  => 'required|string|max:255',
            ]);
            
            // La validación unique ya está en el request->validate, esto ya no es necesario
            /*
            $validator = Validator::make($request->all(), [
                'email' => 'unique:users,email',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            */
            
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'telf'     => $request->telf,
                'nom_ape' => $request->nom_ape,
            ]);

            return response()->json([
                'message' => 'Usuario creado correctamente.',
                'user'    => $user
            ], 201);

        } catch (ValidationException $e) { // Capturamos ValidationException específicamente
            \Log::error('Error de validación al crear usuario: ' . $e->getMessage());
            return response()->json([
                'message' => 'Faltan campos por rellenar o los campos no son válidos',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error general al crear usuario: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error interno del servidor al crear usuario',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un usuario existente.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Reglas de validación para la actualización
        try {
            $validated = $request->validate([
                'name'     => 'sometimes|required|string|max:255',
                'email'    => 'sometimes|required|email|max:255|unique:users,email,'.$user->id, // Email único excepto para el propio usuario
                'telf'     => 'nullable|string|max:15',
                'nom_ape'  => 'nullable|string|max:255',
                'password' => 'sometimes|nullable|string|min:6|confirmed', // Permitir cambiar contraseña
            ]);

            // Si la contraseña se va a actualizar, hashearla
            if (isset($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            }

            $user->update($validated);

            return response()->json($user, 200); // Retorna 200 OK para actualización exitosa

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Datos de actualización no válidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error interno del servidor al actualizar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un usuario.
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], 200); // Retorna 200 OK
    }

    /**
     * Envía el enlace de restablecimiento de contraseña.
     * Este método es llamado por la API para solicitar el envío del correo.
     * Heredado de SendsPasswordResetEmails.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // El trait SendsPasswordResetEmails ya tiene este método.
        // Asegúrate de que las respuestas sean JSON.
        try {
            $this->validateEmail($request); // Método del trait
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'El correo electrónico proporcionado no es válido.',
                'errors' => $e->errors()
            ], 422);
        }

        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );

        // Si la respuesta es un error del 'broker' (ej. usuario no encontrado, o error en cola de correos)
        // Laravel usa claves de traducción para estos mensajes.
        if ($response !== Password::RESET_LINK_SENT) {
            return response()->json(['message' => trans($response)], 400); // Usamos 400 Bad Request
        }

        return response()->json(['message' => trans($response)], 200); // 200 OK
    }

    /**
     * Restablece la contraseña del usuario dado utilizando el token.
     * Este método es llamado por la página HTML.
     * Heredado de ResetsPasswords.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reset(Request $request)
    {
        // El trait ResetsPasswords ya tiene este método.
        // Asegúrate de que las respuestas sean JSON.
        try {
            $request->validate($this->rules(), $this->validationErrorMessages());
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación al restablecer la contraseña.',
                'errors' => $e->errors()
            ], 422);
        }

        $response = $this->broker()->reset(
            $this->credentials($request), function ($user, $password) {
                $this->resetPassword($user, $password);
            }
        );

        // Si la respuesta es un error del 'broker' (ej. token inválido/expirado, email no coincide)
        if ($response !== Password::PASSWORD_RESET) {
            return response()->json(['message' => trans($response)], 400); // Usamos 400 Bad Request
        }

        return response()->json(['message' => trans($response)], 200); // 200 OK
    }

    /**
     * Obtiene las reglas de validación para el restablecimiento de contraseña.
     * Sobreescribe el método del trait ResetsPasswords.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ];
    }

    /**
     * Obtiene los mensajes de error de validación para el restablecimiento de contraseña.
     * Sobreescribe el método del trait ResetsPasswords.
     *
     * @return array
     */
    protected function validationErrorMessages()
    {
        return [
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico no es una dirección de correo válida.',
            'token.required' => 'El token de restablecimiento es obligatorio.',
        ];
    }

    /**
     * Obtiene la respuesta para un restablecimiento de contraseña exitoso.
     * Sobreescribe el método del trait ResetsPasswords.
     * Simplemente retorna un JSON con el mensaje de éxito.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendResetResponse(Request $request, $response)
    {
        return response()->json(['message' => trans($response)], 200);
    }

    /**
     * Obtiene la respuesta para un restablecimiento de contraseña fallido.
     * Sobreescribe el método del trait ResetsPasswords.
     * Simplemente retorna un JSON con el mensaje de error.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendResetFailedResponse(Request $request, $response)
    {
        return response()->json(['message' => trans($response)], 400);
    }

    /**
     * Obtiene la respuesta para un enlace de restablecimiento de contraseña exitoso.
     * Sobreescribe el método del trait SendsPasswordResetEmails.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendResetLinkResponse(Request $request, $response)
    {
        return response()->json(['message' => trans($response)], 200);
    }

    /**
     * Obtiene la respuesta para un enlace de restablecimiento de contraseña fallido.
     * Sobreescribe el método del trait SendsPasswordResetEmails.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        return response()->json(['message' => trans($response)], 400);
    }

    /**
     * Obtiene el "password broker".
     * Sobreescribe el método de ambos traits.
     *
     * @return \Illuminate\Contracts\Auth\Passwords\PasswordBroker
     */
    public function broker()
    {
        return Password::broker();
    }

    // Buscar usuarios por nombre (Funciona)
    public function buscarPorNombre(Request $request)
    {
        $nombre = $request->query('nombre');
        $usuarios = User::where('name', 'like', "%$nombre%")->get();
        return response()->json($usuarios);
    }
}