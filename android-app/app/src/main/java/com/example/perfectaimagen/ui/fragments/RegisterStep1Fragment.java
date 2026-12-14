package com.example.perfectaimagen.ui.fragments;

import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.EditText;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;

import com.example.perfectaimagen.R;
import com.google.android.material.textfield.TextInputLayout;

public class RegisterStep1Fragment extends Fragment {

    private TextInputLayout tilEmail, tilPassword, tilPasswordConfirmation;
    private EditText etEmail, etPassword, etPasswordConfirmation;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container, @Nullable Bundle savedInstanceState) {
        View view = inflater.inflate(R.layout.fragment_register_step1, container, false);
        
        initViews(view);
        return view;
    }

    private void initViews(View view) {
        tilEmail = view.findViewById(R.id.til_email);
        tilPassword = view.findViewById(R.id.til_password);
        tilPasswordConfirmation = view.findViewById(R.id.til_password_confirmation);
        
        etEmail = view.findViewById(R.id.et_email);
        etPassword = view.findViewById(R.id.et_password);
        etPasswordConfirmation = view.findViewById(R.id.et_password_confirmation);
    }

    public boolean validateStep() {
        boolean isValid = true;
        
        // Validar email
        String email = etEmail.getText().toString().trim();
        if (email.isEmpty()) {
            tilEmail.setError("El email es requerido");
            isValid = false;
        } else if (!android.util.Patterns.EMAIL_ADDRESS.matcher(email).matches()) {
            tilEmail.setError("Ingresa un email válido");
            isValid = false;
        } else {
            tilEmail.setError(null);
        }

        // Validar contraseña
        String password = etPassword.getText().toString().trim();
        if (password.isEmpty()) {
            tilPassword.setError("La contraseña es requerida");
            isValid = false;
        } else if (password.length() < 6) {
            tilPassword.setError("La contraseña debe tener al menos 6 caracteres");
            isValid = false;
        } else {
            tilPassword.setError(null);
        }

        // Validar confirmación de contraseña
        String passwordConfirmation = etPasswordConfirmation.getText().toString().trim();
        if (passwordConfirmation.isEmpty()) {
            tilPasswordConfirmation.setError("Confirma tu contraseña");
            isValid = false;
        } else if (!password.equals(passwordConfirmation)) {
            tilPasswordConfirmation.setError("Las contraseñas no coinciden");
            isValid = false;
        } else {
            tilPasswordConfirmation.setError(null);
        }

        return isValid;
    }

    public String getEmail() {
        return etEmail.getText().toString().trim();
    }

    public String getPassword() {
        return etPassword.getText().toString().trim();
    }

    public String getPasswordConfirmation() {
        return etPasswordConfirmation.getText().toString().trim();
    }
} 