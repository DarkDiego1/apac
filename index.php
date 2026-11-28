<?php
    session_start();
    if(!isset($_SESSION["id"])){
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APAC - Registro y Apoyo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="css/style.css?v=4">
    <link rel="stylesheet" href="css/extra.css?v=4">
    <style>
        .topnav {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            background-color: #1f4747 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            z-index: 99999 !important;
        }
        body {
            padding-top: 54px !important;
        }
        #ubicacion, .mapbox, #mapa, .leaflet-container, .leaflet-pane {
            z-index: 1 !important;
        }
    </style>
</head>
<body>

    <nav class="topnav">
        <div class="topnav-bar">
            <span class="topnav-brand">APAC</span>
            <button type="button" class="nav-toggle" aria-label="Abrir menú" onclick="this.closest('.topnav').classList.toggle('open')">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <div class="topnav-links">
            <a class="active" href="#inicio">Inicio</a>
            <a href="#terapias">Terapias</a>
            <a href="#ubicacion">Ubicación</a>
            <a href="#registro">Registro</a>
            <a href="#historial">Historial</a>
            <a href="citas.php">Mis citas</a>
            <span class="sp who"><?= htmlspecialchars($_SESSION["name"]) ?></span>
            <a href="logout.php">Salir</a>
        </div>
    </nav>

    <?php if(isset($_GET["registro"]) || isset($_GET["cita"]) || isset($_GET["ok"])): ?>
        <div style="background-color: #e6f5ee; color: #1f4747; padding: 16px 20px; border-radius: 10px; margin: 16px auto 0 auto; max-width: 680px; text-align: center; border: 1px solid #26a97b; font-size: 14px; line-height: 1.6;">
            <strong>¡Listo!</strong> Te enviamos un correo de confirmación.
            <?php if(!empty($_GET["cod"])): ?>
                <div style="margin: 8px 0; font-size: 15px;">
                    Tu código de verificación es: 
                    <strong style="background-color: #ffffff; color: #1f4747; padding: 4px 12px; border-radius: 6px; border: 1px dashed #26a97b; letter-spacing: 2px; font-family: monospace;">
                        <?= htmlspecialchars($_GET["cod"]) ?>
                    </strong>
                </div>
            <?php endif; ?>
            <span style="color: #4b6e6e;">Si no lo ves en tu bandeja principal, <strong>asegúrate de checar tu carpeta de Spam</strong>.</span>
        </div>
    <?php endif; ?>

    <header id="inicio" class="hero">
        <div class="hero-text">
            <img class="logo" src="img/logo.png" alt="APAC Asociación Pro Personas con Parálisis Cerebral">
            <h1>Mejorar la calidad de vida de las personas con Parálisis Cerebral</h1>
            <p>
                Si tienes un familiar que necesita apoyo, conoce nuestras terapias, regístralo
                y agenda una cita de valoración en APAC.
            </p>
            <div class="btns">
                <a class="btn" href="#registro">Registrar a un familiar</a>
                <a class="btn btn-outline" href="#terapias">Conocer terapias</a>
            </div>
        </div>
    </header>

    <div class="stats">
        <div class="stats-grid">
            <div class="stat">
                <strong>+115</strong>
                <span>Servicios especializados</span>
            </div>
            <div class="stat">
                <strong>18</strong>
                <span>Terapias y programas de apoyo</span>
            </div>
            <div class="stat">
                <strong>Lun - Vie</strong>
                <span>Citas de 09:00 a 14:00 hrs</span>
            </div>
            <div class="stat">
                <strong>Fresnillo</strong>
                <span>Atención en Zacatecas</span>
            </div>
        </div>
    </div>

    <main>
        <section class="sec">
            <h2>Nuestros servicios</h2>
            <p class="lead">
                Más de 115 servicios especializados para las personas con Parálisis Cerebral y sus familias,
                con enfoque en la inclusión escolar, laboral y social.
            </p>
            <div class="svc">
                <div>
                    <strong>Rehabilitación y Servicios de Salud</strong>
                    <span>Fisioterapia, terapia ocupacional, lenguaje e hidroterapia con seguimiento personalizado.</span>
                </div>
                <div>
                    <strong>Educación Integral</strong>
                    <span>Acompañamiento psicopedagógico adaptado para fortalecer habilidades e inclusión escolar.</span>
                </div>
                <div>
                    <strong>Atención Temprana</strong>
                    <span>Estimulación oportuna para bebés y niños pequeños enfocada en su desarrollo integral.</span>
                </div>
                <div>
                    <strong>Capacitación Laboral</strong>
                    <span>Herramientas prácticas, habilidades digitales y apoyo para la autonomía y el autoempleo.</span>
                </div>
            </div>
        </section>

        <section id="terapias" class="sec sec-alt">
            <div class="sec-inner">
                <h2>Nuestras terapias</h2>
                <p class="lead">
                    Conoce en qué consiste cada terapia antes de proceder con el registro.
                    Filtra por área, consulta las guías prácticas o selecciona la opción que necesites.
                </p>
                <div class="ter-tabs" id="ter-tabs">
                    <button type="button" class="ter-tab active" data-cat="todas">Todas</button>
                    <button type="button" class="ter-tab" data-cat="Motriz y física">Motriz y física</button>
                    <button type="button" class="ter-tab" data-cat="Lenguaje y desarrollo">Lenguaje y desarrollo</button>
                    <button type="button" class="ter-tab" data-cat="Aprendizaje y autonomía">Aprendizaje y autonomía</button>
                    <button type="button" class="ter-tab" data-cat="Apoyo familiar">Apoyo familiar</button>
                </div>
                <div id="ter-grid" class="ter-grid"></div>
                <div class="ter-more-wrap" id="ter-more-wrap">
                    <button type="button" class="btn btn-outline" id="ter-more">Ver todas las terapias</button>
                </div>
            </div>
        </section>

        <section class="sec">
            <h2>¿Cómo funciona el registro?</h2>
            <p class="lead">
                En tres pasos sencillos puedes registrar a tu familiar y programar su primera visita.
            </p>
            <div class="steps">
                <div class="step">
                    <h3>Conoce las opciones</h3>
                    <p>Explora el catálogo de terapias y lee en qué consiste cada una para identificar el apoyo adecuado.</p>
                </div>
                <div class="step">
                    <h3>Completa el registro</h3>
                    <p>Ingresa los datos de tu familiar, selecciona su situación y confirma la terapia sugerida.</p>
                </div>
                <div class="step">
                    <h3>Agenda tu cita</h3>
                    <p>Elige fecha y horario disponible de lunes a viernes y recibe tu código de verificación por correo.</p>
                </div>
            </div>
        </section>

        <section id="ubicacion" class="sec sec-alt">
            <div class="sec-inner">
                <h2>¿Qué tan lejos estás de APAC?</h2>
                <p class="lead">
                    Elige tu comunidad y te mostramos la ruta, la distancia y el tiempo aproximado hasta APAC.
                </p>
                <div class="mapbox">
                    <div class="map-info">
                        <div class="map-chip">
                            <span>Sede</span>
                            <strong>APAC · Fresnillo, Zacatecas</strong>
                        </div>
                        <div class="map-chip">
                            <span>Horario de citas</span>
                            <strong>Lunes a viernes, 09:00 a 14:00 hrs</strong>
                        </div>
                        <div class="map-chip">
                            <span>Referencia</span>
                            <strong>Cálculo estimado por carretera</strong>
                        </div>
                    </div>
                    <div class="ruta-form">
                        <select id="com">
                            <option value="">Selecciona tu comunidad</option>
                        </select>
                        <button type="button" class="btn" onclick="ruta()">Ver ruta</button>
                    </div>
                    <p id="res" class="res"></p>
                    <div id="mapa"></div>
                </div>
            </div>
        </section>

        <section id="registro" class="sec">
            <h2>Registro de apoyo</h2>
            <p class="lead">
                Elige la situación de tu familiar, revisa en qué consiste la terapia sugerida y guarda su registro.
            </p>

            <form class="box" action="save.php" method="POST">
                <?php if(isset($_GET["error"])): ?>
                    <div class="err">La cita no es válida o ese horario ya está ocupado. Elige otra fecha u hora.</div>
                <?php endif; ?>

                <div class="me">
                    Registrando como <b><?= htmlspecialchars($_SESSION["name"]) ?></b> · <?= htmlspecialchars($_SESSION["tel"]) ?>
                </div>

                <div class="row">
                    <div class="fg">
                        <label for="fam">Nombre del familiar</label>
                        <input type="text" id="fam" name="fam" placeholder="Nombre completo" required>
                    </div>
                    <div class="fg">
                        <label for="parent">Parentesco</label>
                        <input type="text" id="parent" name="parent" placeholder="Hijo, padre, hermana..." required>
                    </div>
                </div>

                <div class="fg">
                    <label for="edad">Edad</label>
                    <input type="number" id="edad" name="edad" min="0" max="120" placeholder="Ej. 8" required>
                </div>

                <div class="fg">
                    <label for="sit">¿Cuál es su situación?</label>
                    <select id="sit" name="sit" onchange="ver()" required>
                        <option value="">Selecciona una opción</option>
                    </select>
                </div>

                <div class="fg" id="sug" hidden>
                    <label>Terapia sugerida</label>
                    <div id="ter"></div>
                    <div id="ter-desc" class="ter-desc" hidden></div>
                    <div class="pic-wrap">
                        <img id="pic" src="" alt="Imagen de la terapia" onerror="this.style.display='none'">
                    </div>
                </div>

                <div class="fg">
                    <label for="cond">Condición</label>
                    <input type="text" id="cond" name="cond" placeholder="Diagnóstico o descripción breve" required>
                </div>

                <div class="fg">
                    <label for="ayuda">¿En qué necesita ayuda?</label>
                    <textarea id="ayuda" name="ayuda" placeholder="Ej. Le cuesta caminar, necesita apoyo para comunicarse..." required></textarea>
                </div>

                <div class="fg">
                    <label class="chk">
                        <input type="checkbox" id="quiere" name="quiere" value="1" onclick="citaToggle()">
                        Agendar una cita (de lunes a viernes)
                    </label>
                </div>

                <div id="cita" hidden>
                    <div class="row">
                        <div class="fg">
                            <label for="fecha">Fecha</label>
                            <input type="date" id="fecha" name="fecha" onchange="horas()">
                        </div>
                        <div class="fg">
                            <label for="hora">Hora</label>
                            <select id="hora" name="hora">
                                <option value="">Elige una fecha</option>
                            </select>
                        </div>
                    </div>
                    <p style="font-size: 13px; color: #5e8080; margin-top: 6px;">
                        Te enviaremos tu código de confirmación por correo electrónico (<strong>asegúrate de checar tu carpeta de Spam</strong> si no aparece en recibidos).
                    </p>
                </div>

                <button type="submit" class="btn btn-full">Guardar registro</button>
            </form>
        </section>

        <section id="historial" class="sec sec-alt">
            <div class="sec-inner">
                <h2>Historial</h2>
                <p class="lead">Las personas que has registrado, con su situación y la terapia elegida.</p>
                <div id="hist" class="hist"></div>
            </div>
        </section>

        <section id="preguntas" class="sec">
            <h2>Preguntas frecuentes</h2>
            <p class="lead">Resuelve dudas comunes antes de registrar a tu familiar o agendar tu cita.</p>
            <div class="faq">
                <details>
                    <summary>¿Qué días y horarios puedo agendar una cita?</summary>
                    <p>Las citas se agendan de lunes a viernes, a partir del día siguiente, en horarios disponibles de 09:00 a 14:00 hrs. Al elegir una fecha en el formulario verás únicamente las horas libres.</p>
                </details>
                <details>
                    <summary>¿Necesito contar con un diagnóstico médico previo?</summary>
                    <p>No es indispensable para crear el registro. Puedes escribir una descripción breve en el campo de condición y, si cuentas con notas o estudios previos, llevarlos el día de tu cita para facilitar la valoración.</p>
                </details>
                <details>
                    <summary>¿Qué debo presentar al llegar a mi cita en APAC?</summary>
                    <p>Al agendar recibirás un código de verificación con formato APAC-XXXXXX tanto en pantalla como en tu correo electrónico (recuerda revisar tu carpeta de Spam si no lo ves en tu bandeja principal). Solo preséntalo en recepción al llegar, de preferencia 10 minutos antes de tu hora.</p>
                </details>
                <details>
                    <summary>¿Dónde puedo consultar mis citas ya agendadas?</summary>
                    <p>En la sección Mis citas del menú superior puedes ver todas tus citas registradas y filtrar cualquiera escribiendo su código de verificación.</p>
                </details>
                <details>
                    <summary>¿Puedo revisar información de las terapias antes de registrar?</summary>
                    <p>Sí. En el apartado Nuestras terapias encontrarás la descripción de cada opción, además de guías prácticas para casa en Fisioterapia, Terapia de lenguaje y Estimulación temprana.</p>
                </details>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <strong>APAC</strong> · Asociación Pro Personas con Parálisis Cerebral · Fresnillo, Zacatecas
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="js/mapa.js"></script>
    <script src="js/app.js?v=6"></script>
</body>
</html>