package com.example.perfectaimagen.models.request;


public class RegisterRequest {
    private String name;
    private String surname;
    private String email;
    private String telefono;
    private String password;
    private String password_confirmation;

    public RegisterRequest() {
        // Constructor vacío para setters
    }

    public RegisterRequest(String surname, String password_confirmation, String password, String email, String telefono, String name) {
        this.surname = surname;
        this.password_confirmation = password_confirmation;
        this.password = password;
        this.email = email;
        this.telefono = telefono;
        this.name = name;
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

    public String getSurname() {
        return surname;
    }

    public void setSurname(String surname) {
        this.surname = surname;
    }

    public String getPassword() {
        return password;
    }

    public void setPassword(String password) {
        this.password = password;
    }

    public String getTelefono() {
        return telefono;
    }

    public void setTelefono(String telefono) {
        this.telefono = telefono;
    }

    public String getPassword_confirmation() {
        return password_confirmation;
    }

    public void setPassword_confirmation(String password_confirmation) {
        this.password_confirmation = password_confirmation;
    }

    // Setter alternativo para compatibilidad
    public void setPasswordConfirmation(String passwordConfirmation) {
        this.password_confirmation = passwordConfirmation;
    }
}
