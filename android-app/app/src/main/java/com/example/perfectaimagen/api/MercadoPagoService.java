package com.example.perfectaimagen.api;

import com.example.perfectaimagen.models.request.MercadoPagoPreferenceRequest;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceResponse;

import retrofit2.Call;
import retrofit2.http.Body;
import retrofit2.http.Header;
import retrofit2.http.POST;

public interface MercadoPagoService {
    
    @POST("api/mercadopago/preference")
    Call<MercadoPagoPreferenceResponse> createPreference(
        @Header("Authorization") String token,
        @Body MercadoPagoPreferenceRequest request
    );
} 