package com.example.perfectaimagen.models.request;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class MercadoPagoPreferenceRequest {
    
    @SerializedName("product")
    private List<ProductItem> products;
    
    @SerializedName("payer")
    private Payer payer;
    
    @SerializedName("curso_id")
    private String cursoId;
    
    public MercadoPagoPreferenceRequest(List<ProductItem> products, Payer payer, String cursoId) {
        this.products = products;
        this.payer = payer;
        this.cursoId = cursoId;
    }
    
    // Getters y Setters
    public List<ProductItem> getProducts() {
        return products;
    }
    
    public void setProducts(List<ProductItem> products) {
        this.products = products;
    }
    
    public Payer getPayer() {
        return payer;
    }
    
    public void setPayer(Payer payer) {
        this.payer = payer;
    }
    
    public String getCursoId() {
        return cursoId;
    }
    
    public void setCursoId(String cursoId) {
        this.cursoId = cursoId;
    }
    
    // Clases internas
    public static class ProductItem {
        @SerializedName("title")
        private String title;
        
        @SerializedName("quantity")
        private int quantity;
        
        @SerializedName("unit_price")
        private double unitPrice;
        
        @SerializedName("description")
        private String description;
        
        @SerializedName("picture_url")
        private String pictureUrl;
        
        @SerializedName("currency_id")
        private String currencyId;
        
        public ProductItem(String title, int quantity, double unitPrice, String description, String pictureUrl, String currencyId) {
            this.title = title;
            this.quantity = quantity;
            this.unitPrice = unitPrice;
            this.description = description;
            this.pictureUrl = pictureUrl;
            this.currencyId = currencyId;
        }
        
        // Getters y Setters
        public String getTitle() {
            return title;
        }
        
        public void setTitle(String title) {
            this.title = title;
        }
        
        public int getQuantity() {
            return quantity;
        }
        
        public void setQuantity(int quantity) {
            this.quantity = quantity;
        }
        
        public double getUnitPrice() {
            return unitPrice;
        }
        
        public void setUnitPrice(double unitPrice) {
            this.unitPrice = unitPrice;
        }
        
        public String getDescription() {
            return description;
        }
        
        public void setDescription(String description) {
            this.description = description;
        }
        
        public String getPictureUrl() {
            return pictureUrl;
        }
        
        public void setPictureUrl(String pictureUrl) {
            this.pictureUrl = pictureUrl;
        }
        
        public String getCurrencyId() {
            return currencyId;
        }
        
        public void setCurrencyId(String currencyId) {
            this.currencyId = currencyId;
        }
    }
    
    public static class Payer {
        @SerializedName("name")
        private String name;
        
        @SerializedName("surname")
        private String surname;
        
        @SerializedName("email")
        private String email;
        
        public Payer(String name, String surname, String email) {
            this.name = name;
            this.surname = surname;
            this.email = email;
        }
        
        // Getters y Setters
        public String getName() {
            return name;
        }
        
        public void setName(String name) {
            this.name = name;
        }
        
        public String getSurname() {
            return surname;
        }
        
        public void setSurname(String surname) {
            this.surname = surname;
        }
        
        public String getEmail() {
            return email;
        }
        
        public void setEmail(String email) {
            this.email = email;
        }
    }
} 