package com.example.perfectaimagen.api;
import com.example.perfectaimagen.models.ColorRecommendation;
import com.example.perfectaimagen.models.Outfit;
import com.example.perfectaimagen.models.Product;
import com.example.perfectaimagen.models.User;
import com.example.perfectaimagen.models.Course;
import com.example.perfectaimagen.models.request.ApiResponse;
import com.example.perfectaimagen.models.request.LoginRequest;
import com.example.perfectaimagen.models.request.RegisterRequest;
import com.example.perfectaimagen.models.request.UpdateProfileRequest;
import com.example.perfectaimagen.models.request.GoogleLoginRequest;
import com.example.perfectaimagen.models.request.ProductsResponse;
import com.example.perfectaimagen.models.request.CoursesResponse;

import java.util.List;

import retrofit2.Call;
import retrofit2.http.Body;
import retrofit2.http.GET;
import retrofit2.http.Header;
import retrofit2.http.POST;
import retrofit2.http.Path;
import retrofit2.http.Query;
import retrofit2.http.PUT;

public interface ApiService {
    // Auth endpoints
    @POST("api/register")
    Call<ApiResponse<User>> register(@Body RegisterRequest request);

    @POST("api/login")
    Call<ApiResponse<User>> login(@Body LoginRequest request);

    @POST("api/logout")
    Call<ApiResponse<Void>> logout(@Header("Authorization") String token);

    @GET("api/user")
    Call<ApiResponse<User>> getUser(@Header("Authorization") String token);

    @PUT("api/user")
    Call<ApiResponse<User>> updateProfile(@Header("Authorization") String token, @Body UpdateProfileRequest request);

    // Google Login
    @POST("api/google-login")
    Call<ApiResponse<User>> googleLogin(@Body GoogleLoginRequest request);

    // Product endpoints
    @GET("api/products")
    Call<ProductsResponse> getProducts(@Header("Authorization") String token);

    @POST("api/products/{id}/purchase")
    Call<ApiResponse<Product>> purchaseProduct(@Header("Authorization") String token, @Path("id") int productId);

    // Outfit endpoints
    @GET("api/outfit-today")
    Call<ApiResponse<Outfit>> getTodayOutfit(@Query("weather") String weather);

    @GET("api/outfit-today")
    Call<ApiResponse<Outfit>> getTodayOutfitWithLocation(@Query("lat") double lat, @Query("lon") double lon);

    @GET("api/outfit-color/{color}")
    Call<ApiResponse<Outfit>> getOutfitByColor(@Path("color") int colorIndex);

    // Course endpoints
    @GET("api/courses")
    Call<ApiResponse<CoursesResponse>> getUserCourses(@Header("Authorization") String token);

    @GET("api/courses/{id}")
    Call<ApiResponse<Course>> getCourseById(@Header("Authorization") String token, @Path("id") int courseId);

    // Color recommendation endpoints
    @GET("api/color-recommendations")
    Call<ApiResponse<List<ColorRecommendation>>> getColorRecommendations();

}