package com.example.perfectaimagen.ui.activities;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Product;
import com.example.perfectaimagen.utils.SessionManager;
import com.google.android.material.button.MaterialButton;

import java.util.ArrayList;
import java.util.List;

public class ProductAdapter extends RecyclerView.Adapter<ProductAdapter.ProductViewHolder> {
    
    private Context context;
    private List<Product> products;
    private OnProductClickListener clickListener;
    private OnProductClickListener buyListener;
    private SessionManager sessionManager;
    
    public interface OnProductClickListener {
        void onProductClick(Product product);
        void onBuyClick(Product product);
    }
    
    public ProductAdapter(Context context, OnProductClickListener clickListener, OnProductClickListener buyListener) {
        this.context = context;
        this.clickListener = clickListener;
        this.buyListener = buyListener;
        this.products = new ArrayList<>();
        this.sessionManager = new SessionManager(context);
    }
    
    public void setProducts(List<Product> products) {
        this.products = products;
        notifyDataSetChanged();
    }
    
    @NonNull
    @Override
    public ProductViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_product, parent, false);
        return new ProductViewHolder(view);
    }
    
    @Override
    public void onBindViewHolder(@NonNull ProductViewHolder holder, int position) {
        Product product = products.get(position);
        holder.bind(product);
    }
    
    @Override
    public int getItemCount() {
        return products.size();
    }
    
    class ProductViewHolder extends RecyclerView.ViewHolder {
        
        private ImageView ivProduct;
        private TextView tvProductName;
        private TextView tvProductPrice;
        private TextView tvProductDescription;
        private MaterialButton btnBuy;
        
        public ProductViewHolder(@NonNull View itemView) {
            super(itemView);
            
            ivProduct = itemView.findViewById(R.id.iv_product);
            tvProductName = itemView.findViewById(R.id.tv_product_name);
            tvProductPrice = itemView.findViewById(R.id.tv_product_price);
            tvProductDescription = itemView.findViewById(R.id.tv_product_description);
            btnBuy = itemView.findViewById(R.id.btn_buy);
            
            // Debug para verificar que se encontraron los views
            android.util.Log.d("ProductAdapter", "Views encontrados - Precio: " + (tvProductPrice != null ? "SÍ" : "NO"));
            
            // Click en el item completo
            itemView.setOnClickListener(v -> {
                int position = getAdapterPosition();
                if (position != RecyclerView.NO_POSITION && clickListener != null) {
                    clickListener.onProductClick(products.get(position));
                }
            });
            
            // Click en el botón de compra
            btnBuy.setOnClickListener(v -> {
                int position = getAdapterPosition();
                if (position != RecyclerView.NO_POSITION && buyListener != null) {
                    buyListener.onBuyClick(products.get(position));
                }
            });
        }
        
        public void bind(Product product) {
            tvProductName.setText(product.getName());
            
            // Debug del precio
            android.util.Log.d("ProductAdapter", "Producto: " + product.getName() + ", Precio: " + product.getPrice());
            android.util.Log.d("ProductAdapter", "TextView precio encontrado: " + (tvProductPrice != null ? "SÍ" : "NO"));
            
            // Mejorar visualización del precio
            if (product.getPrice() > 0) {
                String precioTexto = "$" + String.format("%.2f", product.getPrice());
                tvProductPrice.setText(precioTexto);
                tvProductPrice.setVisibility(View.VISIBLE);
                android.util.Log.d("ProductAdapter", "Precio asignado: " + precioTexto);
            } else {
                tvProductPrice.setText("Precio no disponible");
                tvProductPrice.setVisibility(View.VISIBLE);
                android.util.Log.d("ProductAdapter", "Precio no disponible asignado");
            }
            
            // Manejar descripción null o vacía
            String description = product.getDescription();
            if (description != null && !description.trim().isEmpty()) {
                tvProductDescription.setText(description);
                tvProductDescription.setVisibility(View.VISIBLE);
            } else {
                tvProductDescription.setVisibility(View.GONE);
            }
            
            // Verificar si el usuario está logueado
            if (!sessionManager.isLoggedIn()) {
                btnBuy.setText("Iniciar Sesión");
                btnBuy.setEnabled(true);
                return;
            }
            
            // Mostrar información de stock y estado de compra
            if (product.getStock() > 0) {
                if (product.isPurchased()) {
                    btnBuy.setText("Adquirido");
                    btnBuy.setEnabled(false);
                    btnBuy.setBackgroundTintList(android.content.res.ColorStateList.valueOf(0xFF4CAF50)); // Verde
                } else {
                    btnBuy.setText("Comprar con MercadoPago");
                    btnBuy.setEnabled(true);
                    btnBuy.setBackgroundTintList(android.content.res.ColorStateList.valueOf(0xFF2196F3)); // Azul
                }
            } else {
                btnBuy.setText("Sin Stock");
                btnBuy.setEnabled(false);
                btnBuy.setBackgroundTintList(android.content.res.ColorStateList.valueOf(0xFF9E9E9E)); // Gris
            }
            
            // Cargar imagen con Glide
            if (product.getImageUrl() != null && !product.getImageUrl().isEmpty()) {
                Glide.with(context)
                        .load(product.getImageUrl())
                        .placeholder(R.drawable.ic_launcher_background)
                        .error(R.drawable.ic_launcher_background)
                        .into(ivProduct);
            } else {
                ivProduct.setImageResource(R.drawable.ic_launcher_background);
            }
        }
    }
} 