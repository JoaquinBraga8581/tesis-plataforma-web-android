package com.example.perfectaimagen.utils;

import android.content.Context;
import android.content.SharedPreferences;

import com.example.perfectaimagen.models.User;

public class SessionManager {
    private static final String PREF_NAME = "PerfectaImagenSession";
    private static final String KEY_TOKEN = "token";
    private static final String KEY_USER_ID = "user_id";
    private static final String KEY_USER_NAME = "user_name";
    private static final String KEY_USER_EMAIL = "user_email";

    private SharedPreferences sharedPreferences;
    private SharedPreferences.Editor editor;
    private Context context;

    public SessionManager(Context context) {
        this.context = context;


        sharedPreferences = context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
        editor = sharedPreferences.edit();
    }

    public void saveToken(String token) {
        editor.putString(KEY_TOKEN, token);
        editor.apply();
    }

    public String getToken() {
        return sharedPreferences.getString(KEY_TOKEN, null);
    }

    public void saveUser(User user) {
        editor.putInt(KEY_USER_ID, user.getId());
        editor.putString(KEY_USER_NAME, user.getName());
        editor.putString(KEY_USER_EMAIL, user.getEmail());
        editor.apply();
    }

    public User getUser() {
        User user = new User();
        user.setId(sharedPreferences.getInt(KEY_USER_ID, 0));
        user.setName(sharedPreferences.getString(KEY_USER_NAME, ""));
        user.setEmail(sharedPreferences.getString(KEY_USER_EMAIL, ""));
        return user;
    }

    public void clearSession() {
        editor.clear();
        editor.apply();
    }

    public void logout() {
        // Aquí puedes limpiar SharedPreferences o cualquier dato de sesión
        // Por ejemplo:
        context.getSharedPreferences("user_session", Context.MODE_PRIVATE)
                .edit().clear().apply();
    }


    public boolean isLoggedIn() {
        return getToken() != null;
    }
    
    public String getUserName() {
        return sharedPreferences.getString(KEY_USER_NAME, "");
    }
    
    public String getUserSurname() {
        // Por ahora retornamos el nombre completo, puedes ajustar según tu modelo
        return sharedPreferences.getString(KEY_USER_NAME, "");
    }
    
    public String getUserEmail() {
        return sharedPreferences.getString(KEY_USER_EMAIL, "");
    }
}