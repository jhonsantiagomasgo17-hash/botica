<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos - Farmacia</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #667eea;
        }

        .header-title {
            color: #667eea;
            font-size: 2.2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-title i {
            font-size: 2.5rem;
        }

        .container-box {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            margin-bottom: 40px;
        }

        .section-title {
            text-align: center;
            color: #333;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 35px;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .category-section {
            margin-bottom: 45px;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 15px 20px;
            border-radius: 12px;
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
        }

        .category-header i {
            font-size: 1.6rem;
        }

        .higiene-header {
            background: linear-gradient(135deg, #00d4ff, #0099cc);
        }

        .bebe-header {
            background: linear-gradient(135deg, #ff69b4, #ff1493);
        }

        .medicamento-header {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            border: 2px solid #f0f0f0;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .product-card:hover::before {
            left: 100%;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .product-category {
            display: inline-block;
            font-size: 0.85rem;
            color: #666;
            background: #f5f5f5;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 1.6rem;
            font-weight: 700;
            color: #667eea;
            display: flex;
            align-items: baseline;
            gap: 5px;
        }

        .product-price span {
            font-size: 0.9rem;
            color: #999;
            font-weight: 500;
        }

        .footer-section {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
            margin-top: 40px;
        }

        .btn-volver {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 12px 40px;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-volver:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-volver:active {
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }

            .header-title i {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 15px;
            }

            .product-card {
                padding: 15px;
            }

            .product-name {
                font-size: 1rem;
            }

            .product-price {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .container-box {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="container">
        <h1 class="header-title">
            <i class="fas fa-pills"></i>
            Farmacia MediCare
        </h1>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL -->
<div class="container">
    <div class="container-box">

        <h2 class="section-title">
            <i class="fas fa-list" style="color: #667eea;"></i>
            Nuestros Productos
        </h2>

        <!-- CATEGORÍA: HIGIENE PERSONAL -->
        <div class="category-section">
            <div class="category-header higiene-header">
                <i class="fas fa-soap"></i>
                Higiene Personal
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-name">Jabón antibacterial</div>
                    <div class="product-category">Higiene Personal</div>
                    <div class="product-price">S/ <span>5.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Pasta y cepillo dental</div>
                    <div class="product-category">Higiene Personal</div>
                    <div class="product-price">S/ <span>8.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Desodorante</div>
                    <div class="product-category">Higiene Personal</div>
                    <div class="product-price">S/ <span>10.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Shampoo</div>
                    <div class="product-category">Higiene Personal</div>
                    <div class="product-price">S/ <span>12.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Papel higiénico</div>
                    <div class="product-category">Higiene Personal</div>
                    <div class="product-price">S/ <span>6.00</span></div>
                </div>
            </div>
        </div>

        <!-- CATEGORÍA: CUIDADO DEL BEBÉ -->
        <div class="category-section">
            <div class="category-header bebe-header">
                <i class="fas fa-baby"></i>
                Cuidado del Bebé
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-name">Pañales</div>
                    <div class="product-category">Cuidado del Bebé</div>
                    <div class="product-price">S/ <span>25.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Toallitas húmedas</div>
                    <div class="product-category">Cuidado del Bebé</div>
                    <div class="product-price">S/ <span>9.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Crema antipañalitis</div>
                    <div class="product-category">Cuidado del Bebé</div>
                    <div class="product-price">S/ <span>15.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Shampoo sin lágrimas</div>
                    <div class="product-category">Cuidado del Bebé</div>
                    <div class="product-price">S/ <span>13.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Biberones</div>
                    <div class="product-category">Cuidado del Bebé</div>
                    <div class="product-price">S/ <span>18.00</span></div>
                </div>
            </div>
        </div>

        <!-- CATEGORÍA: MEDICAMENTOS -->
        <div class="category-section">
            <div class="category-header medicamento-header">
                <i class="fas fa-capsules"></i>
                Medicamentos
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-name">Paracetamol</div>
                    <div class="product-category">Medicamentos</div>
                    <div class="product-price">S/ <span>3.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Ibuprofeno</div>
                    <div class="product-category">Medicamentos</div>
                    <div class="product-price">S/ <span>4.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Antigripales</div>
                    <div class="product-category">Medicamentos</div>
                    <div class="product-price">S/ <span>7.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Antiácidos</div>
                    <div class="product-category">Medicamentos</div>
                    <div class="product-price">S/ <span>5.00</span></div>
                </div>
                <div class="product-card">
                    <div class="product-name">Alcohol y gasas</div>
                    <div class="product-category">Medicamentos</div>
                    <div class="product-price">S/ <span>6.00</span></div>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer-section">
            <a href="inicio.php" class="btn-volver">
                <i class="fas fa-arrow-left"></i>
                Volver al inicio
            </a>
        </div>

    </div>
</div>

</body>
</html>