plugins {
    id("com.android.application")
    id("org.jetbrains.kotlin.android")
}

android {
    namespace = "com.mithraads.app"
    compileSdk = 34

    defaultConfig {
        minSdk = 24
        targetSdk = 34
        versionCode = 20
        versionName = "2.0.0-olx"
    }

    flavorDimensions += "mode"
    productFlavors {
        create("user") {
            dimension = "mode"
            applicationId = "com.mithraads.app"
            buildConfigField("String", "START_URL", "\"https://mithraads.com/\"")
            resValue("string", "app_name", "mithraads.com")
        }
        create("admin") {
            dimension = "mode"
            applicationId = "com.mithraads.admin"
            buildConfigField("String", "START_URL", "\"https://mithraads.com/admin/\"")
            resValue("string", "app_name", "mithraads Admin")
        }
    }

    signingConfigs {
        create("ciRelease") {
            val ksPath = System.getenv("ANDROID_KEYSTORE_PATH")
            if (!ksPath.isNullOrBlank()) {
                storeFile = file(ksPath)
                storePassword = System.getenv("ANDROID_KEYSTORE_PASS") ?: "mithraads2026"
                keyAlias = System.getenv("ANDROID_KEY_ALIAS") ?: "mithraads"
                keyPassword = System.getenv("ANDROID_KEY_PASS") ?: "mithraads2026"
            }
        }
    }

    buildTypes {
        release {
            isMinifyEnabled = false
            val ksPath = System.getenv("ANDROID_KEYSTORE_PATH")
            signingConfig = if (!ksPath.isNullOrBlank()) {
                signingConfigs.getByName("ciRelease")
            } else {
                signingConfigs.getByName("debug")
            }
        }
        debug {
            isMinifyEnabled = false
        }
    }

    buildFeatures {
        buildConfig = true
    }

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }
    kotlinOptions {
        jvmTarget = "17"
    }
}

dependencies {
    implementation("androidx.core:core-ktx:1.13.1")
    implementation("androidx.appcompat:appcompat:1.7.0")
    implementation("androidx.swiperefreshlayout:swiperefreshlayout:1.1.0")
}
