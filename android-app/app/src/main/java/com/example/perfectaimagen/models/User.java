package com.example.perfectaimagen.models;
import com.google.gson.annotations.SerializedName;
import java.util.Date;
public class User {
    @SerializedName("id")
    private int id;
    @SerializedName("name")
    private String name;
    @SerializedName("surname")
    private String surname;
    @SerializedName("email")
    private String email;
    @SerializedName("email_verified_at")
    private Date emailVerifiedAt;
    @SerializedName("rol")
    private int rol;
    @SerializedName("nacionalidad")
    private Integer nacionalidad;
    @SerializedName("telefono")
    private String telefono;



    public User() {
        }
    public User(int id, String name, String surname, String email, Date emailVerifiedAt, int rol, Integer nacionalidad, String telefono) {
        this.id = id;
        this.name = name;
        this.surname = surname;
        this.email = email;
        this.emailVerifiedAt = emailVerifiedAt;
        this.rol = rol;
        this.nacionalidad = nacionalidad;
        this.telefono = telefono;
    }

    public Integer getNacionalidad() {
        return nacionalidad;
    }

    public void setNacionalidad(Integer nacionalidad) {
        this.nacionalidad = nacionalidad;
    }

    public int getRol() {
        return rol;
    }

    public void setRol(int rol) {
        this.rol = rol;
    }

    public Date getEmailVerifiedAt() {
        return emailVerifiedAt;
    }

    public void setEmailVerifiedAt(Date emailVerifiedAt) {
        this.emailVerifiedAt = emailVerifiedAt;
    }

    public String getTelefono() {
        return telefono;
    }

    public void setTelefono(String telefono) {
        this.telefono = telefono;
    }

    // Getters y setters
        public int getId() {
            return id;
        }
    public String getSurname() {
        return surname;
    }

    public void setSurname(String surname) {
        this.surname = surname;
    }
        public void setId(int id) {
            this.id = id;
        }

        public String getName() {
            return name;
        }

        public void setName(String name) {
            this.name = name;
        }

        public String getEmail() {
            return email;
        }

        public void setEmail(String email) {
            this.email = email;
        }


    @Override
    public String toString() {
        return "User{" +
                "id=" + id +
                ", name='" + name + '\'' +
                ", surname='" + surname + '\'' +
                ", email='" + email + '\'' +
                ", emailVerifiedAt=" + emailVerifiedAt +
                ", rol=" + rol +
                ", nacionalidad=" + nacionalidad +
                ", telefono='" + telefono + '\'' +
                '}';
    }
}
