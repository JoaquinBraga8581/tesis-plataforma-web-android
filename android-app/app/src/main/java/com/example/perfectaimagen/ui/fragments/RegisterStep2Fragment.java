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

public class RegisterStep2Fragment extends Fragment {

    private TextInputLayout tilName, tilSurname, tilTelefono;
    private EditText etName, etSurname, etTelefono;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container, @Nullable Bundle savedInstanceState) {
        View view = inflater.inflate(R.layout.fragment_register_step2, container, false);
        
        initViews(view);
        return view;
    }

    private void initViews(View view) {
        tilName = view.findViewById(R.id.til_name);
        tilSurname = view.findViewById(R.id.til_surname);
        tilTelefono = view.findViewById(R.id.til_telefono);
        
        etName = view.findViewById(R.id.et_name);
        etSurname = view.findViewById(R.id.et_surname);
        etTelefono = view.findViewById(R.id.et_telefono);
    }

    public boolean validateStep() {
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

    public String getName() {
        return etName.getText().toString().trim();
    }

    public String getSurname() {
        return etSurname.getText().toString().trim();
    }

    public String getTelefono() {
        return etTelefono.getText().toString().trim();
    }
} 