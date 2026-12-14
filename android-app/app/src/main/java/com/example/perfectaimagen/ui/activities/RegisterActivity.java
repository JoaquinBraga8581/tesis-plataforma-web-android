package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.ImageButton;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.viewpager2.widget.ViewPager2;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.models.request.RegisterRequest;
import com.example.perfectaimagen.repositories.AuthRepository;
import com.example.perfectaimagen.ui.adapters.RegisterPagerAdapter;
import com.example.perfectaimagen.ui.fragments.RegisterStep1Fragment;
import com.example.perfectaimagen.ui.fragments.RegisterStep2Fragment;
import com.example.perfectaimagen.models.User;

public class RegisterActivity extends AppCompatActivity {

    private ViewPager2 viewPager;
    private RegisterPagerAdapter pagerAdapter;
    private Button btnPrevious, btnNext, btnRegister;
    private ImageButton btnBack;
    private View step1Indicator, step2Indicator, step3Indicator;
    private TextView step1Label, step2Label, step3Label;
    
    private RegisterStep1Fragment step1Fragment;
    private RegisterStep2Fragment step2Fragment;
    private AuthRepository authRepository;
    
    private int currentStep = 0;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_register);
        
        authRepository = new AuthRepository(this);
        initViews();
        setupViewPager();
        setupListeners();
        updateStepIndicator();
    }

    private void initViews() {
        viewPager = findViewById(R.id.viewPager);
        btnPrevious = findViewById(R.id.btnPrevious);
        btnNext = findViewById(R.id.btnNext);
        btnRegister = findViewById(R.id.btnRegister);
        btnBack = findViewById(R.id.btnBack);
        
        step1Indicator = findViewById(R.id.step1Indicator);
        step2Indicator = findViewById(R.id.step2Indicator);
        step3Indicator = findViewById(R.id.step3Indicator);
        
        step1Label = findViewById(R.id.step1Label);
        step2Label = findViewById(R.id.step2Label);
        step3Label = findViewById(R.id.step3Label);
    }

    private void setupViewPager() {
        pagerAdapter = new RegisterPagerAdapter(this);
        viewPager.setAdapter(pagerAdapter);
        viewPager.setUserInputEnabled(false); // Deshabilitar swipe manual
        
        // Obtener referencias a los fragmentos después de que se creen
        viewPager.registerOnPageChangeCallback(new ViewPager2.OnPageChangeCallback() {
            @Override
            public void onPageSelected(int position) {
                currentStep = position;
                updateStepIndicator();
                updateButtons();
            }
        });
    }

    private void setupListeners() {
        btnBack.setOnClickListener(v -> finish());
        
        btnPrevious.setOnClickListener(v -> {
            if (currentStep > 0) {
                currentStep--;
                viewPager.setCurrentItem(currentStep);
            }
        });
        
        btnNext.setOnClickListener(v -> {
            if (validateCurrentStep()) {
                if (currentStep < pagerAdapter.getItemCount() - 1) {
                    currentStep++;
                    viewPager.setCurrentItem(currentStep);
                }
            }
        });
        
        btnRegister.setOnClickListener(v -> {
            if (validateCurrentStep()) {
                performRegister();
            }
        });
    }

    private boolean validateCurrentStep() {
        if (currentStep == 0) {
            step1Fragment = (RegisterStep1Fragment) getSupportFragmentManager()
                    .findFragmentByTag("f" + pagerAdapter.getItemId(0));
            if (step1Fragment != null) {
                return step1Fragment.validateStep();
            }
        } else if (currentStep == 1) {
            step2Fragment = (RegisterStep2Fragment) getSupportFragmentManager()
                    .findFragmentByTag("f" + pagerAdapter.getItemId(1));
            if (step2Fragment != null) {
                return step2Fragment.validateStep();
            }
        }
        return false;
    }

    private void updateStepIndicator() {
        // Actualizar indicadores
        step1Indicator.setBackgroundResource(currentStep >= 0 ? R.drawable.step_indicator_active : R.drawable.step_indicator_inactive);
        step2Indicator.setBackgroundResource(currentStep >= 1 ? R.drawable.step_indicator_active : R.drawable.step_indicator_inactive);
        step3Indicator.setBackgroundResource(currentStep >= 2 ? R.drawable.step_indicator_active : R.drawable.step_indicator_inactive);
        
        // Actualizar labels
        step1Label.setTextColor(getColor(currentStep >= 0 ? R.color.primary : R.color.gray));
        step2Label.setTextColor(getColor(currentStep >= 1 ? R.color.primary : R.color.gray));
        step3Label.setTextColor(getColor(currentStep >= 2 ? R.color.primary : R.color.gray));
    }

    private void updateButtons() {
        boolean isFirstStep = (currentStep == 0);
        boolean isLastStep = (currentStep == pagerAdapter.getItemCount() - 1);

        btnPrevious.setVisibility(isFirstStep ? View.GONE : View.VISIBLE);
        btnNext.setVisibility(isLastStep ? View.GONE : View.VISIBLE);
        btnRegister.setVisibility(isLastStep ? View.VISIBLE : View.GONE);
    }

    private void performRegister() {
        // Obtener datos de ambos fragmentos
        step1Fragment = (RegisterStep1Fragment) getSupportFragmentManager()
                .findFragmentByTag("f" + pagerAdapter.getItemId(0));
        step2Fragment = (RegisterStep2Fragment) getSupportFragmentManager()
                .findFragmentByTag("f" + pagerAdapter.getItemId(1));
        
        if (step1Fragment == null || step2Fragment == null) {
            Toast.makeText(this, "Error al obtener datos del formulario", Toast.LENGTH_SHORT).show();
            return;
        }

        RegisterRequest request = new RegisterRequest();
        request.setEmail(step1Fragment.getEmail());
        request.setPassword(step1Fragment.getPassword());
        request.setPasswordConfirmation(step1Fragment.getPasswordConfirmation());
        request.setName(step2Fragment.getName());
        request.setSurname(step2Fragment.getSurname());
        request.setTelefono(step2Fragment.getTelefono());

        // Log para debug
        android.util.Log.d("RegisterActivity", "Datos a enviar: " +
                "email=" + request.getEmail() + ", " +
                "name=" + request.getName() + ", " +
                "surname=" + request.getSurname() + ", " +
                "telefono=" + request.getTelefono());

        authRepository.register(request, new ApiCallback<User>() {
            @Override
            public void onSuccess(User user) {
                Toast.makeText(RegisterActivity.this, "Registro exitoso", Toast.LENGTH_SHORT).show();
                Intent intent = new Intent(RegisterActivity.this, MainActivity.class);
                intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                startActivity(intent);
                finish();
            }

            @Override
            public void onError(String error) {
                Toast.makeText(RegisterActivity.this, "Error en el registro: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }
}
