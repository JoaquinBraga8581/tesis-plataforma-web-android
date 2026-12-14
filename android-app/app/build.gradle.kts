plugins {
    alias(libs.plugins.android.application)
    id("com.google.gms.google-services")
}

android {
    namespace = "com.example.perfectaimagen"
    compileSdk = 34

    defaultConfig {
        applicationId = "com.example.perfectaimagen"
        minSdk = 30
        targetSdk = 34
        versionCode = 1
        versionName = "1.0"

        testInstrumentationRunner = "androidx.test.runner.AndroidJUnitRunner"
    }

    buildTypes {
        release {
            isMinifyEnabled = false
            proguardFiles(
                getDefaultProguardFile("proguard-android-optimize.txt"),
                "proguard-rules.pro"
            )
        }
    }
    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_11
        targetCompatibility = JavaVersion.VERSION_11
    }
    buildFeatures {
        viewBinding = true
    }

}

dependencies {
    // Firebase BOM - mantiene todas las versiones de Firebase sincronizadas
    implementation(platform("com.google.firebase:firebase-bom:33.6.0"))

    // Firebase Authentication y Analytics
    implementation("com.google.firebase:firebase-auth")
    implementation("com.google.firebase:firebase-analytics")

    // Google Sign-In - versión actualizada y compatible
    implementation("com.google.android.gms:play-services-auth:21.2.0")

    // Retrofit para llamadas API
    implementation(libs.retrofit)
    implementation(libs.retrofit.converter.gson)

    // OkHttp para interceptores y logging
    implementation(libs.okhttp)
    implementation(libs.okhttp.logging)

    // GSON para parseo JSON
    implementation(libs.gson)

    // Material Design y UI
    implementation(libs.material)
    implementation(libs.appcompat)
    implementation(libs.constraintlayout)
    implementation(libs.lifecycle.livedata.ktx)
    implementation(libs.lifecycle.viewmodel.ktx)
    implementation(libs.navigation.fragment)
    implementation(libs.navigation.ui)

    // Glide para carga de imágenes
    implementation("com.github.bumptech.glide:glide:4.15.1")
    annotationProcessor("com.github.bumptech.glide:compiler:4.15.1")

    // Play Services Location (si lo necesitas)
    implementation(libs.play.services.location)

    // Testing
    testImplementation(libs.junit)
    androidTestImplementation(libs.ext.junit)

    // Custom Tabs para MercadoPago
    implementation("androidx.browser:browser:1.4.0")
}