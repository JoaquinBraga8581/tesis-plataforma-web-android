package com.example.perfectaimagen.models.request;

public class UpdateProfileRequest {
    private String name;
    private String surname;
    private String telefono;

    public UpdateProfileRequest() {
        // Constructor vacío para setters
    }

    public UpdateProfileRequest(String surname, String name, String telefono) {
        this.surname = surname;
        this.name = name;
        this.telefono = telefono;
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

    public String getTelefono() {
        return telefono;
    }

    public void setTelefono(String telefono) {
        this.telefono = telefono;
    }

    @Override
    public String toString() {
        return "UpdateProfileRequest{" +
                "name='" + name + '\'' +
                ", surname='" + surname + '\'' +
                ", telefono='" + telefono + '\'' +
                '}';
    }
}
