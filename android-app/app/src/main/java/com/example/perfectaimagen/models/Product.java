package com.example.perfectaimagen.models;

import android.os.Parcel;
import android.os.Parcelable;
import com.google.gson.annotations.SerializedName;

public class Product implements Parcelable {
    @SerializedName("id")
    private int id;
    
    @SerializedName("nombre")
    private String name;
    
    @SerializedName("descripcion")
    private String description;
    
    @SerializedName("imagen")
    private String imageUrl;
    
    @SerializedName("precio")
    private double price;
    
    @SerializedName("stock")
    private int stock;
    
    @SerializedName("categoria_id")
    private int categoryId;
    
    @SerializedName("modalidad_id")
    private int modalityId;
    
    @SerializedName("is_purchased")
    private boolean isPurchased;

    // Constructor
    public Product() {}

    public Product(int id, String name, String description, String imageUrl, double price) {
        this.id = id;
        this.name = name;
        this.description = description;
        this.imageUrl = imageUrl;
        this.price = price;
        this.isPurchased = false;
    }

    // Constructor Parcelable
    protected Product(Parcel in) {
        id = in.readInt();
        name = in.readString();
        description = in.readString();
        imageUrl = in.readString();
        price = in.readDouble();
        stock = in.readInt();
        categoryId = in.readInt();
        modalityId = in.readInt();
        isPurchased = in.readByte() != 0;
    }

    // Creator para Parcelable
    public static final Creator<Product> CREATOR = new Creator<Product>() {
        @Override
        public Product createFromParcel(Parcel in) {
            return new Product(in);
        }

        @Override
        public Product[] newArray(int size) {
            return new Product[size];
        }
    };

    // Getters
    public int getId() { return id; }
    public String getName() { return name; }
    public String getDescription() { return description; }
    public String getImageUrl() { return imageUrl; }
    public double getPrice() { return price; }
    public int getStock() { return stock; }
    public int getCategoryId() { return categoryId; }
    public int getModalityId() { return modalityId; }
    public boolean isPurchased() { return isPurchased; }

    // Setters
    public void setId(int id) { this.id = id; }
    public void setName(String name) { this.name = name; }
    public void setDescription(String description) { this.description = description; }
    public void setImageUrl(String imageUrl) { this.imageUrl = imageUrl; }
    public void setPrice(double price) { this.price = price; }
    public void setStock(int stock) { this.stock = stock; }
    public void setCategoryId(int categoryId) { this.categoryId = categoryId; }
    public void setModalityId(int modalityId) { this.modalityId = modalityId; }
    public void setPurchased(boolean purchased) { this.isPurchased = purchased; }

    // Métodos de Parcelable
    @Override
    public int describeContents() {
        return 0;
    }

    @Override
    public void writeToParcel(Parcel dest, int flags) {
        dest.writeInt(id);
        dest.writeString(name);
        dest.writeString(description);
        dest.writeString(imageUrl);
        dest.writeDouble(price);
        dest.writeInt(stock);
        dest.writeInt(categoryId);
        dest.writeInt(modalityId);
        dest.writeByte((byte) (isPurchased ? 1 : 0));
    }
}
