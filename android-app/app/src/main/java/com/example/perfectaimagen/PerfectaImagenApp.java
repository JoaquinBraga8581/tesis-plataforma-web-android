package com.example.perfectaimagen;

import android.app.Application;
import android.util.Log;

import com.google.firebase.FirebaseApp;

public class PerfectaImagenApp extends Application {
    private static final String TAG = "PerfectaImagenApp";

    @Override
    public void onCreate() {
        super.onCreate();
        
        // Inicializar Firebase
        try {
            FirebaseApp.initializeApp(this);
            Log.d(TAG, "Firebase inicializado correctamente");
        } catch (Exception e) {
            Log.e(TAG, "Error inicializando Firebase", e);
        }
    }
} 