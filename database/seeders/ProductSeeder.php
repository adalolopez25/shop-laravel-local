<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener usuario admin
        $admin = User::where('role', 'admin')->first() ?? User::first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@store.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        $products = [
            // Tecnología & Gaming
            [
                'name' => 'MacBook Pro M3 Max 16"',
                'description' => 'Potencia extrema para profesionales. Chip M3 Max, 64GB RAM, 2TB SSD.',
                'price' => 4299.00,
                'stock' => 8,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1517336714467-d13a2323422e?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'iPhone 15 Pro Max 1TB',
                'description' => 'Titanio aeroespacial, cámara Pro, Dynamic Island. Máximo almacenamiento.',
                'price' => 1599.00,
                'stock' => 15,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d256e?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'iPad Pro 12.9" M2',
                'description' => 'Pantalla Liquid Retina XDR, compatible con Apple Pencil 2. Perfecto para creativos.',
                'price' => 1399.00,
                'stock' => 12,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Apple Watch Ultra 2',
                'description' => 'Reloj deportivo premium. GPS dual, 100m resistencia al agua, 36h batería.',
                'price' => 799.00,
                'stock' => 20,
                'category' => 'wearables',
                'image' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'AirPods Max Space Gray',
                'description' => 'Cancelación de ruido adaptativa, sonido de alta fidelidad, 20h batería.',
                'price' => 549.00,
                'stock' => 25,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1600086827875-7aacd43bd3b1?w=800&auto=format&fit=crop&q=80',
            ],

            // Gaming (tecnología)
            [
                'name' => 'NVIDIA RTX 4090 Founders Edition',
                'description' => '24GB GDDR6X, DLSS 3, la GPU más potente del mercado para 4K/8K gaming.',
                'price' => 1799.00,
                'stock' => 5,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1664132049254-071a93164966?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'PlayStation 5 Digital Edition',
                'description' => 'Consola next-gen con SSD ultra rápido, ray tracing, sin lector de discos.',
                'price' => 399.00,
                'stock' => 18,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Xbox Series X 1TB',
                'description' => '12 TFLOPS, 4K a 120fps, compatible con todas las generaciones anteriores.',
                'price' => 499.00,
                'stock' => 14,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1621259182978-fbf0da6f5e40?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'description' => 'Pantalla OLED de 7", mejor audio, base ajustable. Perfecto portátil.',
                'price' => 349.00,
                'stock' => 22,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1601142754135-9856c8d30b9c?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Steam Deck 512GB',
                'description' => 'Handheld gaming PC, pantalla táctil 7", almacenamiento NVMe SSD.',
                'price' => 649.00,
                'stock' => 9,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1642104704074-907c0698cbd9?w=800&auto=format&fit=crop&q=80',
            ],

            // Periféricos
            [
                'name' => 'Teclado Mecánico Keychron Q6',
                'description' => 'Layout 100%, aluminio CNC, switches Gateron hot-swappable, retroiluminación RGB.',
                'price' => 199.00,
                'stock' => 30,
                'category' => 'peripherals',
                'image' => 'https://images.unsplash.com/photo-1626958390898-162d3577f293?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Mouse Logitech G Pro X Superlight',
                'description' => '63g ultra ligero, sensor HERO 25K, switches ópticos, 70h batería.',
                'price' => 149.00,
                'stock' => 35,
                'category' => 'peripherals',
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Monitor Samsung Odyssey G9 Neo',
                'description' => '49" super ultrawide 32:9, 240Hz, QLED, Mini-LED, 1ms, G-Sync Ultimate.',
                'price' => 1999.00,
                'stock' => 6,
                'category' => 'peripherals',
                'image' => 'https://images.unsplash.com/photo-1616763355548-1b606f439f86?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Auriculares Sony WH-1000XM5',
                'description' => 'Cancelación de ruido líder, 30h batería, control táctil, asistente de voz.',
                'price' => 399.00,
                'stock' => 28,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Micrófono Blue Yeti X',
                'description' => 'USB condenser mic, 4 patrones polares, LED multitrack, control táctil.',
                'price' => 169.00,
                'stock' => 16,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1590602847869-f6e6a7cbaef6?w=800&auto=format&fit=crop&q=80',
            ],

            // Audio
            [
                'name' => 'Soundbar Sonos Arc',
                'description' => 'Sonido surround Dolby Atmos, 11 drivers, compatible con Alexa y Google Assistant.',
                'price' => 899.00,
                'stock' => 10,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Parlantes JBL Charge 5',
                'description' => 'Bluetooth, 20h batería, resistencia IP67 al agua y polvo, powerbank integrado.',
                'price' => 179.00,
                'stock' => 40,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Audífonos Sennheiser HD 660S',
                'description' => 'Open-back, sonido de referencia, 150Ω, perfectos para mezcla y mastering.',
                'price' => 499.00,
                'stock' => 12,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Interface de Audio Focusrite Scarlett 2i2',
                'description' => '3ra generación, 2 entradas combo XLR/TRS, 24-bit/192kHz, incluye software.',
                'price' => 169.00,
                'stock' => 25,
                'category' => 'audio',
                'image' => 'https://images.unsplash.com/photo-1579113800032-c38bd7635818?w=800&auto=format&fit=crop&q=80',
            ],

            // Oficina y Productividad
            [
                'name' => 'Silla Herman Miller Aeron',
                'description' => 'Ergonomía premium, malla transpirable, soporte lumbar ajustable, 12 años garantía.',
                'price' => 1599.00,
                'stock' => 7,
                'category' => 'office',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Escritorio Elevable Fully Jarvis',
                'description' => 'Madera laminada 160x80cm, motor dual, 4 memorias, controlador digital.',
                'price' => 899.00,
                'stock' => 9,
                'category' => 'office',
                'image' => 'https://images.unsplash.com/photo-1518458028785-8fbcd101ebb9?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Lámpara LED BenQ ScreenBar',
                'description' => 'Iluminación inteligente para monitores, control automático de brillo, sin reflejos.',
                'price' => 99.00,
                'stock' => 32,
                'category' => 'office',
                'image' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Webcam Logitech Brio 4K',
                'description' => '4K Ultra HD, HDR, campo de vista ajustable, Windows Hello, cancelación de ruido.',
                'price' => 199.00,
                'stock' => 18,
                'category' => 'office',
                'image' => 'https://images.unsplash.com/photo-1589256469067-ea99122bbdc4?w=800&auto=format&fit=crop&q=80',
            ],

            // Fotografía y Video
            [
                'name' => 'Cámara Sony A7IV',
                'description' => 'Full-frame 33MP, video 4K 60p, estabilización 5.5 stops, autofoco real-time.',
                'price' => 2499.00,
                'stock' => 8,
                'category' => 'photography',
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Lente Sony FE 24-70mm f/2.8 GM II',
                'description' => 'Zoom estándar profesional, construcción sellada, enfoque rápido y silencioso.',
                'price' => 2299.00,
                'stock' => 6,
                'category' => 'photography',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Drone DJI Mavic 3 Pro',
                'description' => 'Triple cámara Hasselblad, 43min vuelo, 15km rango, sensor 4/3 CMOS.',
                'price' => 2199.00,
                'stock' => 4,
                'category' => 'photography',
                'image' => 'https://images.unsplash.com/photo-1473968512647-3e447244af8f?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'GoPro Hero 12 Black',
                'description' => 'Video 5.3K 60fps, HyperSmooth 6.0, HDR, 10-bit color, batería extendida.',
                'price' => 399.00,
                'stock' => 24,
                'category' => 'photography',
                'image' => 'https://images.unsplash.com/photo-1513595207829-9dcf8a6e2c0a?w=800&auto=format&fit=crop&q=80',
            ],

            // Smart Home
            [
                'name' => 'Google Nest Hub Max',
                'description' => 'Pantalla 10" Smart Display, cámara para videollamadas, control por gestos.',
                'price' => 229.00,
                'stock' => 21,
                'category' => 'smart_home',
                'image' => 'https://images.unsplash.com/photo-1558089687-f282ffcbc0d4?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Philips Hue Starter Kit',
                'description' => '3 bombillas Color, bridge, control por app, compatible con Alexa/Google/HomeKit.',
                'price' => 199.00,
                'stock' => 30,
                'category' => 'smart_home',
                'image' => 'https://images.unsplash.com/photo-1492446845049-9c50cc313f00?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Robot Aspirador iRobot Roomba s9+',
                'description' => 'Aspiración potente, mapeo inteligente, base de auto-vaciado, app control.',
                'price' => 1299.00,
                'stock' => 11,
                'category' => 'smart_home',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Termostato Nest Learning 3rd Gen',
                'description' => 'Aprende tu rutina, ahorra energía, control remoto, compatible con HVAC.',
                'price' => 249.00,
                'stock' => 19,
                'category' => 'smart_home',
                'image' => 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?w=800&auto=format&fit=crop&q=80',
            ],

            // Wearables
            [
                'name' => 'Samsung Galaxy Watch 6 Classic',
                'description' => '47mm, pantalla Super AMOLED, monitor de salud completo, 40h batería.',
                'price' => 429.00,
                'stock' => 26,
                'category' => 'wearables',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Fitbit Charge 6',
                'description' => 'Monitor actividad 24/7, GPS integrado, ECG app, 7 días batería.',
                'price' => 159.00,
                'stock' => 38,
                'category' => 'wearables',
                'image' => 'https://images.unsplash.com/photo-1576243345690-4e4b79b63288?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Oculus Quest 3 512GB',
                'description' => 'VR standalone, pancake lenses, Mixed Reality, Snapdragon XR2 Gen 2.',
                'price' => 649.00,
                'stock' => 14,
                'category' => 'wearables',
                'image' => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800&auto=format&fit=crop&q=80',
            ],

            // Almacenamiento (tecnología)
            [
                'name' => 'SSD Samsung 990 Pro 4TB',
                'description' => 'NVMe PCIe 4.0, velocidades 7450/6900 MB/s, optimizado para gaming.',
                'price' => 399.00,
                'stock' => 22,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'NAS Synology DS923+ 4-Bay',
                'description' => '4 bahías, procesador AMD, 4GB RAM expandible, múltiples servicios.',
                'price' => 699.00,
                'stock' => 8,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=800&auto=format&fit=crop&q=80',
            ],

            // Networking (tecnología)
            [
                'name' => 'Router ASUS ROG Rapture GT-AXE16000',
                'description' => 'Quad-band WiFi 6E, 16 streams, 2.5G WAN/LAN, gaming optimization.',
                'price' => 699.00,
                'stock' => 12,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&auto=format&fit=crop&q=80',
            ],

            // Más productos para tener variedad
            [
                'name' => 'Mac Studio M2 Ultra',
                'description' => 'Estación de trabajo compacta, hasta 24-core CPU, 76-core GPU, 192GB RAM.',
                'price' => 3999.00,
                'stock' => 3,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Surface Laptop Studio 2',
                'description' => 'Pantalla táctil Dynamic Woven, RTX 4060, para creativos y desarrolladores.',
                'price' => 2699.00,
                'stock' => 7,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Razer Blade 18',
                'description' => 'Gaming laptop 18", RTX 4090, mini-LED 4K, procesador Intel i9 de 13gen.',
                'price' => 4299.00,
                'stock' => 4,
                'category' => 'technology',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&auto=format&fit=crop&q=80',
            ],
        ];

        echo "Creando productos con URLs directas de Unsplash...\n";

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($products as $index => $productData) {
            echo "Procesando producto " . ($index + 1) . "/" . count($products) . ": {$productData['name']}\n";

            // Preparar datos
            $data = [
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'stock' => $productData['stock'],
                'user_id' => $admin->id,
                'category' => $productData['category'] ?? 'technology',
                'sku' => 'SKU-' . strtoupper(Str::random(8)),
                'barcode' => 'BC-' . rand(1000000000, 9999999999),
                'image' => $productData['image'], // URL DIRECTA de Unsplash
            ];

            // Buscar si ya existe por nombre
            $existingProduct = Product::where('name', $productData['name'])->first();

            if ($existingProduct) {
                // Actualizar producto existente
                $existingProduct->update($data);
                $updatedCount++;
                echo "  ✓ Actualizado (ID: {$existingProduct->id})\n";
            } else {
                // Crear nuevo producto
                $product = Product::create($data);
                $createdCount++;
                echo "  ✓ Creado (ID: {$product->id})\n";
            }

            // Pequeña pausa para evitar sobrecarga
            if ($index % 5 === 0) {
                usleep(100000); // 100ms
            }
        }

        echo "\n✅ ¡Seeder completado!\n";
        echo "📊 Estadísticas:\n";
        echo "   - Productos creados: {$createdCount}\n";
        echo "   - Productos actualizados: {$updatedCount}\n";
        echo "   - Total procesados: " . count($products) . "\n";
        echo "📸 Todas las imágenes están en URLs directas de Unsplash\n";
        echo "🌐 Funcionará perfectamente en Render.com\n";

        // Mostrar resumen por categoría
        $categories = Product::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        echo "\n📁 Distribución por categorías:\n";
        foreach ($categories as $cat) {
            echo "   - {$cat->category}: {$cat->count} productos\n";
        }
    }
}
