# 🔐 Laravel JWT Authentication + Refresh Tokens

Este proyecto implementa un sistema de autenticación usando JWT (JSON Web Tokens) con la librería tymon/jwt-auth, incluyendo soporte para Refresh Tokens personalizados almacenados en base de datos.

## 🚀 Características
- Login con JWT
- Endpoint /me para obtener usuario autenticado
- Refresh de Access Token mediante Refresh Token
- Logout con invalidación de tokens
- Refresh Tokens persistidos en base de datos
- Expiración configurable de Refresh Tokens

### 📦 Tecnologías utilizadas
Laravel
tymon/jwt-auth
MySQL
PHP

### ⚙️ Instalación
1. Clonar el repositorio

```
    git clone <repo-url>

    cd <project>
```
2. Instalar dependencias
```
    composer install
```
3. Configurar variables de entorno

```
    php artisan key:generate
```
4. Generar secret JWT

```
    php artisan jwt:secret
```
5. Ejecutar migraciones
```
    php artisan migrate
```
### 🗂️ Estructura de autenticación

El sistema utiliza:

- **Access Token (JWT)** → corto plazo
- **Refresh Token (DB)** → largo plazo (7 días)

### 🛠️ Endpoints
#### 🔑 Login
```
    POST /api/login
```
##### Body:

```
{
  "email": "user@example.com",
  "password": "password"
}
```

##### Response:

```
{
  "access_token": "jwt_token",
  "token_type": "bearer",
  "token_refresh": "refresh_token"
}
```
#### 👤 Obtener usuario autenticado
```
    GET /api/me
```
##### Headers:
```
    Authorization: Bearer {access_token}
```
#### 🔄 Refresh Token
```
    POST /api/refresh
```
##### Body:
```
{
  "token_refresh": "refresh_token"
}
```

##### Response:
```
{
  "access_token": "new_jwt",
  "token_refresh": "new_refresh_token"
}
```
#### 🚪 Logout
```
    POST /api/logout
```
##### Headers:
```
    Authorization: Bearer {access_token}
```
##### Acciones:

- Invalida el JWT
- Elimina todos los refresh tokens del usuario

### 🔐 Middleware

Las siguientes rutas están protegidas con:
```
Route::middleware(['auth:api'])->group(function () {
    Route::get("/me", [AuthController::class, "me"]);
    Route::post("/logout", [AuthController::class, "logout"]);
});
```

### 🧠 Lógica del sistema

#### ✔️ Login
- Valida credenciales
- Genera JWT
- Genera Refresh Token en DB

#### ✔️ Refresh
- Verifica existencia del token
- Verifica expiración
- Elimina token usado
- Genera nuevo Access Token
- Genera nuevo Refresh Token

#### ✔️ Logout
- Guarda user_id antes del logout
- Invalida JWT
- Borra todos los refresh tokens del usuario

### 🗄️ Migración: Refresh Tokens

```
Schema::create('refresh_tokens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string("token")->unique();
    $table->timestamp("expires_in");
    $table->timestamps();
});
```

### 🧩 Método clave: creación de Refresh Token
```
private function createRefreshToken($user): string
{
    $refreshToken = RefreshToken::create([
        'user_id' => $user->id,
        'token' => Str::random(60),
        'expires_in' => Carbon::now()->addDays(7)
    ]);

    return $refreshToken->token;
}
```
### ⚠️ Consideraciones de seguridad
- Los Refresh Tokens:
    - Son únicos (unique)
    - Tienen expiración
    - Se eliminan al usarse (rotación)
- Se recomienda:
    - Guardarlos en cookies httpOnly (frontend)
    - Usar HTTPS en producción

### 👨‍💻 Autor

**Leonel** – Desarrollador Backend  

Apasionado por el desarrollo de APIs y buenas prácticas como MVC y SOLID.  
Actualmente enfocado en Laravel, autenticación con JWT y arquitectura limpia.

- 🌐 Portfolio: https://silveraleonel.netlify.app/
- 💼 LinkedIn: https://www.linkedin.com/in/leodv/
- 📧 Email: leonelsilvera9@gmail.com

Desarrollado como práctica de autenticación avanzada con Laravel + JWT.