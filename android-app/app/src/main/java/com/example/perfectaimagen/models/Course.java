package com.example.perfectaimagen.models;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class Course {
    @SerializedName(value = "id")
    private int id;

    @SerializedName(value = "nombre", alternate = {"name"})
    private String name;

    @SerializedName(value = "descripcion", alternate = {"description"})
    private String description;

    @SerializedName(value = "imagen", alternate = {"image_url"})
    private String imageUrl;

    @SerializedName(value = "fechaInicio", alternate = {"startDate"})
    private String startDate;

    @SerializedName(value = "fechaFin", alternate = {"endDate"})
    private String endDate;

    @SerializedName(value = "horaCurso", alternate = {"schedule"})
    private String schedule;

    @SerializedName(value = "estado", alternate = {"status"})
    private String status;

    @SerializedName(value = "productoAsociado", alternate = {"associatedProduct"})
    private int associatedProduct;

    @SerializedName("clases")
    private List<Clase> clases;

    @SerializedName("created_at")
    private String createdAt;

    @SerializedName("updated_at")
    private String updatedAt;

    // Constructor
    public Course() {}

    public Course(int id, String name, String description, String imageUrl, 
                  String startDate, String endDate, String schedule, String status) {
        this.id = id;
        this.name = name;
        this.description = description;
        this.imageUrl = imageUrl;
        this.startDate = startDate;
        this.endDate = endDate;
        this.schedule = schedule;
        this.status = status;
    }

    // Getters
    public int getId() {
        return id;
    }

    public String getName() {
        return name;
    }

    public String getDescription() {
        return description;
    }

    public String getImageUrl() {
        return imageUrl;
    }

    public String getStartDate() {
        return startDate;
    }

    public String getEndDate() {
        return endDate;
    }

    public String getSchedule() {
        return schedule;
    }

    public String getStatus() {
        if (status == null) return "inactivo";
        if (status.equals("0") || status.equalsIgnoreCase("activo") || status.equals("0.0")) {
            return "activo";
        }
        return "inactivo";
    }

    public int getAssociatedProduct() {
        return associatedProduct;
    }

    public List<Clase> getClases() {
        return clases;
    }

    public String getCreatedAt() {
        return createdAt;
    }

    public String getUpdatedAt() {
        return updatedAt;
    }

    // Setters
    public void setId(int id) {
        this.id = id;
    }

    public void setName(String name) {
        this.name = name;
    }

    public void setDescription(String description) {
        this.description = description;
    }

    public void setImageUrl(String imageUrl) {
        this.imageUrl = imageUrl;
    }

    public void setStartDate(String startDate) {
        this.startDate = startDate;
    }

    public void setEndDate(String endDate) {
        this.endDate = endDate;
    }

    public void setSchedule(String schedule) {
        this.schedule = schedule;
    }

    public void setStatus(String status) {
        this.status = status;
    }

    public void setAssociatedProduct(int associatedProduct) {
        this.associatedProduct = associatedProduct;
    }

    public void setClases(List<Clase> clases) {
        this.clases = clases;
    }

    public void setCreatedAt(String createdAt) {
        this.createdAt = createdAt;
    }

    public void setUpdatedAt(String updatedAt) {
        this.updatedAt = updatedAt;
    }
} 