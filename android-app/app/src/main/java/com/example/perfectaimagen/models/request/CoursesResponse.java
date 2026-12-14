package com.example.perfectaimagen.models.request;

import com.example.perfectaimagen.models.Course;
import com.google.gson.annotations.SerializedName;
import java.util.List;

public class CoursesResponse {
    @SerializedName("current_page")
    private int currentPage;

    @SerializedName("data")
    private List<Course> data;

    // Otros campos de paginación si los necesitas

    public int getCurrentPage() {
        return currentPage;
    }

    public List<Course> getData() {
        return data;
    }
} 