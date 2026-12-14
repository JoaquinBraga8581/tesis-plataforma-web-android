package com.example.perfectaimagen.ui.home;

import android.Manifest;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.content.pm.PackageManager;
import android.graphics.drawable.Drawable;
import android.net.Uri;
import android.os.Bundle;
import android.util.Log;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.GridLayout;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.cardview.widget.CardView;
import androidx.core.app.ActivityCompat;
import androidx.core.content.ContextCompat;
import androidx.fragment.app.Fragment;

import com.bumptech.glide.Glide;
import com.bumptech.glide.load.DataSource;
import com.bumptech.glide.load.engine.GlideException;
import com.bumptech.glide.load.resource.bitmap.RoundedCorners;
import com.bumptech.glide.request.RequestListener;
import com.bumptech.glide.request.target.Target;
import com.example.perfectaimagen.R;
import com.example.perfectaimagen.api.OpenWeatherMapService;
import com.example.perfectaimagen.models.Clase;
import com.example.perfectaimagen.models.Course;
import com.example.perfectaimagen.models.Outfit;
import com.example.perfectaimagen.models.weather.WeatherResponse;
import com.example.perfectaimagen.repositories.CourseRepository;
import com.example.perfectaimagen.repositories.ProductRepository;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;
import com.google.android.gms.location.FusedLocationProviderClient;
import com.google.android.gms.location.LocationServices;
import com.google.gson.Gson;

import java.time.LocalDate;
import java.time.LocalDateTime;
import java.util.List;
import java.util.Locale;
import java.util.Random;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;
import retrofit2.Retrofit;
import retrofit2.converter.gson.GsonConverterFactory;

public class HomeFragment extends Fragment {

    private ProductRepository productRepository;
    private SessionManager sessionManager;
    private FusedLocationProviderClient fusedLocationClient;
    private CourseRepository courseRepository;

    // Views
    private TextView tvWeatherOutfit, tvClassName, tvClassTime, tvWeatherRecommendation, tvColorOutfitRecommendation;
    private ImageView ivWeatherOutfit, ivColorOutfit;
    private CardView cardNextClass;
    private GridLayout colorSelector;
    private ProgressBar progressBar;
    private Button btnJoinZoom, btnRandomColor;
    private ImageView ivWeatherIcon;
    private TextView tvWeatherText;

    // Colores disponibles
    private final int[] colors = {
            0xFFFF2D7A, // Rosa vivo
            0xFFE040FB, // Púrpura brillante
            0xFF536DFE, // Índigo vibrante
            0xFF2979FF, // Azul eléctrico
            0xFF00E5FF, // Cian intenso
            0xFF00E676, // Verde neón
            0xFFFFAB00, // Naranja vibrante
            0xFFFF0000   // Rojo fuerte/neón
    };
    private final String[] colorNames = {"Rosa", "Púrpura", "Índigo", "Azul", "Cian", "Verde", "Naranja", "Rojo"};

    private static final int LOCATION_PERMISSION_REQUEST_CODE = 1001;
    private static final String PREFS_NAME = "outfit_cache";
    private static final String KEY_LAST_WEATHER = "last_weather";
    private static final String KEY_LAST_OUTFIT = "last_outfit";
    private static final String KEY_LAST_COLOR_SELECTION_DATE = "last_color_selection_date";
    private static final String KEY_SELECTED_COLOR_INDEX = "selected_color_index";
    private final Gson gson = new Gson();

    private static final String OPENWEATHERMAP_BASE_URL = "https://api.openweathermap.org/data/2.5/";
    private static final String OPENWEATHERMAP_API_KEY = "YOUR_OPENWEATHERMAP_API_KEY";

    private String lastCityName = null;
    private String lastWeatherMain = null;
    private String lastWeatherDescription = null;
    private String lastWeatherIcon = null;
    private String lastTemperature = null;

    @Override
    public View onCreateView(@NonNull LayoutInflater inflater,
                             ViewGroup container, Bundle savedInstanceState) {
        Log.d("HomeFragment", "onCreateView iniciado");
        View root = inflater.inflate(R.layout.fragment_home, container, false);

        // Inicializar componentes
        initializeViews(root);
        initializeRepositories();
        initializeColorSelector();

        // Cargar datos
        loadWeatherOutfit();
        checkUserSession();

        Log.d("HomeFragment", "onCreateView completado");
        return root;
    }

    private void initializeViews(View root) {
        tvWeatherOutfit = root.findViewById(R.id.tv_weather_outfit);
        tvClassName = root.findViewById(R.id.tv_class_name);
        tvClassTime = root.findViewById(R.id.tv_class_time);
        tvWeatherRecommendation = root.findViewById(R.id.tv_weather_recommendation);
        tvColorOutfitRecommendation = root.findViewById(R.id.tv_color_outfit_recommendation);
        btnRandomColor = root.findViewById(R.id.btn_random_color);

        // Obtener las vistas incluidas
        View weatherContainer = root.findViewById(R.id.weather_outfit_container);
        View colorContainer = root.findViewById(R.id.color_outfit_container);
        ivWeatherOutfit = weatherContainer.findViewById(R.id.outfit_image);
        ivColorOutfit = colorContainer.findViewById(R.id.outfit_image);
        ivWeatherIcon = root.findViewById(R.id.iv_weather_icon);
        tvWeatherText = root.findViewById(R.id.tv_weather_text);

        cardNextClass = root.findViewById(R.id.card_next_class);
        colorSelector = root.findViewById(R.id.color_selector);
        progressBar = root.findViewById(R.id.progress_bar);
        btnJoinZoom = root.findViewById(R.id.btn_join_zoom);

        btnRandomColor.setOnClickListener(v -> selectRandomColor());
    }

    private void selectRandomColor() {
        SharedPreferences prefs = requireContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        String lastSelectionDate = prefs.getString(KEY_LAST_COLOR_SELECTION_DATE, null);
        String todayDate = getTodayDateString();

        if (todayDate.equals(lastSelectionDate)) {
            Toast.makeText(requireContext(), "Ya has elegido un color hoy", Toast.LENGTH_SHORT).show();
            return;
        }

        int randomIndex = new Random().nextInt(colors.length);
        // Simular clic en el botón de color aleatorio
        colorSelector.getChildAt(randomIndex).performClick();
    }

    private void initializeRepositories() {
        productRepository = new ProductRepository(requireContext());
        sessionManager = new SessionManager(requireContext());
        fusedLocationClient = LocationServices.getFusedLocationProviderClient(requireActivity());
        courseRepository = new CourseRepository(requireContext());
    }

    private void initializeColorSelector() {
        colorSelector.removeAllViews(); // Limpiar vistas existentes
        for (int i = 0; i < colors.length; i++) {
            View colorButton = createColorButton(colors[i], i);
            colorSelector.addView(colorButton);
        }
        updateColorSelectorUI(); // Actualizar la UI según el estado guardado
    }

    private String getTodayDateString() {
        if (android.os.Build.VERSION.SDK_INT >= android.os.Build.VERSION_CODES.O) {
            return LocalDate.now().toString();
        } else {
            java.text.SimpleDateFormat sdf = new java.text.SimpleDateFormat("yyyy-MM-dd", Locale.US);
            return sdf.format(new java.util.Date());
        }
    }

    private void updateColorSelectorUI() {
        SharedPreferences prefs = requireContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        String lastSelectionDate = prefs.getString(KEY_LAST_COLOR_SELECTION_DATE, null);
        int selectedIndex = prefs.getInt(KEY_SELECTED_COLOR_INDEX, -1);
        String todayDate = getTodayDateString();

        boolean selectionMadeToday = todayDate.equals(lastSelectionDate);

        for (int i = 0; i < colorSelector.getChildCount(); i++) {
            View button = colorSelector.getChildAt(i);
            if (selectionMadeToday) {
                button.setClickable(false); // Desactivar clic
                if (i == selectedIndex) {
                    // Resaltar el seleccionado
                    button.animate().scaleX(1.2f).scaleY(1.2f).setDuration(200).start();
                    button.setElevation(12f);
                    button.setAlpha(1.0f);
                } else {
                    // Atenuar los no seleccionados
                    button.setAlpha(0.5f);
                    button.animate().scaleX(1.0f).scaleY(1.0f).setDuration(200).start();
                    button.setElevation(6f);
                }
            } else {
                // Habilitar todos para la selección
                button.setClickable(true);
                button.setAlpha(1.0f);
                button.animate().scaleX(1.0f).scaleY(1.0f).setDuration(200).start();
                button.setElevation(6f);
                tvColorOutfitRecommendation.setVisibility(View.GONE);
            }
        }

        btnRandomColor.setEnabled(!selectionMadeToday);
        btnRandomColor.setAlpha(selectionMadeToday ? 0.5f : 1.0f);

        if (selectionMadeToday && selectedIndex != -1) {
            loadOutfitByColor(selectedIndex);
        }
    }

    private View createColorButton(int color, int index) {
        View button = new View(requireContext());
        GridLayout.LayoutParams params = new GridLayout.LayoutParams();
        params.width = 0;
        params.height = 150;
        params.columnSpec = GridLayout.spec(GridLayout.UNDEFINED, 1f);
        params.setMargins(16, 16, 16, 16);
        button.setLayoutParams(params);
        button.setBackgroundResource(R.drawable.bg_square_color_selector);
        button.setElevation(6f);
        button.setTag(index);
        button.setClickable(true);
        button.setFocusable(true);
        button.setOnClickListener(v -> {
            int selectedColorIndex = (int) v.getTag();

            SharedPreferences prefs = requireContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            String todayDate = getTodayDateString();

            prefs.edit()
                    .putString(KEY_LAST_COLOR_SELECTION_DATE, todayDate)
                    .putInt(KEY_SELECTED_COLOR_INDEX, selectedColorIndex)
                    .apply();

            loadOutfitByColor(selectedColorIndex);
            updateColorSelectorUI();

            Toast.makeText(requireContext(), "¡Color del día elegido!", Toast.LENGTH_SHORT).show();
        });
        button.getBackground().setTint(color);
        return button;
    }

    private void loadWeatherOutfit() {
        progressBar.setVisibility(View.VISIBLE);

        if (checkLocationPermission()) {
            getLocationAndLoadOutfitWithCache();
        } else {
            loadOutfitWithDefaultWeatherWithCache();
        }
    }

    private boolean checkLocationPermission() {
        if (ContextCompat.checkSelfPermission(requireContext(), Manifest.permission.ACCESS_FINE_LOCATION) != PackageManager.PERMISSION_GRANTED) {
            ActivityCompat.requestPermissions(requireActivity(), new String[]{Manifest.permission.ACCESS_FINE_LOCATION}, LOCATION_PERMISSION_REQUEST_CODE);
            return false;
        }
        return true;
    }

    private void getLocationAndLoadOutfitWithCache() {
        if (ActivityCompat.checkSelfPermission(requireContext(), Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED) {
            fusedLocationClient.getLastLocation()
                    .addOnSuccessListener(requireActivity(), location -> {
                        if (location != null) {
                            obtenerClimaYMostrarOutfit(location.getLatitude(), location.getLongitude());
                        } else {
                            loadOutfitWithDefaultWeatherWithCache();
                        }
                    })
                    .addOnFailureListener(e -> loadOutfitWithDefaultWeatherWithCache());
        } else {
            loadOutfitWithDefaultWeatherWithCache();
        }
    }

    private void obtenerClimaYMostrarOutfit(double lat, double lon) {
        Retrofit retrofit = new Retrofit.Builder().baseUrl(OPENWEATHERMAP_BASE_URL).addConverterFactory(GsonConverterFactory.create()).build();
        OpenWeatherMapService weatherService = retrofit.create(OpenWeatherMapService.class);
        Call<WeatherResponse> call = weatherService.getCurrentWeather(lat, lon, OPENWEATHERMAP_API_KEY, "es", "metric");

        call.enqueue(new Callback<>() {
            @Override
            public void onResponse(@NonNull Call<WeatherResponse> call, @NonNull Response<WeatherResponse> response) {
                if (response.isSuccessful() && response.body() != null && response.body().weather != null && !response.body().weather.isEmpty()) {
                    WeatherResponse weatherData = response.body();
                    lastCityName = weatherData.cityName;
                    lastWeatherMain = weatherData.weather.get(0).main;
                    lastWeatherDescription = weatherData.weather.get(0).description;
                    lastWeatherIcon = weatherData.weather.get(0).icon;
                    if (weatherData.main != null) {
                        lastTemperature = String.format(Locale.US, "%.0f", weatherData.main.temp);
                    }
                    checkCacheAndLoadOutfit(lastWeatherMain, lastWeatherDescription, lastWeatherIcon, () -> loadOutfitWithLocationAndWeather(lat, lon, lastWeatherMain, lastWeatherDescription, lastWeatherIcon));
                } else {
                    loadOutfitWithDefaultWeatherWithCache();
                }
            }

            @Override
            public void onFailure(@NonNull Call<WeatherResponse> call, @NonNull Throwable t) {
                loadOutfitWithDefaultWeatherWithCache();
            }
        });
    }

    private void loadOutfitWithDefaultWeatherWithCache() {
        String weather = "sunny";
        checkCacheAndLoadOutfit(weather, () -> loadOutfitWithDefaultWeather(weather));
    }

    private void checkCacheAndLoadOutfit(String weather, Runnable loadNewOutfit) {
        checkCacheAndLoadOutfit(weather, null, null, loadNewOutfit);
    }

    private void checkCacheAndLoadOutfit(String weather, String weatherDescription, String weatherIcon, Runnable loadNewOutfit) {
        SharedPreferences prefs = requireContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        String lastWeather = prefs.getString(KEY_LAST_WEATHER, null);
        String lastOutfitJson = prefs.getString(KEY_LAST_OUTFIT, null);
        String cachedDescription = prefs.getString("last_weather_description", null);
        String cachedIcon = prefs.getString("last_weather_icon", null);

        if (lastWeather != null && lastWeather.equals(weather) && lastOutfitJson != null) {
            Outfit cachedOutfit = gson.fromJson(lastOutfitJson, Outfit.class);
            displayWeatherOutfit(cachedOutfit, weather, cachedDescription, cachedIcon);
            progressBar.setVisibility(View.GONE);
        } else {
            prefs.edit()
                    .putString("last_weather_description", weatherDescription)
                    .putString("last_weather_icon", weatherIcon)
                    .apply();
            loadNewOutfit.run();
        }
    }

    private void loadOutfitWithLocationAndWeather(double lat, double lon, String weatherMain, String weatherDescription, String weatherIcon) {
        productRepository.getWeatherOutfitWithLocation(lat, lon, new ApiCallback<>() {
            @Override
            public void onSuccess(Outfit outfit) {
                progressBar.setVisibility(View.GONE);
                cacheOutfit(weatherMain, outfit);
                displayWeatherOutfit(outfit, weatherMain, weatherDescription, weatherIcon);
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                Toast.makeText(requireContext(), "Error al cargar outfit: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void loadOutfitWithDefaultWeather(String weather) {
        productRepository.getWeatherOutfit(weather, new ApiCallback<>() {
            @Override
            public void onSuccess(Outfit outfit) {
                progressBar.setVisibility(View.GONE);
                cacheOutfit(weather, outfit);
                displayWeatherOutfit(outfit, weather, null, null);
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                Toast.makeText(requireContext(), "Error al cargar outfit: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void cacheOutfit(String weather, Outfit outfit) {
        SharedPreferences prefs = requireContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        prefs.edit()
                .putString(KEY_LAST_WEATHER, weather)
                .putString(KEY_LAST_OUTFIT, gson.toJson(outfit))
                .apply();
    }

    private void displayWeatherOutfit(Outfit outfit, String weatherMain, String weatherDescription, String weatherIcon) {
        updateWeatherInfoUI(weatherMain, weatherIcon);

        if (outfit == null) {
            tvWeatherOutfit.setText("No se pudo cargar el outfit recomendado");
            return;
        }

        String recommendationText = String.format("Para este día con %s, te recomendamos este outfit", weatherDescription != null ? weatherDescription : traducirClima(weatherMain));
        tvWeatherRecommendation.setText(recommendationText);

        String nombreOutfit = outfit.getName();
        if (nombreOutfit != null && !nombreOutfit.isEmpty()) {
            tvWeatherOutfit.setText(nombreOutfit);
        } else {
            tvWeatherOutfit.setText("Outfit recomendado para este clima");
        }

        if (outfit.getImageUrl() != null && !outfit.getImageUrl().isEmpty()) {
            Glide.with(this)
                    .load(outfit.getImageUrl())
                    .transform(new RoundedCorners(30)) // Suavizado de bordes
                    .placeholder(R.drawable.ic_outfit_placeholder)
                    .error(R.drawable.ic_outfit_placeholder)
                    .timeout(30000)
                    .into(ivWeatherOutfit);
        } else {
            ivWeatherOutfit.setImageResource(R.drawable.ic_outfit_placeholder);
        }
    }

    private void loadOutfitByColor(int colorIndex) {
        progressBar.setVisibility(View.VISIBLE);

        productRepository.getOutfitByColor(colorIndex, new ApiCallback<>() {
            @Override
            public void onSuccess(Outfit outfit) {
                progressBar.setVisibility(View.GONE);
                displayColorOutfit(outfit, colorIndex);
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                Toast.makeText(requireContext(), "Error al cargar outfit: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void displayColorOutfit(Outfit outfit, int colorIndex) {
        if (outfit == null) {
            Toast.makeText(requireContext(), "No se pudo cargar el outfit por color", Toast.LENGTH_SHORT).show();
            return;
        }

        String colorName = colorNames[colorIndex];
        String outfitName = outfit.getName() != null ? outfit.getName() : "este outfit";
        String recommendation = String.format("Seleccionaste el %s como tu color del día. ¡Perfecto! Aquí tienes %s que te irá genial.", colorName, outfitName);
        tvColorOutfitRecommendation.setText(recommendation);
        tvColorOutfitRecommendation.setVisibility(View.VISIBLE);

        if (outfit.getImageUrl() != null && !outfit.getImageUrl().isEmpty()) {
            Log.d("HomeFragment", "Intentando cargar imagen por color: " + outfit.getImageUrl());

            Glide.with(this)
                    .load(outfit.getImageUrl())
                    .transform(new RoundedCorners(30)) // Suavizado de bordes
                    .placeholder(R.drawable.ic_outfit_placeholder)
                    .error(R.drawable.ic_outfit_placeholder)
                    .timeout(30000)
                    .listener(new RequestListener<>() {
                        @Override
                        public boolean onLoadFailed(@Nullable GlideException e, Object model, Target<Drawable> target, boolean isFirstResource) {
                            if (e != null) {
                                Log.e("HomeFragment", "Excepción de Glide", e);
                            }
                            return false;
                        }

                        @Override
                        public boolean onResourceReady(Drawable resource, Object model, Target<Drawable> target, DataSource dataSource, boolean isFirstResource) {
                            return false;
                        }
                    })
                    .into(ivColorOutfit);
        } else {
            ivColorOutfit.setImageResource(R.drawable.ic_outfit_placeholder);
        }
    }

    private void checkUserSession() {
        if (sessionManager.isLoggedIn()) {
            loadNextClassReal();
            cardNextClass.setVisibility(View.VISIBLE);
        } else {
            cardNextClass.setVisibility(View.GONE);
        }
    }

    private void loadNextClassReal() {
        courseRepository.getUserCourses(new ApiCallback<>() {
            @Override
            public void onSuccess(List<Course> courses) {
                if (courses == null || courses.isEmpty()) {
                    tvClassName.setText("No tienes clases próximas");
                    tvClassTime.setText("");
                    btnJoinZoom.setVisibility(View.GONE);
                    return;
                }
                Clase nextClase = null;
                String nextClaseDateTimeStr = null;
                if (android.os.Build.VERSION.SDK_INT >= android.os.Build.VERSION_CODES.O) {
                    String now = LocalDateTime.now().toString();

                    for (Course course : courses) {
                        if (course.getClases() != null) {
                            for (Clase clase : course.getClases()) {
                                String fecha = clase.getFecha() != null ? clase.getFecha().split(" ")[0] : null;
                                String hora = clase.getHora() != null ? clase.getHora() : "00:00:00";
                                if (fecha == null) continue;

                                String fechaHora = fecha + "T" + hora;

                                if (fechaHora.compareTo(now) > 0) {
                                    if (nextClase == null || fechaHora.compareTo(nextClaseDateTimeStr) < 0) {
                                        nextClase = clase;
                                        nextClaseDateTimeStr = fechaHora;
                                    }
                                }
                            }
                        }
                    }
                }

                if (nextClase != null) {
                    tvClassName.setText(nextClase.getNombre());
                    String fecha = nextClase.getFecha().split(" ")[0];
                    String horario = (nextClase.getHora() != null ? nextClase.getHora() : "") + " | " + fecha;
                    tvClassTime.setText(horario);
                    btnJoinZoom.setVisibility(View.VISIBLE);
                    final Clase finalNextClase = nextClase;
                    btnJoinZoom.setOnClickListener(v -> {
                        String zoomUrl = finalNextClase.getUrlZoom();
                        if (zoomUrl != null && !zoomUrl.isEmpty()) {
                            Intent intent = new Intent(Intent.ACTION_VIEW, Uri.parse(zoomUrl));
                            startActivity(intent);
                        } else {
                            Toast.makeText(getContext(), "Enlace de Zoom no disponible", Toast.LENGTH_SHORT).show();
                        }
                    });
                } else {
                    tvClassName.setText("No tienes clases próximas");
                    tvClassTime.setText("");
                    btnJoinZoom.setVisibility(View.GONE);
                }
            }

            @Override
            public void onError(String error) {
                tvClassName.setText("No se pudo cargar la próxima clase");
                tvClassTime.setText("");
                btnJoinZoom.setVisibility(View.GONE);
            }
        });
    }

    private void updateWeatherInfoUI(String weatherMain, String weatherIcon) {
        if (weatherMain != null) {
            String climaTraducido = traducirClima(weatherMain);
            String textoClima;
            if (lastTemperature != null) {
                if (lastCityName != null) {
                    textoClima = "En " + lastCityName + ": " + lastTemperature + "°C | " + climaTraducido;
                } else {
                    textoClima = lastTemperature + "°C | " + climaTraducido;
                }
            } else {
                textoClima = climaTraducido;
            }
            tvWeatherText.setText(textoClima);

            if (weatherIcon != null && !weatherIcon.isEmpty()) {
                String iconUrl = "https://openweathermap.org/img/wn/" + weatherIcon + "@2x.png";
                Glide.with(this).load(iconUrl).listener(new RequestListener<>() {
                    @Override
                    public boolean onLoadFailed(@Nullable GlideException e, Object model, Target<Drawable> target, boolean isFirstResource) {
                        Log.e("HomeFragment", "Error al cargar ícono del clima", e);
                        return false;
                    }

                    @Override
                    public boolean onResourceReady(Drawable resource, Object model, Target<Drawable> target, DataSource dataSource, boolean isFirstResource) {
                        return false;
                    }
                }).placeholder(R.drawable.ic_weather_placeholder).error(R.drawable.ic_weather_placeholder).into(ivWeatherIcon);
            } else {
                ivWeatherIcon.setImageResource(R.drawable.ic_weather_placeholder);
            }
        } else {
            tvWeatherText.setText("Clima desconocido");
            ivWeatherIcon.setImageResource(R.drawable.ic_weather_placeholder);
        }
    }

    private String traducirClima(String weatherMain) {
        switch (weatherMain.toLowerCase()) {
            case "clear": return "Despejado";
            case "clouds": return "Nublado";
            case "rain": return "Lluvia";
            case "drizzle": return "Llovizna";
            case "thunderstorm": return "Tormenta";
            case "snow": return "Nieve";
            case "mist":
            case "fog": return "Niebla";
            case "sunny": return "Soleado";
            default: return weatherMain;
        }
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);
        if (requestCode == LOCATION_PERMISSION_REQUEST_CODE) {
            if (grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                getLocationAndLoadOutfitWithCache();
            } else {
                loadOutfitWithDefaultWeatherWithCache();
            }
        }
    }
}
