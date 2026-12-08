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
        <header class="container-fluid fondo-artesanias d-flex justify-content-center">
            <a class="text-decoration-none" href="../index.php">
                <h1 class="text-white p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
            </a>
        </header>
        <p
            class="container-fluid d-flex justify-content-center fondo-artesanias m-0 fs-3 text-uppercase text-white tracking-in-expand">
            Repositorio
            Interuniversitario Saberes para México</p>
        <nav class="navbar navbar-expand-lg d-flex justify-content-center fondo-artesanias">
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
                                        href="../AreasComplementarias/Simbolismo.php">Simbolismo</a></li>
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
                <div class="carousel-item active" >
                    <img src="../img/wallpaper-text/areas-complementarias.jpg" class="d-block w-100"
                        alt="Logotipo complementarias">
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