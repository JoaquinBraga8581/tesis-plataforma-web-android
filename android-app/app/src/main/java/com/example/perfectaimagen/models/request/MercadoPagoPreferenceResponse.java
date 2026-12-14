package com.example.perfectaimagen.models.request;

import com.google.gson.annotations.SerializedName;

public class MercadoPagoPreferenceResponse {
    
    @SerializedName("id")
    private String id;
    
    @SerializedName("init_point")
    private String initPoint;
    
    @SerializedName("error")
    private String error;
    
    public MercadoPagoPreferenceResponse() {}
    
    public MercadoPagoPreferenceResponse(String id, String initPoint) {
        this.id = id;
        this.initPoint = initPoint;
    }
    
    // Getters y Setters
    public String getId() {
        return id;
    }
    
    public void setId(String id) {
        this.id = id;
    }
    
    public String getInitPoint() {
        return initPoint;
    }
    
    public void setInitPoint(String initPoint) {
        this.initPoint = initPoint;
    }
    
    public String getError() {
        return error;
    }
    
    public void setError(String error) {
        this.error = error;
    }
    
    public boolean hasError() {
        return error != null && !error.isEmpty();
    }
} 