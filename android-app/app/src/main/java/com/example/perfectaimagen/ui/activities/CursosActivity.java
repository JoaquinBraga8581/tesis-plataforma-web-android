package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Course;
import com.example.perfectaimagen.repositories.CourseRepository;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;
import com.google.android.material.bottomnavigation.BottomNavigationView;

import java.io.Serializable;
import java.util.List;

public class CursosActivity extends AppCompatActivity {
    
    private RecyclerView recyclerView;
    private ProgressBar progressBar;
    private TextView tvNoCourses;
    private TextView tvHeaderTitle;
    private CourseRepository courseRepository;
    private SessionManager sessionManager;
    private CourseAdapter courseAdapter;
    private BottomNavigationView bottomNavigationView;
    
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_cursos);
        
        // Verificar si el usuario está logueado
        sessionManager = new SessionManager(this);
        if (!sessionManager.isLoggedIn()) {
            Toast.makeText(this, "Debes iniciar sesión para ver tus cursos", Toast.LENGTH_SHORT).show();
            Intent intent = new Intent(this, LoginActivity.class);
            startActivity(intent);
            finish();
            return;
        }
        
        // Inicializar componentes
        initializeViews();
        initializeRepositories();
        setupRecyclerView();
        setupBottomNavigation();
        loadCourses();
    }

    private void initializeViews() {
        recyclerView = findViewById(R.id.recycler_view_courses);
        progressBar = findViewById(R.id.progress_bar);
        tvNoCourses = findViewById(R.id.tv_no_courses);
        bottomNavigationView = findViewById(R.id.bottom_navigation);
    }

    private void initializeRepositories() {
        courseRepository = new CourseRepository(this);
    }

    private void setupRecyclerView() {
        courseAdapter = new CourseAdapter(this, course -> {
            // Manejar clic en curso
            handleCourseClick(course);
        });
        
        recyclerView.setLayoutManager(new LinearLayoutManager(this));
        recyclerView.setAdapter(courseAdapter);
    }

    private void setupBottomNavigation() {
        // Marcar cursos como seleccionado
        bottomNavigationView.setSelectedItemId(R.id.navigation_notifications);
        
        bottomNavigationView.setOnItemSelectedListener(item -> {
            int itemId = item.getItemId();
            
            if (itemId == R.id.navigation_home) {
                // Navegar al Home
                Intent intent = new Intent(this, MainActivity.class);
                intent.addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP);
                startActivity(intent);
                return true;
            } else if (itemId == R.id.navigation_dashboard) {
                // Navegar a Tienda
                Intent intent = new Intent(this, TiendaActivity.class);
                startActivity(intent);
                return true;
            } else if (itemId == R.id.navigation_notifications) {
                // Ya estamos en cursos
                return true;
            }
            
            return false;
        });
    }

    private void loadCourses() {
        progressBar.setVisibility(View.VISIBLE);
        tvNoCourses.setVisibility(View.GONE);
        
        courseRepository.getUserCourses(new ApiCallback<List<Course>>() {
            @Override
            public void onSuccess(List<Course> courses) {
                android.util.Log.d("DEBUG", "Cursos recibidos: " + courses.size());
                for (Course c : courses) {
                    android.util.Log.d("DEBUG", "Curso: " + c.getName() + " - " + c.getDescription());
                }
                progressBar.setVisibility(View.GONE);
                if (courses.isEmpty()) {
                    tvNoCourses.setVisibility(View.VISIBLE);
                    tvNoCourses.setText("No tienes cursos inscritos");
                } else {
                    courseAdapter.setCourses(courses);
                    updateHeaderTitle(courses.size());
                }
            }

            @Override
            public void onError(String error) {
                progressBar.setVisibility(View.GONE);
                tvNoCourses.setVisibility(View.VISIBLE);
                tvNoCourses.setText("Error al cargar cursos");
                Toast.makeText(CursosActivity.this, "Error: " + error, Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void updateHeaderTitle(int courseCount) {
        if (tvHeaderTitle != null) {
            tvHeaderTitle.setText("Mis Cursos (" + courseCount + ")");
        }
    }

    private void handleCourseClick(Course course) {
        // Abrir la pantalla de clases
        Intent intent = new Intent(this, ClasesActivity.class);
        intent.putExtra(ClasesActivity.EXTRA_CURSO_NOMBRE, course.getName());
        // Asegurarse de que la lista de clases sea serializable
        if (course.getClases() instanceof Serializable) {
            intent.putExtra(ClasesActivity.EXTRA_CLASES, (Serializable) course.getClases());
        }
        startActivity(intent);
    }

    private void showCourseOptions(Course course) {
        String[] options = {"Ver Detalles", "Unirse a Clase", "Ver Horario"};
        
        new androidx.appcompat.app.AlertDialog.Builder(this)
                .setTitle(course.getName())
                .setItems(options, (dialog, which) -> {
                    switch (which) {
                        case 0:
                            showCourseDetails(course);
                            break;
                        case 1:
                            joinClass(course);
                            break;
                        case 2:
                            showSchedule(course);
                            break;
                    }
                })
                .setNegativeButton("Cancelar", null)
                .show();
    }

    private void showCourseDetails(Course course) {
        new androidx.appcompat.app.AlertDialog.Builder(this)
                .setTitle(course.getName())
                .setMessage("Descripción: " + course.getDescription() + "\n\n" +
                          "Horario: " + course.getSchedule() + "\n" +
                          "Estado: " + course.getStatus() + "\n" +
                          "Fecha de inicio: " + course.getStartDate() + "\n" +
                          "Fecha de fin: " + course.getEndDate())
                .setPositiveButton("OK", null)
                .show();
    }

    private void joinClass(Course course) {
        if ("activo".equals(course.getStatus())) {
            // Simular unirse a clase (aquí podrías integrar con Zoom, Google Meet, etc.)
            Toast.makeText(this, "Uniéndose a la clase: " + course.getName(), Toast.LENGTH_SHORT).show();
            
            // Opcional: Abrir enlace de la clase si existe
            if (course.getSchedule() != null && !course.getSchedule().isEmpty()) {
                // Aquí podrías abrir el enlace de la clase
                Toast.makeText(this, "Clase iniciada", Toast.LENGTH_SHORT).show();
            }
        } else {
            Toast.makeText(this, "Este curso no está activo actualmente", Toast.LENGTH_SHORT).show();
        }
    }

    private void showSchedule(Course course) {
        new androidx.appcompat.app.AlertDialog.Builder(this)
                .setTitle("Horario del Curso")
                .setMessage("Curso: " + course.getName() + "\n" +
                          "Horario: " + course.getSchedule() + "\n" +
                          "Fecha de inicio: " + course.getStartDate() + "\n" +
                          "Fecha de fin: " + course.getEndDate())
                .setPositiveButton("OK", null)
                .show();
    }
}
