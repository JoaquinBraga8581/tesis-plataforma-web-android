package com.example.perfectaimagen.repositories;

import android.content.Context;

import com.example.perfectaimagen.api.ApiService;
import com.example.perfectaimagen.api.RetrofitClient.RetrofitClient;
import com.example.perfectaimagen.models.request.ApiResponse;
import com.example.perfectaimagen.models.User;
import com.example.perfectaimagen.models.request.LoginRequest;
import com.example.perfectaimagen.models.request.RegisterRequest;
import com.example.perfectaimagen.models.request.GoogleLoginRequest;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;
import com.example.perfectaimagen.models.request.UpdateProfileRequest;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class AuthRepository {
    private ApiService apiService;
    private SessionManager sessionManager;

    public AuthRepository(Context context) {
        apiService = RetrofitClient.getClient().create(ApiService.class);
        sessionManager = new SessionManager(context);
    }

    public void login(String email, String password, final ApiCallback<User> callback) {
        LoginRequest request = new LoginRequest(email, password);

        apiService.login(request).enqueue(new Callback<ApiResponse<User>>() {
            @Override
            public void onResponse(Call<ApiResponse<User>> call, Response<ApiResponse<User>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    ApiResponse<User> apiResponse = response.body();
                    if (apiResponse.isSuccess()) {
                        User user = apiResponse.getData();
                        String token = apiResponse.getToken();

                        // Guardar en SessionManager
                        sessionManager.saveToken(token);
                        sessionManager.saveUser(user);

                        callback.onSuccess(user);
                    } else {
                        callback.onError(apiResponse.getMessage());
                    }
                } else {
                    callback.onError("Error en la respuesta del servidor");
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<User>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void googleLogin(String googleId, String email, String name, final ApiCallback<User> callback) {
        GoogleLoginRequest request = new GoogleLoginRequest(googleId, email, name);

        apiService.googleLogin(request).enqueue(new Callback<ApiResponse<User>>() {
            @Override
            public void onResponse(Call<ApiResponse<User>> call, Response<ApiResponse<User>> response) {
                android.util.Log.d("AuthRepository", "Google login response code: " + response.code());
                android.util.Log.d("AuthRepository", "Google login response body: " + (response.body() != null ? response.body().toString() : "null"));
                
                if (response.isSuccessful() && response.body() != null) {
                    ApiResponse<User> apiResponse = response.body();
                    android.util.Log.d("AuthRepository", "API Response success: " + apiResponse.isSuccess());
                    android.util.Log.d("AuthRepository", "API Response message: " + apiResponse.getMessage());
                    
                    if (apiResponse.isSuccess()) {
                        User user = apiResponse.getData();
                        String token = apiResponse.getToken();

                        // Guardar en SessionManager
                        sessionManager.saveToken(token);
                        sessionManager.saveUser(user);

                        callback.onSuccess(user);
                    } else {
                        callback.onError(apiResponse.getMessage());
                    }
                } else {
                    // Verificar si la respuesta es HTML en lugar de JSON
                    try {
                        String responseBody = response.errorBody() != null ? 
                            response.errorBody().string() : "";
                        
                        android.util.Log.d("AuthRepository", "Error response body: " + responseBody);
                        android.util.Log.d("AuthRepository", "Error response code: " + response.code());
                        
                        if (responseBody.contains("<!DOCTYPE html>") || 
                            responseBody.contains("<html>") ||
                            response.code() == 500) {
                            callback.onError("Error del servidor (500). Verifica que el backend esté funcionando correctamente.");
                        } else {
                            callback.onError("Error en la respuesta del servidor: " + response.code() + " - " + responseBody);
                        }
                    } catch (Exception e) {
                        android.util.Log.e("AuthRepository", "Error processing response", e);
                        callback.onError("Error al procesar la respuesta del servidor: " + e.getMessage());
                    }
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<User>> call, Throwable t) {
                android.util.Log.e("AuthRepository", "Network error", t);
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void register(String name, String surname, String email, String telefono,
                         String password, String passwordConfirmation,
                         final ApiCallback<User> callback) {
        RegisterRequest request = new RegisterRequest(name, surname, email, telefono,
                password, passwordConfirmation);
        register(request, callback);
    }

    public void register(RegisterRequest request, final ApiCallback<User> callback) {
        apiService.register(request).enqueue(new Callback<ApiResponse<User>>() {
            @Override
            public void onResponse(Call<ApiResponse<User>> call, Response<ApiResponse<User>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    ApiResponse<User> apiResponse = response.body();
                    if (apiResponse.isSuccess()) {
                        User user = apiResponse.getData();
                        String token = apiResponse.getToken();

                        // Guardar en SessionManager
                        sessionManager.saveToken(token);
                        sessionManager.saveUser(user);

                        callback.onSuccess(user);
                    } else {
                        callback.onError(apiResponse.getMessage());
                    }
                } else {
                    // Verificar si la respuesta es HTML en lugar de JSON
                    try {
                        String responseBody = response.errorBody() != null ? 
                            response.errorBody().string() : "";
                        
                        if (responseBody.contains("<!DOCTYPE html>") || 
                            responseBody.contains("<html>") ||
                            response.code() == 500) {
                            callback.onError("Error del servidor (500). Verifica que el backend esté funcionando correctamente.");
                        } else {
                            callback.onError("Error en la respuesta del servidor: " + response.code());
                        }
                    } catch (Exception e) {
                        callback.onError("Error al procesar la respuesta del servidor");
                    }
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<User>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void logout(final ApiCallback<Void> callback) {
        String token = sessionManager.getToken();
        if (token == null) {
            callback.onError("No hay sesión activa");
            return;
        }

        apiService.logout(token).enqueue(new Callback<ApiResponse<Void>>() {
            @Override
            public void onResponse(Call<ApiResponse<Void>> call, Response<ApiResponse<Void>> response) {
                // Limpiar sesión independientemente de la respuesta
                sessionManager.clearSession();

                if (response.isSuccessful() && response.body() != null) {
                    ApiResponse<Void> apiResponse = response.body();
                    if (apiResponse.isSuccess()) {
                        callback.onSuccess(null);
                    } else {
                        callback.onError(apiResponse.getMessage());
                    }
                } else {
                    callback.onError("Error en la respuesta del servidor");
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Void>> call, Throwable t) {
                // Limpiar sesión incluso si hay error
                sessionManager.clearSession();
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void updateProfile(String name, String surname, String telefono, final ApiCallback<User> callback) {
        // Crear un request con los datos a actualizar
        UpdateProfileRequest request = new UpdateProfileRequest();
        request.setName(name);
        request.setSurname(surname);
        request.setTelefono(telefono);

        apiService.updateProfile("Bearer " + sessionManager.getToken(), request).enqueue(new Callback<ApiResponse<User>>() {
            @Override
            public void onResponse(Call<ApiResponse<User>> call, Response<ApiResponse<User>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    ApiResponse<User> apiResponse = response.body();
                    if (apiResponse.isSuccess()) {
                        User user = apiResponse.getData();
                        
                        // Actualizar el usuario en SessionManager
                        sessionManager.saveUser(user);
                        
                        callback.onSuccess(user);
                    } else {
                        callback.onError(apiResponse.getMessage());
                    }
                } else {
                    callback.onError("Error en la respuesta del servidor");
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<User>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }
}