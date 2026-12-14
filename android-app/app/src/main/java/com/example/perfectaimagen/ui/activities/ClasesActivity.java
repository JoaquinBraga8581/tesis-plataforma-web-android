package com.example.perfectaimagen.ui.activities;

import android.os.Bundle;
import android.view.View;
import android.widget.TextView;

import androidx.annotation.Nullable;
import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Clase;
import com.example.perfectaimagen.models.Course;

import java.util.List;

public class ClasesActivity extends AppCompatActivity {
    public static final String EXTRA_CLASES = "extra_clases";
    public static final String EXTRA_CURSO_NOMBRE = "extra_curso_nombre";

    private RecyclerView recyclerView;
    private TextView tvNoClases, tvClasesTitle;
    private ClaseAdapter claseAdapter;

    @Override
    protected void onCreate(@Nullable Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_clases);

        recyclerView = findViewById(R.id.recycler_view_clases);
        tvNoClases = findViewById(R.id.tv_no_clases);
        tvClasesTitle = findViewById(R.id.tv_clases_title);

        // Obtener datos del intent
        List<Clase> clases = (List<Clase>) getIntent().getSerializableExtra(EXTRA_CLASES);
        String cursoNombre = getIntent().getStringExtra(EXTRA_CURSO_NOMBRE);
        if (cursoNombre != null) {
            tvClasesTitle.setText("Clases de " + cursoNombre);
        }

        if (clases == null || clases.isEmpty()) {
            tvNoClases.setVisibility(View.VISIBLE);
        } else {
            tvNoClases.setVisibility(View.GONE);
            recyclerView.setLayoutManager(new LinearLayoutManager(this));
            claseAdapter = new ClaseAdapter(clases, this);
            recyclerView.setAdapter(claseAdapter);
        }
    }
} 