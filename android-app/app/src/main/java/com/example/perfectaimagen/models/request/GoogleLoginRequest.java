package com.example.perfectaimagen.models.request;

public class GoogleLoginRequest {
    private String google_id;
    private String email;
    private String name;

    public GoogleLoginRequest(String googleId, String email, String name) {
        this.google_id = googleId;
        this.email = email;
        this.name = name;
    }

    public String getGoogle_id() {
        return google_id;
    }

    public void setGoogle_id(String google_id) {
        this.google_id = google_id;
    }

    public String getEmail() {
        return email;
    }

    public void setEmail(String email) {
        this.email = email;
    }

    public String getName() {
        return name;
    }

    public void setName(String name) {
        this.name = name;
    }
} 