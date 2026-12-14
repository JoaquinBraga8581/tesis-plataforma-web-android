package com.example.perfectaimagen.repositories;

import android.content.Context;

import com.example.perfectaimagen.api.ApiService;
import com.example.perfectaimagen.api.MercadoPagoService;
import com.example.perfectaimagen.api.RetrofitClient.RetrofitClient;
import com.example.perfectaimagen.models.ColorRecommendation;
import com.example.perfectaimagen.models.Outfit;
import com.example.perfectaimagen.models.Product;
import com.example.perfectaimagen.models.request.ApiResponse;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceRequest;
import com.example.perfectaimagen.models.request.MercadoPagoPreferenceResponse;
import com.example.perfectaimagen.models.request.ProductsResponse;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;

import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class ProductRepository {
    private ApiService apiService;
    private MercadoPagoService mercadoPagoService;
    private Context context;
    private SessionManager sessionManager;

    public ProductRepository(Context context) {
        this.context = context;
        this.apiService = RetrofitClient.getClient().create(ApiService.class);
        this.mercadoPagoService = RetrofitClient.getClient().create(MercadoPagoService.class);
        this.sessionManager = new SessionManager(context);
    }

    public void getWeatherOutfit(String weather, ApiCallback<Outfit> callback) {
        Call<ApiResponse<Outfit>> call = apiService.getTodayOutfit(weather);
        call.enqueue(new Callback<ApiResponse<Outfit>>() {
            @Override
            public void onResponse(Call<ApiResponse<Outfit>> call, Response<ApiResponse<Outfit>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    Outfit outfit = response.body().getData();
                    if (outfit != null) {
                        callback.onSuccess(outfit);
                    } else {
                        callback.onError("Outfit es null en la respuesta");
                    }
                } else {
                    String errorMsg = "Error al obtener outfit por clima: " + response.message();
                    if (response.body() != null) {
                        errorMsg += " - Código: " + response.code();
                    }
                    callback.onError(errorMsg);
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Outfit>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void getOutfitByColor(int colorIndex, ApiCallback<Outfit> callback) {
        Call<ApiResponse<Outfit>> call = apiService.getOutfitByColor(colorIndex);
        call.enqueue(new Callback<ApiResponse<Outfit>>() {
            @Override
            public void onResponse(Call<ApiResponse<Outfit>> call, Response<ApiResponse<Outfit>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    Outfit outfit = response.body().getData();
                    if (outfit != null) {
                        callback.onSuccess(outfit);
                    } else {
                        callback.onError("Outfit es null en la respuesta");
                    }
                } else {
                    String errorMsg = "Error al obtener outfit por color: " + response.message();
                    if (response.body() != null) {
                        errorMsg += " - Código: " + response.code();
                    }
                    callback.onError(errorMsg);
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Outfit>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void getWeatherOutfitWithLocation(double lat, double lon, ApiCallback<Outfit> callback) {
        Call<ApiResponse<Outfit>> call = apiService.getTodayOutfitWithLocation(lat, lon);
        call.enqueue(new Callback<ApiResponse<Outfit>>() {
            @Override
            public void onResponse(Call<ApiResponse<Outfit>> call, Response<ApiResponse<Outfit>> response) {
                android.util.Log.d("ProductRepository", "Response successful: " + response.isSuccessful());
                android.util.Log.d("ProductRepository", "Response body null: " + (response.body() == null));
                
                if (response.isSuccessful() && response.body() != null) {
                    android.util.Log.d("ProductRepository", "Response body: " + response.body().toString());
                    Outfit outfit = response.body().getData();
                    android.util.Log.d("ProductRepository", "Outfit from response: " + (outfit != null ? "NOT NULL" : "NULL"));
                    
                    if (outfit != null) {
                        android.util.Log.d("ProductRepository", "Outfit name: " + outfit.getName());
                        callback.onSuccess(outfit);
                    } else {
                        android.util.Log.d("ProductRepository", "Outfit es null en la respuesta");
                        callback.onError("Outfit es null en la respuesta");
                    }
                } else {
                    String errorMsg = "Error al obtener outfit por ubicación: " + response.message();
                    if (response.body() != null) {
                        errorMsg += " - Código: " + response.code();
                    }
                    android.util.Log.d("ProductRepository", "Error: " + errorMsg);
                    callback.onError(errorMsg);
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Outfit>> call, Throwable t) {
                android.util.Log.d("ProductRepository", "Failure: " + t.getMessage());
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void getProducts(ApiCallback<List<Product>> callback) {
        String token = sessionManager.getToken();
        Call<ProductsResponse> call = apiService.getProducts("Bearer " + token);
        call.enqueue(new Callback<ProductsResponse>() {
            @Override
            public void onResponse(Call<ProductsResponse> call, Response<ProductsResponse> response) {
                if (response.isSuccessful() && response.body() != null) {
                    ProductsResponse productsResponse = response.body();
                    if (productsResponse.isSuccess() && productsResponse.getProducts() != null) {
                        List<Product> products = productsResponse.getProducts().getData();
                        if (products != null) {
                            callback.onSuccess(products);
                        } else {
                            callback.onError("Lista de productos es null");
                        }
                    } else {
                        callback.onError("Respuesta de productos no exitosa");
                    }
                } else {
                    callback.onError("Error al obtener productos: " + response.message());
                }
            }

            @Override
            public void onFailure(Call<ProductsResponse> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void purchaseProduct(int productId, String token, ApiCallback<Product> callback) {
        Call<ApiResponse<Product>> call = apiService.purchaseProduct(token, productId);
        call.enqueue(new Callback<ApiResponse<Product>>() {
            @Override
            public void onResponse(Call<ApiResponse<Product>> call, Response<ApiResponse<Product>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    callback.onSuccess(response.body().getData());
                } else {
                    callback.onError("Error al comprar producto: " + response.message());
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Product>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void createMercadoPagoPreference(int productId, String title, double price, String token, ApiCallback<MercadoPagoPreferenceResponse> callback) {
        // Crear el producto como lo espera el nuevo request
        MercadoPagoPreferenceRequest.ProductItem productItem = new MercadoPagoPreferenceRequest.ProductItem(
                title, // title
                1,     // quantity
                1.0,   // unit_price - precio fijo de 1
                "Compra de producto desde app", // description
                "",   // picture_url (puedes pasar la URL real si la tienes)
                "ARS" // currency_id
        );
        java.util.List<MercadoPagoPreferenceRequest.ProductItem> products = new java.util.ArrayList<>();
        products.add(productItem);

        // Crear payer dummy (puedes adaptar para pasar datos reales)
        MercadoPagoPreferenceRequest.Payer payer = new MercadoPagoPreferenceRequest.Payer(
                "Usuario", // name
                "App",     // surname
                "usuario@app.com" // email (puedes pasar el real)
        );

        // El cursoId lo pasamos igual que el productId para compatibilidad
        String cursoId = String.valueOf(productId);

        MercadoPagoPreferenceRequest request = new MercadoPagoPreferenceRequest(products, payer, cursoId);
        Call<MercadoPagoPreferenceResponse> call = mercadoPagoService.createPreference(token, request);
        call.enqueue(new Callback<MercadoPagoPreferenceResponse>() {
            @Override
            public void onResponse(Call<MercadoPagoPreferenceResponse> call, Response<MercadoPagoPreferenceResponse> response) {
                if (response.isSuccessful() && response.body() != null) {
                    callback.onSuccess(response.body());
                } else {
                    callback.onError("Error al crear preferencia: " + response.message());
                }
            }

            @Override
            public void onFailure(Call<MercadoPagoPreferenceResponse> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }
}
