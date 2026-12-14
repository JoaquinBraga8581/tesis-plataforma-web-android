package com.example.perfectaimagen.api.RetrofitClient;

import com.example.perfectaimagen.api.ApiService;
import com.example.perfectaimagen.api.MercadoPagoService;
import com.google.gson.Gson;
import com.google.gson.GsonBuilder;

import okhttp3.OkHttpClient;
import okhttp3.logging.HttpLoggingInterceptor;
import retrofit2.Retrofit;
import retrofit2.converter.gson.GsonConverterFactory;

public class RetrofitClient {
    // Cambiar a la URL de tu servidor Laravel local
    private static final String BASE_URL = "https://perfectaimagen.com/"; // Producción
    // private static final String BASE_URL = "http://192.168.1.X:8000/"; // Para dispositivo físico con php artisan serve
    private static Retrofit retrofit = null;

    public static Retrofit getClient() {
        if (retrofit == null) {
            // Configurar logging
            HttpLoggingInterceptor logging = new HttpLoggingInterceptor();
            logging.setLevel(HttpLoggingInterceptor.Level.BODY);

            // Configurar cliente HTTP
            OkHttpClient.Builder httpClient = new OkHttpClient.Builder();
            httpClient.addInterceptor(logging);

            // Configurar Gson para manejar fechas
            Gson gson = new GsonBuilder()
                    .setDateFormat("yyyy-MM-dd HH:mm:ss")
                    .create();

            // Crear cliente Retrofit
            retrofit = new Retrofit.Builder().baseUrl(BASE_URL)
                    .addConverterFactory(GsonConverterFactory.create(gson))
                    .client(httpClient.build())
                    .build();
        }
        return retrofit;
    }
    
    public static ApiService getApiService() {
        return getClient().create(ApiService.class);
    }
    
    public static MercadoPagoService getMercadoPagoService() {
        return getClient().create(MercadoPagoService.class);
    }
}