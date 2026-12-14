package com.example.perfectaimagen.ui.activities;

import android.content.Context;
import android.content.res.ColorStateList;
import android.graphics.Color;
import android.os.Build;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.ProgressBar;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.core.content.ContextCompat;
import androidx.recyclerview.widget.RecyclerView;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Clase;
import com.example.perfectaimagen.models.Course;

import java.time.LocalDateTime;
import java.util.ArrayList;
import java.util.List;

public class CourseAdapter extends RecyclerView.Adapter<CourseAdapter.CourseViewHolder> {

    private Context context;
    private List<Course> courses;
    private OnCourseClickListener listener;

    public interface OnCourseClickListener {
        void onCourseClick(Course course);
    }

    public CourseAdapter(Context context, OnCourseClickListener listener) {
        this.context = context;
        this.listener = listener;
        this.courses = new ArrayList<>();
    }

    public void setCourses(List<Course> courses) {
        this.courses = courses;
        notifyDataSetChanged();
    }

    @NonNull
    @Override
    public CourseViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_course, parent, false);
        return new CourseViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull CourseViewHolder holder, int position) {
        Course course = courses.get(position);
        holder.bind(course);
    }

    @Override
    public int getItemCount() {
        return courses.size();
    }

    class CourseViewHolder extends RecyclerView.ViewHolder {

        private TextView tvCourseName;
        private TextView tvInstructor;
        private TextView tvSchedule;
        private TextView tvStatus;
        private ProgressBar progressBar;
        private TextView tvProgress;
        private Button btnJoinClass;

        public CourseViewHolder(@NonNull View itemView) {
            super(itemView);

            tvCourseName = itemView.findViewById(R.id.tv_course_name);
            tvInstructor = itemView.findViewById(R.id.tv_instructor);
            tvSchedule = itemView.findViewById(R.id.tv_schedule);
            tvStatus = itemView.findViewById(R.id.tv_status);
            progressBar = itemView.findViewById(R.id.progress_bar_course);
            tvProgress = itemView.findViewById(R.id.tv_progress);
            btnJoinClass = itemView.findViewById(R.id.btn_join_class);

            btnJoinClass.setOnClickListener(v -> {
                int position = getAdapterPosition();
                if (position != RecyclerView.NO_POSITION && listener != null) {
                    listener.onCourseClick(courses.get(position));
                }
            });
        }

        public void bind(Course course) {
            tvCourseName.setText(course.getName());
            tvInstructor.setText("Curso: " + course.getDescription());
            tvSchedule.setText("Horario: " + course.getSchedule());

            int progress = calculateProgress(course);
            progressBar.setProgress(progress);
            tvProgress.setText(progress + "% completado");

            if (progress == 100) {
                tvStatus.setText("Estado: Completado");
                tvStatus.setTextColor(Color.parseColor("#4CAF50")); // Verde
                tvProgress.setTextColor(Color.parseColor("#4CAF50"));
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.LOLLIPOP) {
                    progressBar.setProgressTintList(ColorStateList.valueOf(Color.parseColor("#4CAF50")));
                }
            } else {
                tvStatus.setText("Estado: " + course.getStatus());
                tvProgress.setTextColor(ContextCompat.getColor(context, R.color.purple_500));

                if ("Activo".equalsIgnoreCase(course.getStatus())) {
                    tvStatus.setTextColor(ContextCompat.getColor(context, R.color.purple_500));
                } else {
                    tvStatus.setTextColor(Color.BLACK);
                }

                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.LOLLIPOP) {
                    progressBar.setProgressTintList(ColorStateList.valueOf(ContextCompat.getColor(context, R.color.purple_500)));
                }
            }

            // Mostrar SIEMPRE el botón para entrar al curso
            btnJoinClass.setVisibility(View.VISIBLE);
            btnJoinClass.setText("Ver curso");
        }

        private int calculateProgress(Course course) {
            if (course.getClases() == null || course.getClases().isEmpty()) {
                return 0;
            }

            List<Clase> clases = course.getClases();
            int totalClasses = clases.size();
            long completedClasses = 0;

            if (android.os.Build.VERSION.SDK_INT >= android.os.Build.VERSION_CODES.O) {
                String now = LocalDateTime.now().toString();
                for (Clase clase : clases) {
                    if (clase.getFecha() != null) {
                        String fechaHora = clase.getFecha() + "T" + (clase.getHora() != null ? clase.getHora() : "00:00:00");
                        if (fechaHora.compareTo(now) < 0) {
                            completedClasses++;
                        }
                    }
                }
            }

            if (totalClasses == 0) {
                return 0;
            }

            return (int) ((((double) completedClasses) / totalClasses) * 100);
        }
    }
}
