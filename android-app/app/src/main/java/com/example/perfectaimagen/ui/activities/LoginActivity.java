package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ProgressBar;
import android.widget.Toast;
import com.bumptech.glide.Glide;
import android.widget.ImageView;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AppCompatActivity;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.User;
import com.example.perfectaimagen.repositories.AuthRepository;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.FirebaseAuthManager;
import com.google.android.gms.auth.api.signin.GoogleSignIn;
import com.google.android.gms.auth.api.signin.GoogleSignInAccount;
import com.google.android.gms.auth.api.signin.GoogleSignInClient;
import com.google.android.gms.auth.api.signin.GoogleSignInOptions;
import com.google.android.gms.common.api.ApiException;
import com.google.android.gms.tasks.Task;
import com.google.android.material.button.MaterialButton;
import com.google.firebase.auth.FirebaseUser;

public class LoginActivity extends AppCompatActivity {
    private static final int RC_SIGN_IN = 9001;
    
    private EditText etEmail, etPassword;
    private MaterialButton btnLogin, btnGoogleSignIn, btnRegister;
    private ProgressBar progressBar;

    private AuthRepository authRepository;
    private GoogleSignInClient mGoogleSignInClient;
    private FirebaseAuthManager firebaseAuthManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_login);

        // Inicializar vistas
        etEmail = findViewById(R.id.et_email);
        etPassword = findViewById(R.id.et_password);
        btnLogin = findViewById(R.id.btn_login);
        btnGoogleSignIn = findViewById(R.id.btn_google_sign_in);
        btnRegister = findViewById(R.id.btn_register);
        progressBar = findViewById(R.id.progress_bar);
        
        // Inicializar logo con Glide
        ImageView imageView = findViewById(R.id.logo);
        String imageUrl = "https://res.cloudinary.com/dnqsvc1nz/image/upload/v1752259186/logo_ecqout.jpg";
        Glide.with(this).load(imageUrl).into(imageView);

        // Inicializar repositorio
        authRepository = new AuthRepository(this);

        // Inicializar Firebase Auth Manager
        firebaseAuthManager = new FirebaseAuthManager(this);

        // Configurar Google Sign-In
        configureGoogleSignIn();

        // Configurar listeners
        btnLogin.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                login();
            }
        });

        btnGoogleSignIn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                // Verificar si estamos en un emulador
                if (android.os.Build.FINGERPRINT.startsWith("generic") ||
                    android.os.Build.FINGERPRINT.startsWith("unknown") ||
                    android.os.Build.MODEL.contains("google_sdk") ||
                    android.os.Build.MODEL.contains("Emulator") ||
                    android.os.Build.MODEL.contains("Android SDK built for x86") ||
                    android.os.Build.MANUFACTURER.contains("Genymotion") ||
                    (android.os.Build.BRAND.startsWith("generic") && android.os.Build.DEVICE.startsWith("generic")) ||
                    "google_sdk".equals(android.os.Build.PRODUCT)) {
                    
                    android.util.Log.d("LoginActivity", "Ejecutando en emulador");
                    Toast.makeText(LoginActivity.this, "Google Sign-In puede no funcionar correctamente en emulador", Toast.LENGTH_LONG).show();
                }
                
                signInWithGoogle();
            }
        });

        btnRegister.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                // Navegar a la pantalla de registro
                Intent intent = new Intent(LoginActivity.this, RegisterActivity.class);
                startActivity(intent);
            }
        });
    }

  
private void configureGoogleSignIn() {
    try {
        // Configurar opciones de Google Sign-In
        GoogleSignInOptions gso = new GoogleSignInOptions.Builder(GoogleSignInOptions.DEFAULT_SIGN_IN)
                .requestEmail()
                .requestId()
                .requestProfile()
                .requestIdToken("1054687163764-bhejq1u3vlfnne65s35cmlk0628t0tmp.apps.googleusercontent.com") // Web Client ID correcto
                .build();

        // Construir cliente de Google Sign-In
        mGoogleSignInClient = GoogleSignIn.getClient(this, gso);
        
        // Log para debug
        android.util.Log.d("LoginActivity", "Google Sign-In configurado con Web Client ID: 1054687163764-bhejq1u3vlfnne65s35cmlk0628t0tmp.apps.googleusercontent.com");
        
        // Verificar si Google Play Services está disponible
        if (!isGooglePlayServicesAvailable()) {
            android.util.Log.e("LoginActivity", "Google Play Services no está disponible");
        }
    } catch (Exception e) {
        android.util.Log.e("LoginActivity", "Error configurando Google Sign-In", e);
    }
}
    
    private boolean isGooglePlayServicesAvailable() {
        int resultCode = com.google.android.gms.common.GoogleApiAvailability.getInstance().isGooglePlayServicesAvailable(this);
        android.util.Log.d("LoginActivity", "Google Play Services result code: " + resultCode);
        
        // Información detallada sobre el estado de Google Play Services
        String statusMessage = "";
        switch (resultCode) {
            case com.google.android.gms.common.ConnectionResult.SUCCESS:
                statusMessage = "SUCCESS";
                break;
            case com.google.android.gms.common.ConnectionResult.SERVICE_MISSING:
                statusMessage = "SERVICE_MISSING";
                break;
            case com.google.android.gms.common.ConnectionResult.SERVICE_VERSION_UPDATE_REQUIRED:
                statusMessage = "SERVICE_VERSION_UPDATE_REQUIRED";
                break;
            case com.google.android.gms.common.ConnectionResult.SERVICE_DISABLED:
                statusMessage = "SERVICE_DISABLED";
                break;
            default:
                statusMessage = "UNKNOWN_ERROR";
                break;
        }
        android.util.Log.d("LoginActivity", "Google Play Services status: " + statusMessage);
        
        return resultCode == com.google.android.gms.common.ConnectionResult.SUCCESS;
    }

    private void signInWithGoogle() {
        android.util.Log.d("LoginActivity", "Iniciando Google Sign-In");
        
        // Verificar Google Play Services
        if (!isGooglePlayServicesAvailable()) {
            Toast.makeText(this, "Google Play Services no está disponible", Toast.LENGTH_LONG).show();
            return;
        }
        
        // Mostrar progreso
        progressBar.setVisibility(View.VISIBLE);
        btnLogin.setEnabled(false);
        btnGoogleSignIn.setEnabled(false);
        btnRegister.setEnabled(false);

        // Iniciar el proceso de sign-in con Google
        Intent signInIntent = mGoogleSignInClient.getSignInIntent();
        android.util.Log.d("LoginActivity", "Intent de Google Sign-In creado");
        startActivityForResult(signInIntent, RC_SIGN_IN);
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        super.onActivityResult(requestCode, resultCode, data);

        // Resultado del intent de Google Sign-In
        if (requestCode == RC_SIGN_IN) {
            Task<GoogleSignInAccount> task = GoogleSignIn.getSignedInAccountFromIntent(data);
            handleSignInResult(task);
        }
    }

    private void handleSignInResult(Task<GoogleSignInAccount> completedTask) {
        try {
            GoogleSignInAccount account = completedTask.getResult(ApiException.class);
            // Sign-in exitoso
            onGoogleSignInSuccess(account);
        } catch (ApiException e) {
            // Sign-in fallido
            progressBar.setVisibility(View.GONE);
            btnLogin.setEnabled(true);
            btnGoogleSignIn.setEnabled(true);
            btnRegister.setEnabled(true);
            
            String errorMessage = "Error en el inicio de sesión con Google";
            android.util.Log.e("LoginActivity", "Google Sign-In error: " + e.getStatusCode() + " - " + e.getStatusMessage());
            android.util.Log.e("LoginActivity", "Error details: " + e.toString());
            
            // Información adicional para debug
            android.util.Log.d("LoginActivity", "Device info: " + android.os.Build.MODEL + " - " + android.os.Build.MANUFACTURER);
            android.util.Log.d("LoginActivity", "Package name: com.example.perfectaimagen");
            android.util.Log.d("LoginActivity", "Client ID: 1054687163764-su331qg90ptq4m4fcr2kcn73v5m3l19i.apps.googleusercontent.com");
            
            switch (e.getStatusCode()) {
                case 7:
                    errorMessage = "Error de conexión. Verifica tu conexión a internet.";
                    break;
                case 10:
                    errorMessage = "Error de configuración (10). Verifica SHA-1 en Google Cloud Console.";
                    break;
                case 12501:
                    errorMessage = "Inicio de sesión cancelado por el usuario.";
                    break;
                case 12500:
                    errorMessage = "Error en la configuración de Google Sign-In.";
                    break;
                default:
                    errorMessage = "Error en el inicio de sesión con Google: " + e.getStatusCode() + " - " + e.getStatusMessage();
                    break;
            }
            Toast.makeText(this, errorMessage, Toast.LENGTH_LONG).show();
        }
    }

    private void onGoogleSignInSuccess(GoogleSignInAccount account) {
        // Obtener información del usuario de Google
        String googleId = account.getId();
        final String email = account.getEmail();
        String displayName = account.getDisplayName();
        
        // Crear nombre final que será efectivamente final
        final String name = (displayName == null || displayName.isEmpty()) ? 
            email.split("@")[0] : displayName; // Usar parte del email si no hay nombre

        // Mostrar información de debug
        android.util.Log.d("LoginActivity", "Google Sign-In exitoso - ID: " + googleId + ", Email: " + email + ", Name: " + name);
        Toast.makeText(this, "Google Sign-In exitoso: " + email, Toast.LENGTH_SHORT).show();

        // Autenticar con Firebase primero
        firebaseAuthManager.signInWithGoogle(account, new FirebaseAuthManager.FirebaseAuthCallback() {
            @Override
            public void onSuccess(FirebaseUser firebaseUser) {
                android.util.Log.d("LoginActivity", "Firebase autenticación exitosa - UID: " + firebaseUser.getUid());
                
                // Ahora enviar datos al backend con el UID de Firebase
                authRepository.googleLogin(firebaseUser.getUid(), email, name, new ApiCallback<User>() {
                    @Override
                    public void onSuccess(User user) {
                        progressBar.setVisibility(View.GONE);
                        btnLogin.setEnabled(true);
                        btnGoogleSignIn.setEnabled(true);
                        btnRegister.setEnabled(true);

                        Toast.makeText(LoginActivity.this, "¡Bienvenido con Google!", Toast.LENGTH_SHORT).show();
                        
                        // Navegar a la actividad principal
                        Intent intent = new Intent(LoginActivity.this, MainActivity.class);
                        intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                        startActivity(intent);
                        finish();
                    }

                    @Override
                    public void onError(String error) {
                        progressBar.setVisibility(View.GONE);
                        btnLogin.setEnabled(true);
                        btnGoogleSignIn.setEnabled(true);
                        btnRegister.setEnabled(true);
                        Toast.makeText(LoginActivity.this, "Error: " + error, Toast.LENGTH_LONG).show();
                    }
                });
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                btnLogin.setEnabled(true);
                btnGoogleSignIn.setEnabled(true);
                btnRegister.setEnabled(true);
                Toast.makeText(LoginActivity.this, "Error en Firebase: " + error, Toast.LENGTH_LONG).show();
            }
        });
    }

    private void login() {
        String email = etEmail.getText().toString().trim();
        String password = etPassword.getText().toString().trim();

        // Validaciones básicas
        if (email.isEmpty() || password.isEmpty()) {
            Toast.makeText(this, "Por favor completa todos los campos", Toast.LENGTH_SHORT).show();
            return;
        }

        // Mostrar progreso
        progressBar.setVisibility(View.VISIBLE);
        btnLogin.setEnabled(false);
        btnGoogleSignIn.setEnabled(false);
        btnRegister.setEnabled(false);

        // Llamar al repositorio
        authRepository.login(email, password, new ApiCallback<User>() {
            @Override
            public void onSuccess(User user) {
                progressBar.setVisibility(View.GONE);
                btnLogin.setEnabled(true);
                btnGoogleSignIn.setEnabled(true);
                btnRegister.setEnabled(true);

                Toast.makeText(LoginActivity.this, "¡Bienvenido!", Toast.LENGTH_SHORT).show();
                
                // Navegar a la pantalla principal
                Intent intent = new Intent(LoginActivity.this, MainActivity.class);
                startActivity(intent);
                finish();
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                btnLogin.setEnabled(true);
                btnGoogleSignIn.setEnabled(true);
                btnRegister.setEnabled(true);

                Toast.makeText(LoginActivity.this, error, Toast.LENGTH_SHORT).show();
            }
        });
    }
}