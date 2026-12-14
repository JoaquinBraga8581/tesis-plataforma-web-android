# Plataforma Web E-Learning & App Móvil Android — Tesis Final (Analista de Sistemas)

Proyecto final integrador desarrollado para la carrera de **Analista de Sistemas** en **Escuela Multimedial Da Vinci**. Consiste en una arquitectura cliente-servidor completa integrada por una plataforma web + API REST en **PHP (Laravel 12)** y una aplicación móvil nativa para **Android en Java**.

## Arquitectura del Proyecto

- **`web/` — Plataforma Web & Backend REST API (PHP 8.2 / Laravel 12 / MySQL)**
  - Autenticación de usuarios mediante sesiones web, **Laravel Sanctum** (tokens Bearer para API móvil) y **Google OAuth (Socialite)**.
  - Panel de gestión CRUD de cursos, clases en video/PDF, noticias, usuarios y catálogo de productos/servicios.
  - Integración con **Mercado Pago SDK** (creación de preferencias de pago y recepción de webhooks de notificación).
  - Almacenamiento y gestión multimedia en la nube mediante **Cloudinary**.

- **`android-app/` — Aplicación Móvil Nativa (Java / Android SDK 34)**
  - Consumo de API RESTful mediante **Retrofit2**, **OkHttp** y **Gson**.
  - Inicio de sesión nativo con correo/contraseña y **Firebase Authentication / Google Sign-In**.
  - Acceso a cursos adquiridos, perfil de usuario y flujo de compra con **Mercado Pago (Custom Tabs)**.
  - Recomendaciones dinámicas de indumentaria y colorimetría según ubicación y clima en tiempo real conectando **Play Services Location** con **OpenWeatherMap API**.

## Configuración Local

### Backend Web (`web/`)
1. Copiar `web/.env.example` a `web/.env` y configurar credenciales de MySQL, Mercado Pago, Google OAuth y Cloudinary.
2. Instalar dependencias y ejecutar migraciones:
   ```bash
   cd web
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

### App Android (`android-app/`)
1. Copiar `android-app/app/google-services.example.json` a `google-services.json` con la configuración propia de Firebase.
2. Configurar `OPENWEATHERMAP_API_KEY` en `HomeFragment.java` y la URL del servidor en `RetrofitClient.java`.
3. Abrir `android-app/` en **Android Studio** y sincronizar Gradle.