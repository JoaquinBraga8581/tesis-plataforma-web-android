package com.example.perfectaimagen.utils;

import android.content.Context;
import android.content.Intent;
import android.util.Log;

import com.example.perfectaimagen.ui.activities.LoginActivity;
import com.example.perfectaimagen.ui.activities.MainActivity;
import com.google.firebase.auth.FirebaseAuth;
import com.google.firebase.auth.FirebaseUser;

public class AuthStateListener {
    private static final String TAG = "AuthStateListener";
    private FirebaseAuth.AuthStateListener authStateListener;
    private Context context;

    public AuthStateListener(Context context) {
        this.context = context;
        setupAuthStateListener();
    }

    private void setupAuthStateListener() {
        authStateListener = new FirebaseAuth.AuthStateListener() {
            @Override
            public void onAuthStateChanged(FirebaseAuth firebaseAuth) {
                FirebaseUser user = firebaseAuth.getCurrentUser();
                if (user != null) {
                    // Usuario está autenticado
                    Log.d(TAG, "Usuario autenticado: " + user.getUid());
                    handleUserAuthenticated(user);
                } else {
                    // Usuario no está autenticado
                    Log.d(TAG, "Usuario no autenticado");
                    handleUserNotAuthenticated();
                }
            }
        };
    }

    private void handleUserAuthenticated(FirebaseUser user) {
        // Aquí puedes agregar lógica adicional cuando el usuario está autenticado
        // Por ejemplo, verificar si el usuario existe en tu backend
        Log.d(TAG, "Manejando usuario autenticado: " + user.getEmail());
    }

    private void handleUserNotAuthenticated() {
        // Redirigir al login si no está autenticado
        Log.d(TAG, "Redirigiendo al login");
        Intent intent = new Intent(context, LoginActivity.class);
        intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        context.startActivity(intent);
    }

    public void startListening() {
        FirebaseAuth.getInstance().addAuthStateListener(authStateListener);
        Log.d(TAG, "AuthStateListener iniciado");
    }

    public void stopListening() {
        if (authStateListener != null) {
            FirebaseAuth.getInstance().removeAuthStateListener(authStateListener);
            Log.d(TAG, "AuthStateListener detenido");
        }
    }

    public boolean isUserAuthenticated() {
        return FirebaseAuth.getInstance().getCurrentUser() != null;
    }

    public FirebaseUser getCurrentUser() {
        return FirebaseAuth.getInstance().getCurrentUser();
    }
} 