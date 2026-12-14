package com.example.perfectaimagen.models.response;

import com.google.gson.annotations.SerializedName;

public class MercadoPagoResponse {
    
    @SerializedName("success")
    private boolean success;
    
    @SerializedName("message")
    private String message;
    
    @SerializedName("preference_id")
    private String preferenceId;
    
    @SerializedName("init_point")
    private String initPoint;
    
    @SerializedName("sandbox_init_point")
    private String sandboxInitPoint;
    
    // Getters
    public boolean isSuccess() { return success; }
    public String getMessage() { return message; }
    public String getPreferenceId() { return preferenceId; }
    public String getInitPoint() { return initPoint; }
    public String getSandboxInitPoint() { return sandboxInitPoint; }
} 