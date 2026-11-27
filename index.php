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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/extra.css">
</head>
<body>

    <nav class="topnav">
        <a class="active" href="#inicio">Inicio</a>
        <a href="#ubicacion">Ubicación</a>
        <a href="#registro">Registro</a>
        <a href="#historial">Historial</a>
        <a href="citas.php">Mis citas</a>
        <span class="sp who"><?= htmlspecialchars($_SESSION["name"]) ?></span>
        <a href="logout.php">Salir</a>
    </nav>

    <header id="inicio" class="hero">
        <div class="hero-text">
            <img class="logo" src="img/logo.png" alt="APAC Asociación Pro Personas con Parálisis Cerebral">
            <h1>Mejorar la calidad de vida de las personas con Parálisis Cerebral</h1>
            <p>
                Si tienes un familiar que necesita apoyo, regístralo, cuéntanos su situación
                y conoce las terapias que podrían ayudarle.
            </p>
            <div class="btns">
                <a class="btn" href="#registro">Registrar a un familiar</a>
            </div>
        </div>
    </header>

    <main>
        <section class="sec">
            <h2>Nuestros servicios</h2>
            <p class="lead">
                Más de 115 servicios especializados para las personas con Parálisis Cerebral y sus familias,
                con enfoque en la inclusión escolar, laboral y social.
            </p>
            <div class="svc">
                <div>Rehabilitación y Servicios de Salud</div>
                <div>Educación Integral</div>
                <div>Atención Temprana</div>
                <div>Capacitación Laboral</div>
            </div>
        </section>

        <section id="ubicacion" class="sec">
            <h2>¿Qué tan lejos estás de APAC?</h2>
            <p class="lead">
                Elige tu comunidad y te mostramos la ruta, la distancia y el tiempo aproximado hasta APAC.
            </p>
            <div class="mapbox">
                <div class="ruta-form">
                    <select id="com">
                        <option value="">Selecciona tu comunidad</option>
                    </select>
                    <button type="button" class="btn" onclick="ruta()">Ver ruta</button>
                </div>
                <p id="res" class="res"></p>
                <div id="mapa"></div>
            </div>
        </section>

        <section id="registro" class="sec">
            <h2>Registro de apoyo</h2>
            <p class="lead">
                Elige la situación de tu familiar, llena sus datos y selecciona la terapia que más se ajuste.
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
                </div>

                <button type="submit" class="btn btn-full">Guardar registro</button>
            </form>
        </section>

        <section id="historial" class="sec">
            <h2>Historial</h2>
            <p class="lead">Las personas que has registrado, con su situación y la terapia elegida.</p>
            <div id="hist" class="hist"></div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="js/mapa.js"></script>
    <script src="js/app.js?v=3"></script>
</body>
</html>
