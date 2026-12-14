package com.example.perfectaimagen.repositories;

import android.content.Context;

import com.example.perfectaimagen.api.ApiService;
import com.example.perfectaimagen.api.RetrofitClient.RetrofitClient;
import com.example.perfectaimagen.models.Course;
import com.example.perfectaimagen.models.request.ApiResponse;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;
import com.example.perfectaimagen.models.request.CoursesResponse;

import java.util.List;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class CourseRepository {
    private ApiService apiService;
    private Context context;
    private SessionManager sessionManager;

    public CourseRepository(Context context) {
        this.context = context;
        this.apiService = RetrofitClient.getClient().create(ApiService.class);
        this.sessionManager = new SessionManager(context);
    }

    public void getUserCourses(ApiCallback<List<Course>> callback) {
        String token = "Bearer " + sessionManager.getToken();
        Call<ApiResponse<CoursesResponse>> call = apiService.getUserCourses(token);
        call.enqueue(new Callback<ApiResponse<CoursesResponse>>() {
            @Override
            public void onResponse(Call<ApiResponse<CoursesResponse>> call, Response<ApiResponse<CoursesResponse>> response) {
                if (response.isSuccessful() && response.body() != null && response.body().getData() != null) {
                    List<Course> courses = response.body().getData().getData();
                    callback.onSuccess(courses);
                } else {
                    callback.onError("Error al obtener cursos: " + response.message());
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<CoursesResponse>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }

    public void getCourseById(int courseId, ApiCallback<Course> callback) {
        String token = "Bearer " + sessionManager.getToken();
        Call<ApiResponse<Course>> call = apiService.getCourseById(token, courseId);
        call.enqueue(new Callback<ApiResponse<Course>>() {
            @Override
            public void onResponse(Call<ApiResponse<Course>> call, Response<ApiResponse<Course>> response) {
                if (response.isSuccessful() && response.body() != null) {
                    callback.onSuccess(response.body().getData());
                } else {
                    callback.onError("Error al obtener curso: " + response.message());
                }
            }

            @Override
            public void onFailure(Call<ApiResponse<Course>> call, Throwable t) {
                callback.onError("Error de conexión: " + t.getMessage());
            }
        });
    }
} 