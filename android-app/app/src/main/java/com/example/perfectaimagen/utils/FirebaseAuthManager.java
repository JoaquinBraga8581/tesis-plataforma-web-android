package com.example.perfectaimagen.utils;

import android.content.Context;
import android.util.Log;

import com.google.android.gms.auth.api.signin.GoogleSignInAccount;
import com.google.android.gms.common.api.ApiException;
import com.google.android.gms.tasks.Task;
import com.google.firebase.auth.AuthCredential;
import com.google.firebase.auth.FirebaseAuth;
import com.google.firebase.auth.FirebaseUser;
import com.google.firebase.auth.GoogleAuthProvider;

public class FirebaseAuthManager {
    private static final String TAG = "FirebaseAuthManager";
    private FirebaseAuth mAuth;
    private Context context;

    public interface FirebaseAuthCallback {
        void onSuccess(FirebaseUser user);
        void onError(String error);
    }

    public FirebaseAuthManager(Context context) {
        this.context = context;
        mAuth = FirebaseAuth.getInstance();
    }

    /**
     * Autentica al usuario con Google usando Firebase
     */
    public void signInWithGoogle(GoogleSignInAccount account, FirebaseAuthCallback callback) {
        Log.d(TAG, "Iniciando autenticación con Firebase usando Google");
        
        AuthCredential credential = GoogleAuthProvider.getCredential(account.getIdToken(), null);
        
        mAuth.signInWithCredential(credential)
                .addOnCompleteListener(task -> {
                    if (task.isSuccessful()) {
                        // Sign in success, update UI with the signed-in user's information
                        Log.d(TAG, "signInWithCredential:success");
                        FirebaseUser user = mAuth.getCurrentUser();
                        callback.onSuccess(user);
                    } else {
                        // If sign in fails, display a message to the user.
                        Log.w(TAG, "signInWithCredential:failure", task.getException());
                        String errorMessage = "Error en la autenticación con Firebase";
                        
                        if (task.getException() != null) {
                            errorMessage = task.getException().getMessage();
                        }
                        
                        callback.onError(errorMessage);
                    }
                });
    }

    /**
     * Obtiene el usuario actual de Firebase
     */
    public FirebaseUser getCurrentUser() {
        return mAuth.getCurrentUser();
    }

    /**
     * Verifica si hay un usuario autenticado
     */
    public boolean isUserSignedIn() {
        return mAuth.getCurrentUser() != null;
    }

    /**
     * Cierra la sesión de Firebase
     */
    public void signOut() {
        mAuth.signOut();
        Log.d(TAG, "Usuario desconectado de Firebase");
    }

    /**
     * Obtiene el token de ID de Firebase para el usuario actual
     */
    public void getIdToken(FirebaseAuthCallback callback) {
        FirebaseUser user = mAuth.getCurrentUser();
        if (user != null) {
            user.getIdToken(true)
                    .addOnCompleteListener(task -> {
                        if (task.isSuccessful()) {
                            String idToken = task.getResult().getToken();
                            Log.d(TAG, "Token obtenido exitosamente");
                            // Aquí podrías usar el token para autenticarte con tu backend
                            callback.onSuccess(user);
                        } else {
                            Log.e(TAG, "Error obteniendo token", task.getException());
                            callback.onError("Error obteniendo token de Firebase");
                        }
                    });
        } else {
            callback.onError("No hay usuario autenticado");
        }
    }
} 