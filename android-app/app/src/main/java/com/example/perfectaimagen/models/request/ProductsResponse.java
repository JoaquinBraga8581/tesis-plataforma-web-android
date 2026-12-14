package com.example.perfectaimagen.models.request;

import com.example.perfectaimagen.models.Product;
import com.google.gson.annotations.SerializedName;

import java.util.List;

public class ProductsResponse {
    @SerializedName("success")
    private boolean success;
    
    @SerializedName("products")
    private ProductsData products;

    public static class ProductsData {
        @SerializedName("current_page")
        private int currentPage;
        
        @SerializedName("data")
        private List<Product> data;
        
        @SerializedName("total")
        private int total;

        public int getCurrentPage() {
            return currentPage;
        }

        public void setCurrentPage(int currentPage) {
            this.currentPage = currentPage;
        }

        public List<Product> getData() {
            return data;
        }

        public void setData(List<Product> data) {
            this.data = data;
        }

        public int getTotal() {
            return total;
        }

        public void setTotal(int total) {
            this.total = total;
        }
    }

    public boolean isSuccess() {
        return success;
    }

    public void setSuccess(boolean success) {
        this.success = success;
    }

    public ProductsData getProducts() {
        return products;
    }

    public void setProducts(ProductsData products) {
        this.products = products;
    }
} 