<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tacna Heroica - Viajes Interprovinciales</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fdd835;
        }

       .logo::before {
    content: url('imagenes/logo.jpeg'); /* Cambia por la ruta real de tu logo */
    margin-right: 0.5rem;  /*separa espacion entre la imagen y el texto que sigue despues*/
    vertical-align: middle;
    display: inline-block;
    transform: scale(0.85); /* Reduce el tamaño al 50% */
}

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-menu a {
            color: #fdd835;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-menu a:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #fdd835;
            transition: width 0.3s ease;
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(0,0,0,0.6)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23000" width="1200" height="600"/><circle cx="200" cy="150" r="3" fill="%23fdd835" opacity="0.3"><animate attributeName="opacity" values="0.3;1;0.3" dur="2s" repeatCount="indefinite"/></circle><circle cx="800" cy="100" r="2" fill="%23fdd835" opacity="0.5"><animate attributeName="opacity" values="0.5;1;0.5" dur="3s" repeatCount="indefinite"/></circle><circle cx="1000" cy="300" r="4" fill="%23fdd835" opacity="0.4"><animate attributeName="opacity" values="0.4;1;0.4" dur="2.5s" repeatCount="indefinite"/></circle></svg>');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 2rem;
            animation: fadeInUp 1s ease-out;
        }

        .hero h1 {
            font-size: 4rem;
            color: #fdd835;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: glow 2s ease-in-out infinite alternate;
        }

        .hero p {
            font-size: 1.3rem;
            color: #fff;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            background: linear-gradient(45deg, #fdd835, #f9a825);
            color: #000;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(253, 216, 53, 0.4);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(253, 216, 53, 0.6);
            background: linear-gradient(45deg, #f9a825, #fdd835);
        }

        /* Sections */
        .section {
            padding: 5rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Routes */
        .routes {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
        }

        .routes .section-title {
            color: #fdd835;
        }

        .routes .service-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-top: 4px solid #fdd835;
            color: white;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #fdd835;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: #fdd835;
            border-radius: 2px;
        }

        /* Services */
        .services {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
        }

        .services .section-title {
            color: #fdd835;
        }

        .services .service-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-top: 4px solid #fdd835;
            color: white;
        }

        .services .service-card h3 {
            color: #fdd835;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            border-top: 4px solid #fdd835;
            backdrop-filter: blur(10px);
            color: white;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(253, 216, 53, 0.2);
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* About */
        .about {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: white;
        }

        .about .section-title {
            color: #fdd835;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-features {
            list-style: none;
            margin-top: 2rem;
        }

        .about-features li {
            padding: 0.5rem 0;
            position: relative;
            padding-left: 2rem;
        }

        .about-features li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #fdd835;
            font-weight: bold;
        }

        .about-image {
            background: linear-gradient(45deg, #fdd835, #f9a825);
            height: 400px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            animation: float 3s ease-in-out infinite;
        }

        /* Contact */
        .contact {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: white;
        }

        .contact .section-title {
            color: #fdd835;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact-info {
            font-size: 1.1rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .contact-item i {
            font-size: 1.5rem;
            color: #fdd835;
            margin-right: 1rem;
            width: 30px;
        }

        .contact-form {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #fdd835;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.9);
            font-size: 1rem;
            color: #333;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        /* New Professional Reservation Form */
        .reservation {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: white;
            min-height: 100vh;
            padding: 8rem 0 5rem 0;
        }

        .reservation .section-title {
            color: #fdd835;
            margin-bottom: 2rem;
        }

        .reservation-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .company-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .company-title {
            color: #fdd835;
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .company-subtitle {
            color: #fdd835;
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .form-main-container {
            display: flex;
            gap: 3rem;
            align-items: flex-start;
        }

        .form-content {
            flex: 1;
            background: rgba(0,0,0,0.6);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid rgba(253, 216, 53, 0.3);
        }

        .bus-illustration {
            width: 200px;
            height: 150px;
            background: rgba(253, 216, 53, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            border: 2px solid rgba(253, 216, 53, 0.3);
        }

        .form-sections {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .form-section {
            background: rgba(253, 216, 53, 0.05);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(253, 216, 53, 0.2);
        }

        .section-header {
            background: rgba(253, 216, 53, 0.1);
            color: #fdd835;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 0.8rem;
            margin: -1.5rem -1.5rem 1.5rem -1.5rem;
            border-radius: 10px 10px 0 0;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-row.two-cols {
            grid-template-columns: 1fr 1fr;
        }

        .form-row.single-col {
            grid-template-columns: 1fr;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            color: #fdd835;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            font-weight: 500;
        }

        .input-group input,
        .input-group select {
            padding: 0.6rem;
            border: 1px solid rgba(253, 216, 53, 0.3);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            font-size: 0.9rem;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #fdd835;
            box-shadow: 0 0 5px rgba(253, 216, 53, 0.3);
        }

        /* Checkbox styling for encomienda option */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin-right: 0.5rem;
            transform: scale(1.2);
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-size: 1rem;
            color: #fdd835;
            cursor: pointer;
        }

        /* Encomienda section hidden by default */
        .encomienda-details {
            display: none;
            margin-top: 1rem;
        }

        .encomienda-details.show {
            display: block;
        }

        .price-display {
            background: rgba(253, 216, 53, 0.1);
            padding: 0.8rem;
            border-radius: 5px;
            border: 1px solid rgba(253, 216, 53, 0.3);
            text-align: center;
            font-weight: bold;
            color: #fdd835;
        }

        .button-container {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            grid-column: 1 / -1;
        }

        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-save {
            background: #28a745;
            color: white;
        }

        .btn-save:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-print {
            background: #dc3545;
            color: white;
        }

        .btn-print:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .company-footer {
            text-align: center;
            margin-top: 2rem;
            color: #fdd835;
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            background: #000;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            from {
                text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            }
            to {
                text-shadow: 2px 2px 4px rgba(0,0,0,0.5), 0 0 20px rgba(253, 216, 53, 0.3);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .form-main-container {
                flex-direction: column;
                gap: 2rem;
            }

            .form-sections {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .bus-illustration {
                width: 100%;
                height: 120px;
            }
        }

        /* Scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <!-- carro de arriba -->
            <div class="logo">Tacna Heroica</div>
            <ul class="nav-menu">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#nosotros">Nosotros</a></li>
                <li><a href="#reserva">Reserva</a></li>
                <li><a href="#rutas">Rutas</a></li>
                <li><a href="#contacto">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <h1>Tacna Heroica</h1>
            <p>Tu empresa de confianza para viajes interprovinciales seguros y cómodos desde la heroica ciudad de Tacna</p>
            <a href="#reserva" class="cta-button">Reserva tu viaje ahora</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servicios" class="section services">
        <div class="container">
            <h2 class="section-title">Nuestros Servicios</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🚌</div>
                    <h3>Viajes Interprovinciales</h3>
                    <p>Conectamos Tacna con las principales ciudades del Perú con la máxima comodidad y seguridad.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🛡️</div>
                    <h3>Viajes Seguros</h3>
                    <p>Flota moderna con sistemas de seguridad avanzados y conductores profesionales certificados.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">⭐</div>
                    <h3>Confort Premium</h3>
                    <p>Asientos reclinables, aire acondicionado, WiFi y entretenimiento a bordo para tu comodidad.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📱</div>
                    <h3>Reservas Online</h3>
                    <p>Sistema de reservas digital 24/7 para tu conveniencia. Paga online o en efectivo.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🕐</div>
                    <h3>Horarios Flexibles</h3>
                    <p>Múltiples horarios de salida diarios para adaptarnos a tu itinerario de viaje.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📦</div>
                    <h3>Encomiendas</h3>
                    <p>Servicio de envío de encomiendas a todas nuestras rutas establecidas con tarifas competitivas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="nosotros" class="section about">
        <div class="container">
            <h2 class="section-title">Sobre Nosotros</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Tacna Heroica es una empresa líder en transporte interprovincial con más de 20 años de experiencia conectando la heroica ciudad de Tacna con todo el Perú.</p>
                    
                    <p>Nos enorgullecemos de ofrecer un servicio de calidad superior, priorizando siempre la seguridad, comodidad y puntualidad de nuestros pasajeros.</p>
                    
                    <ul class="about-features">
                        <li>Más de 20 años de experiencia en el sector</li>
                        <li>Flota moderna y constantemente renovada</li>
                        <li>Personal altamente capacitado</li>
                        <li>Cobertura nacional desde Tacna</li>
                        <li>Certificaciones de calidad y seguridad</li>
                        <li>Atención al cliente 24/7</li>
                    </ul>
                </div>
                <div class="about-image">
                     
                        <img src="imagenes/tacna.jpeg" alt="Logo Tacna-Moquegua" style="width:500px; height:700px; object-fit:contain;">
                     
                </div>
            </div>
        </div>
    </section>

    <!-- Routes Section -->
    <section id="rutas" class="section routes">
        <div class="container">
            <h2 class="section-title">Nuestras Rutas</h2>
            <div class="services-grid">
                <div class="service-card">
                    <img src="imagenes/lima.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
                    <h3>Tacna - Lima</h3>
                    <p>Servicio directo a la capital. Duración: 18 horas. Salidas diarias múltiples horarios.</p>
                </div>
                <div class="service-card">
                   <img src="imagenes/arequipa.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
                    <h3>Tacna - Arequipa</h3>
                    <p>Ruta hacia la ciudad blanca. Duración: 6 horas. Paisajes espectaculares en el trayecto.</p>
                </div>
                <div class="service-card">
    <div class="service-icon">
        <img src="imagenes/moquegua.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
    </div>
    <h3>Tacna - Moquegua</h3>
    <p>Conexión regional rápida. Duración: 2 horas. Múltiples salidas diarias.</p>
    
</div>
                <div class="service-card">
                    <img src="imagenes/cuzco.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
                    <h3>Tacna - Cusco</h3>
                    <p>Directo a la ciudad imperial. Duración: 14 horas. Servicio cama disponible.</p>
                </div>
                <div class="service-card">
                   <img src="imagenes/ica.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
                    <h3>Tacna - Ica</h3>
                    <p>Ruta hacia el oasis sureño. Duración: 12 horas. Comodidad premium garantizada.</p>
                </div>
                 <div class="service-card">
                   <img src="imagenes/puno.jpeg" alt="Logo Tacna-Moquegua" style="width:300px; height:300px; object-fit:contain;">
                    <h3>Tacna - Puno</h3>
                    <p>Ruta hacia el altiplano. Duración: 8 horas. Comodidad premium garantizada.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- New Professional Reservation Section -->
    <section id="reserva" class="reservation">
        <div class="reservation-container">
            <h2 class="section-title">Reserva tu Pasaje</h2>
            
            <div class="company-header">
                <div class="company-title">EMPRESA DE TRANSPORTES "TACNA HEROICA"</div>
                <div class="company-subtitle">COMPRA/EMISIÓN DE BOLETOS Y ENCOMIENDAS</div>
            </div>

            <div class="form-main-container">
                <div class="form-content">
                    <form id="professionalReservationForm">
                        <div class="form-sections">
                            <!-- Datos Personales -->
                            <div class="form-section">
                                <div class="section-header">DATOS PERSONALES:</div>
                                
                                <div class="form-row">
                                    <div class="input-group">
                                        <label for="nombre">Nombre:</label>
                                        <input type="text" id="nombre" name="nombre" required>
                                    </div>
                                    <div class="input-group">
                                        <label for="apellidos">Apellidos:</label>
                                        <input type="text" id="apellidos" name="apellidos" required>
                                    </div>
                                    <div class="input-group">
                                        <label for="dni">N° DNI:</label>
                                        <input type="text" id="dni" name="dni" maxlength="8" pattern="[0-9]{8}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="input-group">
                                        <label for="correo">Correo:</label>
                                        <input type="email" id="correo" name="correo" required>
                                    </div>
                                    <div class="input-group">
                                        <label for="telefono">Teléfono:</label>
                                        <input type="tel" id="telefono" name="telefono" required>
                                    </div>
                                    <div class="input-group">
                                        <label for="genero">Género:</label>
                                        <select id="genero" name="genero" required>
                                            <option value="">Seleccionar</option>
                                            <option value="masculino">Masculino</option>
                                            <option value="femenino">Femenino</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Información de Ruta -->
                            <div class="form-section">
                                <div class="section-header">INFORMACIÓN DE RUTA:</div>
                                
                                <div class="form-row">
                                    <div class="input-group">
                                        <label for="desde">Desde:</label>
                                        <input type="text" id="desde" name="desde" value="Tacna" readonly>
                                    </div>
                                    <div class="input-group">
                                        <label for="hasta">Hasta:</label>
                                        <select id="hasta" name="hasta" required>
                                            <option value="">Seleccionar destino</option>
                                            <option value="lima">Lima</option>
                                            <option value="arequipa">Arequipa</option>
                                            <option value="moquegua">Moquegua</option>
                                            <option value="cusco">Cusco</option>
                                            <option value="ica">Ica</option>
                                            <option value="puno">Puno</option>
                                        </select>
                                    </div>
                                    <div class="input-group">
                                        <label for="horario">Horario:</label>
                                        <select id="horario" name="horario" required>
                                            <option value="">Seleccionar hora</option>
                                            <option value="06:00">06:00 AM</option>
                                            <option value="10:00">10:00 AM</option>
                                            <option value="14:00">02:00 PM</option>
                                            <option value="18:00">06:00 PM</option>
                                            <option value="22:00">10:00 PM</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row two-cols">
                                    <div class="input-group">
                                        <label for="categoria">Categoría de Bus:</label>
                                        <select id="categoria" name="categoria" required>
                                            <option value="">Seleccionar categoría</option>
                                            <option value="economico">Económico</option>
                                            <option value="semi-cama">Semi Cama</option>
                                            <option value="bus-cama">Bus Cama</option>
                                            <option value="vip-ejecutivo">VIP o Ejecutivo</option>
                                        </select>
                                    </div>
                                    <div class="input-group">
                                        <label for="precio">Precio de Boleto (S/.)</label>
                                        <input type="number" id="precio" name="precio" min="0" step="0.01" required>
                                    </div>
                                </div>

                                <div class="form-row single-col">
                                    <div class="input-group">
                                        <label for="fecha">Fecha de Viaje:</label>
                                        <input type="date" id="fecha" name="fecha" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Nueva Sección de Encomiendas -->
                            <div class="form-section">
                                <div class="section-header">SERVICIO DE ENCOMIENDAS:</div>
                                
                                <div class="checkbox-group">
                                    <input type="checkbox" id="quiere-encomienda" name="quiere-encomienda" onchange="toggleEncomienda()">
                                    <label for="quiere-encomienda">¿Desea enviar una encomienda?</label>
                                </div>

                                <div class="encomienda-details" id="encomienda-details">
                                    <div class="form-row">
                                        <div class="input-group">
                                            <label for="peso-encomienda">Peso (kg):</label>
                                            <input type="number" id="peso-encomienda" name="peso-encomienda" min="0.5" max="50" step="0.1" onchange="calcularPrecioEncomienda()">
                                            <small style="color: #fdd835; font-size: 0.8rem;">Mínimo: 0.5kg - Máximo: 50kg</small>
                                        </div>
                                        <div class="input-group">
                                            <label for="precio-por-kilo">Precio por Kilo (S/.):</label>
                                            <input type="number" id="precio-por-kilo" name="precio-por-kilo" value="3.50" step="0.01" readonly>
                                        </div>
                                        <div class="input-group">
                                            <label for="total-encomienda">Total Encomienda (S/.):</label>
                                            <div class="price-display" id="total-encomienda">S/. 0.00</div>
                                        </div>
                                    </div>

                                    <div class="form-row two-cols">
                                        <div class="input-group">
                                            <label for="descripcion-encomienda">Descripción del contenido:</label>
                                            <input type="text" id="descripcion-encomienda" name="descripcion-encomienda" placeholder="Ej: Ropa, documentos, productos no frágiles...">
                                        </div>
                                        <div class="input-group">
                                            <label for="destinatario">Nombre del destinatario:</label>
                                            <input type="text" id="destinatario" name="destinatario" placeholder="Nombre completo del destinatario">
                                        </div>
                                    </div>

                                    <div class="form-row single-col">
                                        <div class="input-group">
                                            <label for="telefono-destinatario">Teléfono del destinatario:</label>
                                            <input type="tel" id="telefono-destinatario" name="telefono-destinatario" placeholder="Número de contacto del destinatario">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Resumen Total -->
                            <div class="form-section">
                                <div class="section-header">RESUMEN DE PAGO:</div>
                                
                                <div class="form-row">
                                    <div class="input-group">
                                        <label>Precio del Pasaje:</label>
                                        <div class="price-display" id="precio-pasaje-display">S/. 0.00</div>
                                    </div>
                                    <div class="input-group">
                                        <label>Precio de Encomienda:</label>
                                        <div class="price-display" id="precio-encomienda-display">S/. 0.00</div>
                                    </div>
                                    <div class="input-group">
                                        <label><strong>TOTAL A PAGAR:</strong></label>
                                        <div class="price-display" id="total-pagar" style="font-size: 1.2rem; font-weight: bold;">S/. 0.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-save">GUARDAR RESERVA</button>
                            <button type="button" class="btn btn-print" onclick="imprimirBoleto()">IMPRIMIR BOLETO</button>
                        </div>
                    </form>
                </div>
                <!-- bus de abajo -->
                <div class="bus-illustration">
                <img src="imagenes/logo2.jpeg" alt="Logo" style="width:210px; height:350px; object-fit:contain;">
                </div>
            </div>

            <div class="company-footer">
                2025 - Tacna Heroica S.A.C. | RUC: 20123456789 | Servicio de transporte interprovincial y encomiendas
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="section contact">
        <div class="container">
            <h2 class="section-title">Contacto</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i>📍</i>
                        <div>
                            <strong>Dirección:</strong><br>
                            Av. Bolognesi 1234, Tacna, Perú
                        </div>
                    </div>
                    <div class="contact-item">
                        <i>📞</i>
                        <div>
                            <strong>Teléfono:</strong><br>
                            +51 952 123 456
                        </div>
                    </div>
                    <div class="contact-item">
                        <i>✉️</i>
                        <div>
                            <strong>Email:</strong><br>
                            info@tacnaheroica.com
                        </div>
                    </div>
                    <div class="contact-item">
                        <i>🕐</i>
                        <div>
                            <strong>Horario de atención:</strong><br>
                            Lunes a Domingo: 5:00 AM - 11:00 PM
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Envíanos un mensaje</h3>
                    <form>
                        <div class="form-group">
                            <label for="contact-name">Nombre</label>
                            <input type="text" id="contact-name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email</label>
                            <input type="email" id="contact-email" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-subject">Asunto</label>
                            <select id="contact-subject">
                                <option>Información de rutas</option>
                                <option>Reservas</option>
                                <option>Encomiendas</option>
                                <option>Reclamos</option>
                                <option>Otros</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact-message">Mensaje</label>
                            <textarea id="contact-message" required></textarea>
                        </div>
                        <button type="submit" class="cta-button">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Tacna Heroica. Todos los derechos reservados. | Transporte seguro y confiable desde la ciudad heroica.</p>
        </div>
    </footer>

    <script>
        // Función para mostrar/ocultar la sección de encomiendas
        function toggleEncomienda() {
            const checkbox = document.getElementById('quiere-encomienda');
            const details = document.getElementById('encomienda-details');
            
            if (checkbox.checked) {
                details.classList.add('show');
                // Hacer que los campos de encomienda sean requeridos
                document.getElementById('peso-encomienda').required = true;
                document.getElementById('descripcion-encomienda').required = true;
                document.getElementById('destinatario').required = true;
                document.getElementById('telefono-destinatario').required = true;
            } else {
                details.classList.remove('show');
                // Quitar el requerimiento de los campos de encomienda
                document.getElementById('peso-encomienda').required = false;
                document.getElementById('descripcion-encomienda').required = false;
                document.getElementById('destinatario').required = false;
                document.getElementById('telefono-destinatario').required = false;
                // Limpiar los campos
                document.getElementById('peso-encomienda').value = '';
                document.getElementById('descripcion-encomienda').value = '';
                document.getElementById('destinatario').value = '';
                document.getElementById('telefono-destinatario').value = '';
                // Resetear precios
                document.getElementById('total-encomienda').textContent = 'S/. 0.00';
                document.getElementById('precio-encomienda-display').textContent = 'S/. 0.00';
                calcularTotal();
            }
        }

        // Función para calcular el precio de la encomienda
        function calcularPrecioEncomienda() {
            const peso = parseFloat(document.getElementById('peso-encomienda').value) || 0;
            const precioPorKilo = parseFloat(document.getElementById('precio-por-kilo').value) || 3.50;
            
            if (peso >= 0.5 && peso <= 50) {
                const total = peso * precioPorKilo;
                document.getElementById('total-encomienda').textContent = `S/. ${total.toFixed(2)}`;
                document.getElementById('precio-encomienda-display').textContent = `S/. ${total.toFixed(2)}`;
            } else {
                document.getElementById('total-encomienda').textContent = 'S/. 0.00';
                document.getElementById('precio-encomienda-display').textContent = 'S/. 0.00';
            }
            
            calcularTotal();
        }

        // Función para calcular el total general
        function calcularTotal() {
            const precioPasaje = parseFloat(document.getElementById('precio').value) || 0;
            const precioEncomienda = parseFloat(document.getElementById('total-encomienda').textContent.replace('S/. ', '')) || 0;
            
            document.getElementById('precio-pasaje-display').textContent = `S/. ${precioPasaje.toFixed(2)}`;
            
            const total = precioPasaje + precioEncomienda;
            document.getElementById('total-pagar').textContent = `S/. ${total.toFixed(2)}`;
        }

        // Event listener para el precio del pasaje
        document.getElementById('precio').addEventListener('change', calcularTotal);
        document.getElementById('precio').addEventListener('input', calcularTotal);

        // Función para imprimir boleto
        function imprimirBoleto() {
            const form = document.getElementById('professionalReservationForm');
            if (!form.checkValidity()) {
                alert('Por favor, complete todos los campos requeridos antes de imprimir.');
                return;
            }
            
            // Aquí puedes agregar la lógica para generar e imprimir el boleto
            alert('Función de impresión habilitada. El boleto se enviará a la impresora.');
        }

        // Manejar envío del formulario
        document.getElementById('professionalReservationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validar que si quiere encomienda, el peso esté dentro del rango
            const tieneEncomienda = document.getElementById('quiere-encomienda').checked;
            if (tieneEncomienda) {
                const peso = parseFloat(document.getElementById('peso-encomienda').value);
                if (peso < 0.5 || peso > 50) {
                    alert('El peso de la encomienda debe estar entre 0.5kg y 50kg');
                    return;
                }
            }
            
            alert('¡Reserva guardada exitosamente!\n\nDatos registrados:\n- Pasajero: ' + 
                  document.getElementById('nombre').value + ' ' + document.getElementById('apellidos').value + 
                  '\n- Ruta: ' + document.getElementById('desde').value + ' → ' + document.getElementById('hasta').value +
                  '\n- Total a pagar: ' + document.getElementById('total-pagar').textContent +
                  (tieneEncomienda ? '\n- Incluye encomienda de ' + document.getElementById('peso-encomienda').value + 'kg' : ''));
        });

        // Configurar fecha mínima como hoy
        document.getElementById('fecha').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>
                                    