package com.example.perfectaimagen.models;

import com.google.gson.annotations.SerializedName;
import java.io.Serializable;

public class Clase implements Serializable {
    @SerializedName("id")
    private int id;

    @SerializedName("nombre")
    private String nombre;

    @SerializedName("fecha")
    private String fecha;

    @SerializedName("hora")
    private String hora;

    @SerializedName("descripcion")
    private String descripcion;

    @SerializedName("pdf_url")
    private String urlPdf;

    @SerializedName("urlVideo")
    private String urlVideo;

    @SerializedName("zoom_url")
    private String urlZoom;

    @SerializedName("grabacion")
    private String grabacion;

    // Constructor vacío
    public Clase() {}

    // Getters y setters
    public int getId() { return id; }
    public void setId(int id) { this.id = id; }

    public String getNombre() { return nombre; }
    public void setNombre(String nombre) { this.nombre = nombre; }

    public String getFecha() { return fecha; }
    public void setFecha(String fecha) { this.fecha = fecha; }

    public String getHora() { return hora; }
    public void setHora(String hora) { this.hora = hora; }

    public String getDescripcion() { return descripcion; }
    public void setDescripcion(String descripcion) { this.descripcion = descripcion; }

    public String getUrlPdf() { return urlPdf; }
    public void setUrlPdf(String urlPdf) { this.urlPdf = urlPdf; }

    public String getUrlVideo() { return urlVideo; }
    public void setUrlVideo(String urlVideo) { this.urlVideo = urlVideo; }

    public String getUrlZoom() { return urlZoom; }
    public void setUrlZoom(String urlZoom) { this.urlZoom = urlZoom; }

    public String getGrabacion() { return grabacion; }
    public void setGrabacion(String grabacion) { this.grabacion = grabacion; }
} 