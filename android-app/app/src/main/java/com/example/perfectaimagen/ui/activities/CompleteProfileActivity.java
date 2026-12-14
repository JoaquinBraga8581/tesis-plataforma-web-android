package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.ImageButton;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.models.User;
import com.example.perfectaimagen.repositories.AuthRepository;
import com.google.android.material.button.MaterialButton;
import com.google.android.material.textfield.TextInputEditText;
import com.google.android.material.textfield.TextInputLayout;

public class CompleteProfileActivity extends AppCompatActivity {

    private TextInputLayout tilName, tilSurname, tilTelefono;
    private TextInputEditText etName, etSurname, etTelefono;
    private MaterialButton btnCompleteProfile;
    private ImageButton btnBack;
    private AuthRepository authRepository;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_complete_profile);
        
        authRepository = new AuthRepository(this);
        initViews();
        setupListeners();
    }

    private void initViews() {
        tilName = findViewById(R.id.til_name);
        tilSurname = findViewById(R.id.til_surname);
        tilTelefono = findViewById(R.id.til_telefono);
        
        etName = findViewById(R.id.et_name);
        etSurname = findViewById(R.id.et_surname);
        etTelefono = findViewById(R.id.et_telefono);
        
        btnCompleteProfile = findViewById(R.id.btn_complete_profile);
        btnBack = findViewById(R.id.btnBack);
    }

    private void setupListeners() {
        btnBack.setOnClickListener(v -> finish());
        
        btnCompleteProfile.setOnClickListener(v -> {
            if (validateForm()) {
                completeProfile();
            }
        });
    }

    private boolean validateForm() {
        boolean isValid = true;
        
        // Validar nombre
        String name = etName.getText().toString().trim();
        if (name.isEmpty()) {
            tilName.setError("El nombre es requerido");
            isValid = false;
        } else {
            tilName.setError(null);
        }

        // Validar apellido
        String surname = etSurname.getText().toString().trim();
        if (surname.isEmpty()) {
            tilSurname.setError("El apellido es requerido");
            isValid = false;
        } else {
            tilSurname.setError(null);
        }

        // Validar teléfono (opcional)
        String telefono = etTelefono.getText().toString().trim();
        if (!telefono.isEmpty() && telefono.length() < 8) {
            tilTelefono.setError("Ingresa un teléfono válido");
            isValid = false;
        } else {
            tilTelefono.setError(null);
        }

        return isValid;
    }

    private void completeProfile() {
        String name = etName.getText().toString().trim();
        String surname = etSurname.getText().toString().trim();
        String telefono = etTelefono.getText().toString().trim();

        // Mostrar progreso
        btnCompleteProfile.setEnabled(false);
        btnCompleteProfile.setText("Actualizando...");

        // Actualizar perfil en el backend
        authRepository.updateProfile(name, surname, telefono, new ApiCallback<User>() {
            @Override
            public void onSuccess(User user) {
                Toast.makeText(CompleteProfileActivity.this, "Perfil actualizado exitosamente", Toast.LENGTH_SHORT).show();
                
                // Navegar a la pantalla principal
                Intent intent = new Intent(CompleteProfileActivity.this, MainActivity.class);
                intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                startActivity(intent);
                finish();
            }

            @Override
            public void onError(String error) {
                btnCompleteProfile.setEnabled(true);
                btnCompleteProfile.setText("Completar Perfil");
                Toast.makeText(CompleteProfileActivity.this, "Error al actualizar perfil: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }
} 