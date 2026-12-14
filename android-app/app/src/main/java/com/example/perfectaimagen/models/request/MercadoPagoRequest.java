package com.example.perfectaimagen.models.request;

import com.google.gson.annotations.SerializedName;

public class MercadoPagoRequest {
    
    @SerializedName("product_id")
    private int productId;
    
    @SerializedName("title")
    private String title;
    
    @SerializedName("price")
    private double price;
    
    @SerializedName("quantity")
    private int quantity;
    
    @SerializedName("currency")
    private String currency;
    
    public MercadoPagoRequest(int productId, String title, double price, int quantity) {
        this.productId = productId;
        this.title = title;
        this.price = price;
        this.quantity = quantity;
        this.currency = "ARS";
    }
    
    // Getters
    public int getProductId() { return productId; }
    public String getTitle() { return title; }
    public double getPrice() { return price; }
    public int getQuantity() { return quantity; }
    public String getCurrency() { return currency; }
} 