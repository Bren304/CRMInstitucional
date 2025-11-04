<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $cuerpo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f8fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 650px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            background: #002855; /* Azul institucional */
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }
        .header img {
            max-height: 60px;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
            font-size: 15px;
            line-height: 1.6;
        }
        .content h2 {
            color: #002855;
            margin-top: 0;
        }
        .images {
            display: flex;
            flex-wrap: wrap; /* Permite que las imágenes pasen a la siguiente línea */
            justify-content: space-between;
            gap: 10px;
            margin: 20px 0;
        }

        .images img {
            height: 200px;         
            width: auto;           
            flex: 1 1 auto;
            object-fit: cover;
            border-radius: 6px;    
        }
        .footer {
            background: #f1f1f1;
            text-align: center;
            font-size: 13px;
            color: #555;
            padding: 15px;
        }
        .footer a {
            color: #002855;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Encabezado -->
        <div class="header">
            <img src="https://www.uts.edu.co/sitio/wp-content/uploads/2021/02/Logo-UTS-1-768x458.png" alt="Logo Universidad">
            <h1>Unidades Tecnológicas de Santander</h1>
        </div>

        <!-- Contenido -->
        <div class="content">
            <h2>Notificación Importante</h2>
            <p>{!! nl2br(e($cuerpo)) !!}</p>

            <!-- Dos imágenes -->
            <div class="images">
                <img src="https://www.uts.edu.co/sitio/wp-content/uploads/2022/07/banner-acreditacion-seccion.jpg" alt="Imagen 1">
            </div>

            <p style="margin-top:20px;">Gracias por tu interés en nuestra universidad.<br>
            Estamos comprometidos con tu futuro académico.</p>
        </div>

        <!-- Pie de página -->
        <div class="footer">
            © {{ date('Y') }} Unidades Tecnológicas de Santander · 
            <a href="mailto:info@universidad.com">info@uts.edu.co</a> · 
            <a href="https://www.universidad.com">www.uts.edu.co</a>
        </div>
    </div>
</body>
</html>
