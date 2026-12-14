package com.example.perfectaimagen.ui.activities;

import android.content.Context;
import android.content.Intent;
import android.graphics.drawable.Drawable;
import android.net.Uri;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.core.content.ContextCompat;
import androidx.recyclerview.widget.RecyclerView;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Clase;

import java.util.List;

public class ClaseAdapter extends RecyclerView.Adapter<ClaseAdapter.ClaseViewHolder> {
    private List<Clase> clases;
    private Context context;

    public ClaseAdapter(List<Clase> clases, Context context) {
        this.clases = clases;
        this.context = context;
    }

    @NonNull
    @Override
    public ClaseViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_clase, parent, false);
        return new ClaseViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull ClaseViewHolder holder, int position) {
        Clase clase = clases.get(position);
        holder.tvNombreClase.setText(clase.getNombre());
        holder.tvNumeroClase.setText("Clase #" + (position + 1));
        holder.tvFechaClase.setText("Fecha: " + (clase.getFecha() != null ? clase.getFecha() : "No especificada"));

        // Define icon size in dp and convert to pixels
        int iconSizeInDp = 24;
        float density = context.getResources().getDisplayMetrics().density;
        int iconSizeInPixels = (int) (iconSizeInDp * density);

        // Define padding in dp and convert to pixels
        int paddingInDp = 8;
        int paddingInPixels = (int) (paddingInDp * density);

        // Get, resize, and set drawables
        Drawable pdfDrawable = ContextCompat.getDrawable(context, R.drawable.ic_pdf);
        if (pdfDrawable != null) {
            pdfDrawable.setBounds(0, 0, iconSizeInPixels, iconSizeInPixels);
            holder.btnVerPdf.setCompoundDrawables(pdfDrawable, null, null, null);
            holder.btnVerPdf.setCompoundDrawablePadding(paddingInPixels);
        }

        Drawable videoDrawable = ContextCompat.getDrawable(context, R.drawable.ic_video);
        if (videoDrawable != null) {
            videoDrawable.setBounds(0, 0, iconSizeInPixels, iconSizeInPixels);
            holder.btnVerVideo.setCompoundDrawables(videoDrawable, null, null, null);
            holder.btnVerVideo.setCompoundDrawablePadding(paddingInPixels);
        }

        Drawable zoomDrawable = ContextCompat.getDrawable(context, R.drawable.ic_zoom);
        if (zoomDrawable != null) {
            zoomDrawable.setBounds(0, 0, iconSizeInPixels, iconSizeInPixels);
            holder.btnIrZoom.setCompoundDrawables(zoomDrawable, null, null, null);
            holder.btnIrZoom.setCompoundDrawablePadding(paddingInPixels);
        }

        holder.btnVerPdf.setOnClickListener(v -> abrirEnlace(clase.getUrlPdf()));
        holder.btnVerVideo.setOnClickListener(v -> abrirEnlace(clase.getGrabacion()));
        holder.btnIrZoom.setOnClickListener(v -> abrirEnlace(clase.getUrlZoom()));
    }

    private void abrirEnlace(String url) {
        if (url == null || url.isEmpty()) {
            Toast.makeText(context, "Enlace no disponible", Toast.LENGTH_SHORT).show();
            return;
        }
        if (!url.startsWith("http://") && !url.startsWith("https://")) {
            Toast.makeText(context, "El enlace no es válido", Toast.LENGTH_SHORT).show();
            return;
        }
        Intent intent = new Intent(Intent.ACTION_VIEW, Uri.parse(url));
        context.startActivity(intent);
    }

    @Override
    public int getItemCount() {
        return clases.size();
    }

    static class ClaseViewHolder extends RecyclerView.ViewHolder {
        TextView tvNombreClase, tvNumeroClase, tvFechaClase;
        Button btnVerPdf, btnVerVideo, btnIrZoom;

        public ClaseViewHolder(@NonNull View itemView) {
            super(itemView);
            tvNombreClase = itemView.findViewById(R.id.tv_nombre_clase);
            tvNumeroClase = itemView.findViewById(R.id.tv_numero_clase);
            tvFechaClase = itemView.findViewById(R.id.tv_fecha_clase);
            btnVerPdf = itemView.findViewById(R.id.btn_ver_pdf);
            btnVerVideo = itemView.findViewById(R.id.btn_ver_video);
            btnIrZoom = itemView.findViewById(R.id.btn_ir_zoom);
        }
    }
}