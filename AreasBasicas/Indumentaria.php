<!doctype php>
<php lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Danza Folklórica Mexicana</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
            integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <!-- ======================================== -->
        <!-- ENCABEZADO -->
        <!-- ======================================== -->
        <header class="container-fluid fondo-indumentaria d-flex justify-content-center">
            <a class="text-decoration-none" href="../index.php">
                <h1 class="text-white p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
            </a>
        </header>
        <p
            class="container-fluid d-flex justify-content-center fondo-indumentaria m-0 fs-3 text-uppercase text-white tracking-in-expand">
            Repositorio
            Interuniversitario Saberes para México</p>
        <nav class="navbar navbar-expand-lg d-flex justify-content-center fondo-indumentaria">
            <div class="container-fluid  text-uppercase m-0">
                <button class="navbar-toggler text-center" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav" id="menu">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">Areas Basicas</a>
                            <ul class=" dropdown-menu">
                                <li><a class="dropdown-item" href="../AreasBasicas/Danza.php">Danza</a></li>
                                <li><a class="dropdown-item" href="../AreasBasicas/Baile.php">Baile</a></li>
                                <li><a class="dropdown-item" href="../AreasBasicas/Musica.php">Música</a></li>
                                <li><a class="dropdown-item" href="../AreasBasicas/Indumentaria.php">Indumentaria</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">Areas complementarias</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../AreasComplementarias/GrupoEtnicos.php">Grupos
                                        Étnicos</a></li>
                                <li><a class="dropdown-item"
                                        href="../AreasComplementarias/Artesanias.php">Artesanías</a>
                                </li>
                                <li><a class="dropdown-item" href="../AreasComplementarias/Creencias.php">Creencias</a>
                                </li>
                                <li><a class="dropdown-item"
                                        href="../AreasComplementarias/Gastronomia.php">Gastronomia</a>
                                </li>
                                <li><a class="dropdown-item" href="../AreasComplementarias/Bebidas.php">Bebidas</a></li>
                                <li><a class="dropdown-item"
                                        href="../AreasComplementarias/FiestasTradiciones.php">Fiestas y
                                        Tradiciones</a></li>
                                <li><a class="dropdown-item"
                                        href="../AreasComplementarias/Ecosistemas.php">Ecosistemas</a>
                                </li>
                                <li><a class="dropdown-item" href="../AreasComplementarias/Historia.php">Historia</a>
                                </li>
                                <li><a class="dropdown-item"
                                        href="../AreasComplementarias/Simbolismo.php">Simbolismo</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false"" href=" #">Clasificacion de las
                                Danzas</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item"
                                        href="../ClasificacionDeDanzas/OrigenPrehispanico.php">Origen
                                        Prehispánico</a></li>
                                <li><a class="dropdown-item"
                                        href="../ClasificacionDeDanzas/AnimalesSimbolicos.php">Animales
                                        Simbólicos</a></li>
                                <li><a class="dropdown-item" href="../ClasificacionDeDanzas/MorosCristianos.php">Moros y
                                        Cristianos</a></li>
                                <li><a class="dropdown-item" href="../ClasificacionDeDanzas/DanzaConquista.php">Danza de
                                        Conquista</a></li>
                                <li><a class="dropdown-item"
                                        href="../ClasificacionDeDanzas/Carnavales.php">Carnavales</a>
                                </li>
                                <li><a class="dropdown-item" href="../ClasificacionDeDanzas/SemantaSanta.php">Semana
                                        Santa</a></li>
                                <li><a class="dropdown-item"
                                        href="../ClasificacionDeDanzas/DanzaActividadesHacendarias.php">Danza de
                                        Actividades
                                        Hacendarias</a></li>
                                <li><a class="dropdown-item" href="../ClasificacionDeDanzas/CiclosAgricolas.php">Ciclos
                                        Agrícolas</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white" href="../OtrosAcervos.php">Otros Acervos</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white" href="../Libros.php">
                                Libros
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white" href="../Publicaciones.php">Publicaciones</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white" href="../Encuentro.php">Encuentro de Saberes</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- =====================================  -->
        <!-- IMAGEN DE APARTADO DE PAG-->
        <!-- =====================================  -->
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="0">
                    <img src="../img/wallpaper-text/indumentaria.jpg" class="d-block w-100" alt="Logotipo Principal">
                </div>
               
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- =====================================  -->
        <!-- APARTADO DE IMAGENES-->
        <!-- =====================================  -->
        <section class="w-50 mx-auto text-center pt-5" id="intro">
            <h2 class="lineUp p-3 fs-2 border-top border-3"> La Indumentaria</h2>
            <p class="p-3 fs-6">
                La función del vestido de la humanidad se ha diversificado y cambiado a lo largo de la historia, pasando
                de
                un fin de protección corporal a tener diversos sentidos o implicaciones por su diferenciación de clima,
                flora, fauna, sus clases, grupos o estratos, señalando su cargo, posición social o status dentro de los
                grupos mágico-religiosos, de gobernantes, de género y grupos sociales. Dentro de los grupos étnicos de
                México, la indumentaria distingue a estos entre sí, lo mismo sucede con gran parte de la población
                mestiza
                de las zonas rurales, pero en la selección de sus bordados y distintas técnicas, de los colores y
                motivos
                iconográficos podremos ver rasgos de su identidad cultural, reflejo de sus ecosistemas e imaginarios
                estéticos.
            </p>
        </section>

        <!-- =====================================  -->
        <!-- APARTADO DE BOTONES -->
        <!-- =====================================  -->
        <?php include("../templates_AB/bots_indumentaria.php"); ?>
        <!-- =====================================  -->
        <!-- FOOTER -->
        <!-- =====================================  -->
        <footer class="container-fluid" id="footer">
            <!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#e3e2a3" fill-opacity="1"
                d="M0,128L60,106.7C120,85,240,43,360,53.3C480,64,600,128,720,133.3C840,139,960,85,1080,80C1200,75,1320,117,1380,138.7L1440,160L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z">
            </path>
        </svg> -->
            <div class="row p-5 fondo-indumentaria">
                <div class="col-xs-12 col-md-3 lg-3">
                    <img id="img-footer" class="img-fluid" src="../img/fonca_blanco.png" alt="Logotipo Fonca">
                </div>
                <div class="col-xs-12 col-md-3 lg-3">
                    <img id="img-footer" class="img-fluid" src="../img/110_iov-logo.png" alt="Logotipo FolkArt">
                </div>
                <div class="col-xs-12 col-md-3 lg-3 text-center mb-2">
                    <h3 class="fs-4 text-white">Páginas relacionadas</h3>
                    <div class="mb-2">
                        <a class="text-white p-2 text-uppercase text-decoration-none"
                            href="https://fonca.cultura.gob.mx/sacpc/">Fonca</a>
                    </div>
                    <div class="mb-2">
                        <a class="text-white p-2 text-uppercase text-decoration-none"
                            href="https://ballet.buap.mx/">Ballet - Buap</a>
                    </div>
                </div>
                <div class="col-xs-12 col-md-3 lg-3 text-center mb-2">
                    <h3 class="fs-4 text-white">Diseñadores</h3>
                    <p class="mb-2 p-2 text-white">Gabriel Pacheco | gab.pach.2@hotmail.com</p>
                    <p class="mb-2 text-white">David Hernandez | fenix_mdna@hotmail.es</p>
                    <h3 class="fs-4 text-white">Desarrollador Web</h3>
                    <p class="mb-2 p-2 text-white">Yair A. Castro | desarrollador.web.yc@gmail.com</p>
                    <p class="mb-2 p-2 text-white">V. David Cedillo Sanchez | victordavidcedillosanchez@gmail.com</p>
                </div>
            </div>
        </footer>
        <div class="d-flex justify-content-center barraRedes-footer">
            <div class="w-100 d-flex align-items justify-content-center" id="iconos">
                <a href="#">
                    <img class="img-fluid p-3 " src="../img/redes-sociales/Facebook.png" alt="Facebook">
                </a>
                <a href="#">
                    <img class="img-fluid p-3 " src="../img/redes-sociales/Instagram.png" alt="Instagram">
                </a>

                <a href="#">
                    <img class="img-fluid p-3" src="../img/redes-sociales/Twitter.png" alt="Twitter">
                </a>
                <a href="#">
                    <img class="img-fluid p-3" src="../img/redes-sociales/YouTube.png" alt="Youtube">
                </a>
            </div>
        </div>
        <section class="fondo-indumentaria">
            <p class="d-flex text-white justify-content-center fs-6 m-0 p-3"> DANZA FOLKLORICA MEXICANA | Todos los
                Derechos
                Reservados 2023</p>
        </section>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3"
            crossorigin="anonymous"></script>
        <script src="https://unpkg.com/typewriter-effect@latest/dist/core.js"></script>
        <script src="../script/animation.js"></script>
        <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
            integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
        <script src="../script/map.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <script>"https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"</script>
    </body>

</php>