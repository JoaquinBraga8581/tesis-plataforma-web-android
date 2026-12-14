package com.example.perfectaimagen.models.weather;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class WeatherResponse {
    @SerializedName("weather")
    public List<Weather> weather;

    @SerializedName("main")
    public Main main;

    @SerializedName("wind")
    public Wind wind;

    @SerializedName("clouds")
    public Clouds clouds;

    @SerializedName("sys")
    public Sys sys;

    @SerializedName("name")
    public String cityName;

    @SerializedName("visibility")
    public int visibility;

    @SerializedName("dt")
    public long timestamp;

    // Clase Weather (la que ya tenías)
    public static class Weather {
        @SerializedName("main")
        public String main; // Ej: "Rain", "Clear", "Clouds"

        @SerializedName("description")
        public String description;

        @SerializedName("icon")
        public String icon;
    }

    // Clase Main - Datos de temperatura y humedad
    public static class Main {
        @SerializedName("temp")
        public float temp; // Temperatura actual

        @SerializedName("feels_like")
        public float feelsLike; // Sensación térmica

        @SerializedName("temp_min")
        public float tempMin; // Temperatura mínima

        @SerializedName("temp_max")
        public float tempMax; // Temperatura máxima

        @SerializedName("pressure")
        public int pressure; // Presión atmosférica (hPa)

        @SerializedName("humidity")
        public int humidity; // Humedad (%)
    }

    // Clase Wind - Datos del viento
    public static class Wind {
        @SerializedName("speed")
        public float speed; // Velocidad del viento (m/s o km/h según units)

        @SerializedName("deg")
        public int deg; // Dirección del viento (grados)

        @SerializedName("gust")
        public float gust; // Ráfagas de viento
    }

    // Clase Clouds - Nubosidad
    public static class Clouds {
        @SerializedName("all")
        public int all; // Porcentaje de nubosidad
    }

    // Clase Sys - Amanecer/atardecer y país
    public static class Sys {
        @SerializedName("country")
        public String country; // Código del país (ej: "AR")

        @SerializedName("sunrise")
        public long sunrise; // Timestamp del amanecer

        @SerializedName("sunset")
        public long sunset; // Timestamp del atardecer
    }
}