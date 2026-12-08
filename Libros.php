<!doctype php>
<php lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Danza Folklórica Mexicana</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <link rel="stylesheet" href="./css/style.css">
    </head>

    <body>
        <!-- ======================================== -->
        <!-- ENCABEZADO -->
        <!-- ======================================== -->
        <header class="container-fluid fondo-Libros d-flex justify-content-center">
            <a class="text-decoration-none" href="index.php">
                <h1 class="text-dark p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
            </a>
        </header>
        <p class="container-fluid d-flex justify-content-center fondo-Libros m-0 fs-3 text-uppercase tracking-in-expand">
            Repositorio
            Interuniversitario Saberes para México</p>
        <nav class="navbar navbar-expand-lg d-flex justify-content-center text-dark fondo-Libros ">
            <div class="container-fluid  text-uppercase m-0">
                <button class="navbar-toggler text-center" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav " id="menu">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Areas Basicas</a>
                            <ul class=" dropdown-menu align-items-center ">
                                <li><a class="dropdown-item" href="AreasBasicas/Danza.php">Danza</a></li>
                                <li><a class="dropdown-item" href="AreasBasicas/Baile.php">Baile</a></li>
                                <li><a class="dropdown-item" href="AreasBasicas/Musica.php">Música</a></li>
                                <li><a class="dropdown-item" href="AreasBasicas/Indumentaria.php">Indumentaria</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Areas complementarias</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="AreasComplementarias/GrupoEtnicos.php">Grupos
                                        Étnicos</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Artesanias.php">Artesanías</a>
                                </li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Creencias.php">Creencias</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Gastronomia.php">Gastronomia</a>
                                </li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Bebidas.php">Bebidas</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/FiestasTradiciones.php">Fiestas y
                                        Tradiciones</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Ecosistemas.php">Ecosistemas</a>
                                </li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Historia.php">Historia</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Simbolismo.php">Simbolismo</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"" href=" #">Clasificacion de las Danzas</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/OrigenPrehispanico.php">Origen
                                        Prehispánico</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/AnimalesSimbolicos.php">Animales
                                        Simbólicos</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/MorosCristianos.php">Moros y
                                        Cristianos</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/DanzaConquista.php">Danza de
                                        Conquista</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/Carnavales.php">Carnavales</a>
                                </li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/SemantaSanta.php">Semana
                                        Santa</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/DanzaActividadesHacendarias.php">Danza de Actividades
                                        Hacendarias</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/CiclosAgricolas.php">Ciclos
                                        Agrícolas</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="OtrosAcervos.php">Otros Acervos</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link " href="Libros.php">Libros</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="Publicaciones.php">Publicaciones</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="Encuentro.php">Encuentro de Saberes</a>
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
                    <img src="img/wallpaper-text/libros.jpeg" class="d-block w-100" alt="Logotipo Principal">
                </div>
               
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- =====================================  -->
        <!-- APARTADO DE IMAGENES-->
        <!-- =====================================  -->
        <section class="w-50 mx-auto text-center pt-5" id="intro">
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Libros</h2>
            <p class="p-3 fs-6">
                La manera en que describimos, desarrollamos y nos englobamos de mayor informacion.
                Tiene un impacto mayor, donde no existen los limites, aqui hay un apartado, donde podemos
                requerir y obtener más conocimientos sobre nuestra raices.
            </p>
        </section>

        <!-- =====================================  -->
        <!-- DESCARGAS-->
        <!-- =====================================  -->
        <seccion class="container-fuid text-center">
            <div class="row w-75 mx-auto">
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="descargas" aria-hidden="true" aria-labelledby="descargasLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header fondo-Libros ">
                                    <h1 class="modal-title fs-5 " id="descargasLabel">Descargas</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="Libros/Libro_1.pdf" download="Antologia Folklórica">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Antologia Folklórica</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_2.pdf" download="Repositorio de Investigación y Educación Artísticas">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Repositorio de Investigación y Educación Artísticas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_3.pdf" download="Historias Digital">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historias Digital</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_4.pdf" download="P´urhépecha">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">P´urhépecha</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_6.pdf" download="Conquista">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Conquista</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_5.pdf" download="Conquista y Formación de la Sociedad Novohispana">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Conquista y Formación de la Sociedad Novohispana</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_7.pdf" download="De la Patria Criolla">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">De la Patria Criolla</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_8.pdf" download="Dioses de Mesoamérica">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Dioses de Mesoamérica</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_9.pdf" download="El Jarabe">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Jarabe</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_10.pdf" download="Acordeón Norteño Mexicano y el Transnacionalismo">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Acordeón Norteño Mexicano y el Transnacionalismo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_11.pdf" download="Hechos y Testimonios de Nuevo Leon<">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Hechos y Testimonios de Nuevo Leon</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_12.pdf" download="Quetzalcóatl y Guadalupe">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Quetzalcóatl y Guadalupe</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_13.pdf" download="El Mariachi">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Mariachi</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_14.pdf" download="Religiosidad Popular - Indias Españolas">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Religiosidad Popular - Indias Españolas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_15.pdf" download="Antrolopologia e Historia">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Antrolopologia e Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_16.pdf" download="Mariachi Antiguo, Jarabe y Son">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Mariachi Antiguo, Jarabe y Son</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_17.pdf" download="La Huasteca">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Huasteca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_18.pdf" download="La Religiosidad Popular">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Religiosidad Popular</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="Libros/Libro_19.pdf" download="Danza Mexicana">
                                                <img src="img/iconos/pdf.png" alt="youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Mexicana</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn fondo-Libros m-4" data-bs-target="#descargas" data-bs-toggle="modal">Descargas</button>
                </div>
            </div>
            </section>
 <!-- =====================================  -->
        <!-- FOOTER -->
        <!-- =====================================  -->
        <footer class="container-fluid" id="footer">
            <!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#e3e2a3" fill-opacity="1"
                d="M0,128L60,106.7C120,85,240,43,360,53.3C480,64,600,128,720,133.3C840,139,960,85,1080,80C1200,75,1320,117,1380,138.7L1440,160L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z">
            </path>
        </svg> -->
            <div class="row p-5 fondo-inicio">
                <div class="col-xs-12 col-md-3 lg-3">
                    <img id="img-footer" class="img-fluid" src="img/logos.png" alt="Logotipos de Organizaciones de Apoyo">
                </div>
                
                <div class="col-xs-12 col-md-3 lg-3 text-center mb-2">
                
                    <p class="fs-5"><strong>SOMOS UNA AGRUPACIÓN CON EL PROPÓSITO DE COMPARTIR A TRAVÉS DE LA DANZA, LA CULTURA DE NUESTRAS RAÍCES, PAÍS Y TIEMPO.</strong></p>
                    <p class="mb-2 p-2">Teléfono: (222) 503-2790 | Email contacto: r.cristobal.rm@gmail.com</p>
                               
                </div>

                <div class="col-xs-12 col-md-3 lg-3 text-center mb-2">
                    <h3 class="fs-4 ">Páginas relacionadas</h3>
                    <div class="mb-2">
                        <a class="text-dark p-2 text-uppercase text-decoration-none" href="https://fonca.cultura.gob.mx/sacpc/">Fonca</a>
                    </div>
                    <div class="mb-2">
                        <a class="text-dark p-2 text-uppercase text-decoration-none" href="https://sc.puebla.gob.mx/">Secretaría de Cultura Puebla</a>
                    </div>
                  
                </div>
                <div class="col-xs-12 col-md-3 lg-3 text-center mb-2">
                
                    <h3 class="fs-4">Desarrolladores Web</h3>
                    <p class="mb-2 p-2">V. David Cedillo Sanchez | victordavidcedillosanchez@gmail.com</p>
                    <p class="mb-2 p-2">Yair A. Castro | desarrollador.web.yc@gmail.com</p>
                    
                </div>
            </div>
        </footer>
            <div class="d-flex justify-content-center barraRedes-footer">
                <div class="w-100 d-flex align-items justify-content-center" id="iconos">
                    <a href="#">
                        <img class="img-fluid p-3 " src="img/redes-sociales/Facebook.png" alt="Facebook">
                    </a>
                    <a href="#">
                        <img class="img-fluid p-3 " src="img/redes-sociales/Instagram.png" alt="Instagram">
                    </a>

                    <a href="#">
                        <img class="img-fluid p-3" src="img/redes-sociales/Twitter.png" alt="Twitter">
                    </a>
                    <a href="#">
                        <img class="img-fluid p-3" src="img/redes-sociales/YouTube.png" alt="Youtube">
                    </a>
                </div>
            </div>
            <section class="barraCol-footer fondo-Libros">
                <p class="d-flex  justify-content-center fs-6 m-0 p-3"> DANZA FOLKLORICA MEXICANA | Todos los
                    Derechos
                    Reservados 2023</p>
            </section>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
            <script src="https://unpkg.com/typewriter-effect@latest/dist/core.js"></script>
            <script src="../script/animation.js"></script>
            <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
            <script src="../script/map.js"></script>
    </body>

</php>