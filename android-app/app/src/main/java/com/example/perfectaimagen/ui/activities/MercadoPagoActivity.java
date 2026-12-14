package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.util.Log;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.browser.customtabs.CustomTabsIntent;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.api.RetrofitClient.RetrofitClient;
import com.example.perfectaimagen.models.Product;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceRequest;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceResponse;
import com.example.perfectaimagen.repositories.MercadoPagoRepository;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;

import java.util.ArrayList;
import java.util.List;

public class MercadoPagoActivity extends AppCompatActivity {
    
    private static final String TAG = "MercadoPagoActivity";
    private MercadoPagoRepository mercadoPagoRepository;
    private SessionManager sessionManager;
    
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_mercado_pago);
        
        // Inicializar repositorio y session manager
        mercadoPagoRepository = new MercadoPagoRepository(RetrofitClient.getMercadoPagoService());
        sessionManager = new SessionManager(this);
        
        // Obtener datos del intent
        Product product = getIntent().getParcelableExtra("product");
        String cursoId = getIntent().getStringExtra("curso_id");
        
        Log.d(TAG, "Product recibido: " + (product != null ? "NO NULL" : "NULL"));
        Log.d(TAG, "CursoId recibido: " + cursoId);
        
        if (product != null) {
            Log.d(TAG, "Product details - ID: " + product.getId() + 
                      ", Name: " + product.getName() + 
                      ", Price: " + product.getPrice());
        }
        
        if (product != null && cursoId != null) {
            createMercadoPagoPreference(product, cursoId);
        } else {
            String errorMsg = "Error: ";
            if (product == null) errorMsg += "Producto es null. ";
            if (cursoId == null) errorMsg += "CursoId es null. ";
            
            Log.e(TAG, errorMsg);
            Toast.makeText(this, errorMsg, Toast.LENGTH_SHORT).show();
            finish();
        }
    }
    
    private void createMercadoPagoPreference(Product product, String cursoId) {
        // Crear lista de productos
        List<MercadoPagoPreferenceRequest.ProductItem> products = new ArrayList<>();
        
        // Asegurar que description no sea null
        String description = product.getDescription();
        if (description == null || description.trim().isEmpty()) {
            description = "Compra de producto desde app";
        }
        
        products.add(new MercadoPagoPreferenceRequest.ProductItem(
            product.getName(),
            1,
            product.getPrice(),
            description,
            product.getImageUrl(),
            "ARS" // Moneda argentina
        ));
        
        // Crear datos del pagador
        MercadoPagoPreferenceRequest.Payer payer = new MercadoPagoPreferenceRequest.Payer(
            sessionManager.getUserName(),
            sessionManager.getUserSurname(),
            sessionManager.getUserEmail()
        );
        
        // Crear preferencia
        mercadoPagoRepository.createPreference(
            sessionManager.getToken(),
            products,
            payer,
            cursoId,
            new ApiCallback<MercadoPagoPreferenceResponse>() {
                @Override
                public void onSuccess(MercadoPagoPreferenceResponse response) {
                    Log.d(TAG, "Preferencia creada: " + response.getId());
                    openMercadoPagoCheckout(response.getInitPoint());
                }
                
                @Override
                public void onError(String error) {
                    Log.e(TAG, "Error al crear preferencia: " + error);
                    Toast.makeText(MercadoPagoActivity.this, 
                        "Error al crear preferencia: " + error, Toast.LENGTH_LONG).show();
                    finish();
                }
            }
        );
    }
    
    private void openMercadoPagoCheckout(String initPoint) {
        try {
            // Configurar Custom Tabs
            CustomTabsIntent.Builder builder = new CustomTabsIntent.Builder();
            builder.setToolbarColor(getResources().getColor(R.color.primary));
            builder.setShowTitle(true);
            
            CustomTabsIntent customTabsIntent = builder.build();
            customTabsIntent.launchUrl(this, Uri.parse(initPoint));
            
        } catch (Exception e) {
            Log.e(TAG, "Error al abrir MercadoPago: " + e.getMessage());
            Toast.makeText(this, "Error al abrir MercadoPago", Toast.LENGTH_SHORT).show();
            finish();
        }
    }
    
    @Override
    protected void onResume() {
        super.onResume();
        // Aquí podrías verificar el estado del pago si es necesario
        // Por ahora, simplemente cerramos la actividad
        finish();
    }
} 