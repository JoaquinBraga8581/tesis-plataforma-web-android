package com.example.perfectaimagen.ui.activities;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.GridLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.example.perfectaimagen.R;
import com.example.perfectaimagen.models.Product;
import com.example.perfectaimagen.repositories.ProductRepository;
import com.example.perfectaimagen.utils.ApiCallback;
import com.example.perfectaimagen.utils.SessionManager;
import com.google.android.material.bottomnavigation.BottomNavigationView;
import androidx.browser.customtabs.CustomTabsIntent;

import java.util.ArrayList;
import java.util.List;

public class TiendaActivity extends AppCompatActivity {
    
    private static final String TAG = "TiendaActivity";
    
    private RecyclerView recyclerView;
    private ProgressBar progressBar;
    private TextView tvNoProducts;
    private ProductRepository productRepository;
    private SessionManager sessionManager;
    private ProductAdapter productAdapter;
    private List<Product> allProducts = new ArrayList<>();
    private BottomNavigationView bottomNavigationView;
    
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_tienda);
        
        Log.d(TAG, "TiendaActivity onCreate iniciado");
        
        // Inicializar componentes
        initializeViews();
        initializeRepositories();
        setupRecyclerView();
        setupBottomNavigation();
        loadProducts();
    }

    private void initializeViews() {
        recyclerView = findViewById(R.id.recycler_view_products);
        progressBar = findViewById(R.id.progress_bar);
        tvNoProducts = findViewById(R.id.tv_no_products);
        bottomNavigationView = findViewById(R.id.bottom_navigation);
        
        Log.d(TAG, "Views inicializados");
    }

    private void initializeRepositories() {
        productRepository = new ProductRepository(this);
        sessionManager = new SessionManager(this);
        
        Log.d(TAG, "Repositorios inicializados");
    }

    private void setupRecyclerView() {
        productAdapter = new ProductAdapter(this, 
            new ProductAdapter.OnProductClickListener() {
                @Override
                public void onProductClick(Product product) {
                    // Manejar clic en producto
                    handleProductClick(product);
                }
                
                @Override
                public void onBuyClick(Product product) {
                    // Manejar clic en botón de compra
                    handleBuyClick(product);
                }
            },
            new ProductAdapter.OnProductClickListener() {
                @Override
                public void onProductClick(Product product) {
                    // Manejar clic en producto
                    handleProductClick(product);
                }
                
                @Override
                public void onBuyClick(Product product) {
                    // Manejar clic en botón de compra
                    handleBuyClick(product);
                }
            }
        );
        
        recyclerView.setLayoutManager(new GridLayoutManager(this, 2));
        recyclerView.setAdapter(productAdapter);
        
        Log.d(TAG, "RecyclerView configurado");
    }

    private void setupBottomNavigation() {
        // Marcar la tienda como seleccionada
        bottomNavigationView.setSelectedItemId(R.id.navigation_dashboard);
        
        bottomNavigationView.setOnItemSelectedListener(item -> {
            int itemId = item.getItemId();
            
            if (itemId == R.id.navigation_home) {
                // Navegar al Home
                Intent intent = new Intent(this, MainActivity.class);
                intent.addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP);
                startActivity(intent);
                return true;
            } else if (itemId == R.id.navigation_dashboard) {
                // Ya estamos en la tienda
                return true;
            } else if (itemId == R.id.navigation_notifications) {
                // Navegar a Cursos
                Intent intent = new Intent(this, CursosActivity.class);
                startActivity(intent);
                return true;
            }
            
            return false;
        });
    }

    private void loadProducts() {
        Log.d(TAG, "Iniciando carga de productos");
        progressBar.setVisibility(View.VISIBLE);
        tvNoProducts.setVisibility(View.GONE);
        
        productRepository.getProducts(new ApiCallback<List<Product>>() {
            @Override
            public void onSuccess(List<Product> products) {
                Log.d(TAG, "Productos cargados exitosamente: " + (products != null ? products.size() : "null"));
                progressBar.setVisibility(View.GONE);
                
                if (products != null) {
                    allProducts = products;
                    
                    // Debug de productos
                    for (Product product : products) {
                        Log.d(TAG, "Producto: " + product.getName() + 
                              ", Precio: " + product.getPrice() + 
                              ", Stock: " + product.getStock() + 
                              ", Descripción: " + product.getDescription());
                    }
                    
                    productAdapter.setProducts(products);
                    
                    if (products.isEmpty()) {
                        tvNoProducts.setVisibility(View.VISIBLE);
                        tvNoProducts.setText("No hay productos disponibles");
                        Log.d(TAG, "Lista de productos vacía");
                    } else {
                        Log.d(TAG, "Productos mostrados: " + products.size());
                    }
                } else {
                    Log.e(TAG, "Lista de productos es null");
                    tvNoProducts.setVisibility(View.VISIBLE);
                    tvNoProducts.setText("Error al cargar productos");
                }
            }

            @Override
            public void onError(String error) {
                Log.e(TAG, "Error al cargar productos: " + error);
                progressBar.setVisibility(View.GONE);
                tvNoProducts.setVisibility(View.VISIBLE);
                tvNoProducts.setText("Error al cargar productos");
            }
        });
    }

    private void handleProductClick(Product product) {
        Log.d(TAG, "Producto clickeado: " + product.getName());
        
        // Mostrar detalles del producto
        showProductDetails(product);
    }
    
    private void handleBuyClick(Product product) {
        Log.d(TAG, "Botón de compra clickeado para: " + product.getName());
        
        if (!sessionManager.isLoggedIn()) {
            Toast.makeText(this, "Debes iniciar sesión para realizar compras", Toast.LENGTH_SHORT).show();
            Intent intent = new Intent(this, LoginActivity.class);
            startActivity(intent);
            return;
        }
        
        // Iniciar pago con MercadoPago
        startMercadoPagoPayment(product);
    }
    
    private void showProductDetails(Product product) {
        new androidx.appcompat.app.AlertDialog.Builder(this)
                .setTitle(product.getName())
                .setMessage("Descripción: " + product.getDescription() + "\n\n" +
                          "Precio: $" + String.format("%.2f", product.getPrice()) + "\n" +
                          "Stock: " + product.getStock() + " unidades")
                .setPositiveButton("Comprar", (dialog, which) -> {
                    startMercadoPagoPayment(product);
                })
                .setNegativeButton("Cancelar", null)
                .show();
    }

    private void startMercadoPagoPayment(Product product) {
        Log.d(TAG, "Iniciando pago con MercadoPago para: " + product.getName());
        
        // Verificar que el usuario esté logueado
        if (!sessionManager.isLoggedIn()) {
            Toast.makeText(this, "Error: Usuario no logueado", Toast.LENGTH_SHORT).show();
            return;
        }
        
        // Verificar que tengamos los datos del usuario
        String userName = sessionManager.getUserName();
        String userEmail = sessionManager.getUserEmail();
        
        if (userName.isEmpty() || userEmail.isEmpty()) {
            Toast.makeText(this, "Error: Datos de usuario incompletos", Toast.LENGTH_SHORT).show();
            return;
        }
        
        Log.d(TAG, "Datos del usuario - Nombre: " + userName + ", Email: " + userEmail);
        Log.d(TAG, "Producto a enviar - ID: " + product.getId() + ", Name: " + product.getName() + ", Price: " + product.getPrice());
        
        // Crear intent para MercadoPagoActivity
        Intent intent = new Intent(this, MercadoPagoActivity.class);
        intent.putExtra("product", product);
        intent.putExtra("curso_id", String.valueOf(product.getId())); // Convertir a String
        
        Log.d(TAG, "Intent creado con curso_id: " + String.valueOf(product.getId()));
        startActivity(intent);
    }
}
