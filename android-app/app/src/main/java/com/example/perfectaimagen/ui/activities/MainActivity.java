package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.os.Bundle;
import android.view.Menu;
import android.view.MenuItem;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.utils.SessionManager;
import com.example.perfectaimagen.utils.AuthStateListener;
import com.example.perfectaimagen.utils.FirebaseAuthManager;
import com.google.android.material.bottomnavigation.BottomNavigationView;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.navigation.NavController;
import androidx.navigation.Navigation;
import androidx.navigation.ui.AppBarConfiguration;
import androidx.navigation.ui.NavigationUI;

import com.example.perfectaimagen.databinding.ActivityMainBinding;

public class MainActivity extends AppCompatActivity {

    private ActivityMainBinding binding;
    private SessionManager sessionManager;
    private AuthStateListener authStateListener;
    private FirebaseAuthManager firebaseAuthManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        binding = ActivityMainBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        sessionManager = new SessionManager(this);
        firebaseAuthManager = new FirebaseAuthManager(this);
        authStateListener = new AuthStateListener(this);

        // Verificar autenticación de Firebase
        if (!sessionManager.isLoggedIn()) {
            Intent intent = new Intent(this, LoginActivity.class);
            startActivity(intent);
            finish();
            return;
        }

        // Iniciar el listener de estado de autenticación
        if (firebaseAuthManager.isUserSignedIn()) {
            authStateListener.startListening();
        }
        setupNavigation();
    }

    private void setupNavigation() {
        BottomNavigationView navView = findViewById(R.id.nav_view);
        
        // Configurar navegación
        AppBarConfiguration appBarConfiguration = new AppBarConfiguration.Builder(
                R.id.navigation_home, R.id.navigation_dashboard, R.id.navigation_notifications)
                .build();
        NavController navController = Navigation.findNavController(this, R.id.nav_host_fragment_activity_main);
        // No usar ActionBar ya que el tema es NoActionBar
        NavigationUI.setupWithNavController(binding.navView, navController);

        // Configurar listener para navegación personalizada
        navView.setOnItemSelectedListener(item -> {
            int itemId = item.getItemId();
            
            if (itemId == R.id.navigation_home) {
                // Navegar al Home (fragment)
                navController.navigate(R.id.navigation_home);
                return true;
            } else if (itemId == R.id.navigation_dashboard) {
                // Navegar a Tienda
                Intent intent = new Intent(this, TiendaActivity.class);
                startActivity(intent);
                return true;
            } else if (itemId == R.id.navigation_notifications) {
                // Navegar a Cursos
                Intent intent = new Intent(this, CursosActivity.class);
                startActivity(intent);
                return true;
            }
            
            return false;
        });
    }

    @Override
    public boolean onCreateOptionsMenu(Menu menu) {
        getMenuInflater().inflate(R.menu.main_menu, menu);
        return true;
    }

    @Override
    public boolean onOptionsItemSelected(@NonNull MenuItem item) {
        int itemId = item.getItemId();
        
        if (itemId == R.id.action_profile) {
        } else if (itemId == R.id.action_logout) {
            // Cerrar sesión de Firebase y del backend
            firebaseAuthManager.signOut();
            sessionManager.logout();
            Intent intent = new Intent(this, LoginActivity.class);
            startActivity(intent);
            finish();
            return true;
        }
        
        return super.onOptionsItemSelected(item);
    }

    @Override
    protected void onDestroy() {
        super.onDestroy();
        // Detener el listener de autenticación
        if (authStateListener != null) {
            authStateListener.stopListening();
        }
    }
}