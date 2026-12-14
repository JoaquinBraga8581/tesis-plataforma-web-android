package com.example.perfectaimagen.repositories;

import com.example.perfectaimagen.api.MercadoPagoService;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceRequest;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceResponse;
import com.example.perfectaimagen.utils.ApiCallback;

import java.util.List;

import retrofit2.Response;

public class MercadoPagoRepository {
    
    private final MercadoPagoService mercadoPagoService;
    
    public MercadoPagoRepository(MercadoPagoService mercadoPagoService) {
        this.mercadoPagoService = mercadoPagoService;
    }
    
    public void createPreference(String token, 
                                List<MercadoPagoPreferenceRequest.ProductItem> products,
                                MercadoPagoPreferenceRequest.Payer payer,
                                String cursoId,
                                ApiCallback<MercadoPagoPreferenceResponse> callback) {
        
        MercadoPagoPreferenceRequest request = new MercadoPagoPreferenceRequest(products, payer, cursoId);
        
        android.util.Log.d("MercadoPagoRepository", "Token a enviar: Bearer " + token);
        
        mercadoPagoService.createPreference("Bearer " + token, request)
                .enqueue(new retrofit2.Callback<MercadoPagoPreferenceResponse>() {
                    @Override
                    public void onResponse(retrofit2.Call<MercadoPagoPreferenceResponse> call, 
                                         Response<MercadoPagoPreferenceResponse> response) {
                        if (response.isSuccessful() && response.body() != null) {
                            MercadoPagoPreferenceResponse preferenceResponse = response.body();
                            if (preferenceResponse.hasError()) {
                                callback.onError(preferenceResponse.getError());
                            } else {
                                callback.onSuccess(preferenceResponse);
                            }
                        } else {
                            callback.onError("Error al crear preferencia: " + response.code());
                        }
                    }
                    
                    @Override
                    public void onFailure(retrofit2.Call<MercadoPagoPreferenceResponse> call, Throwable t) {
                        callback.onError("Error de conexión: " + t.getMessage());
                    }
                });
    }
} 