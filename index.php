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
        <header class="container-fluid fondo-inicio d-flex justify-content-center">
            <a class="text-decoration-none" href="index.php">
                <h1 class="text-dark p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
            </a>
        </header>
        <p class="container-fluid d-flex justify-content-center fondo-inicio m-0 fs-3 text-uppercase tracking-in-expand">Repositorio
            Interuniversitario Saberes para México</p>
        <nav class="navbar navbar-expand-lg d-flex justify-content-center text-dark fondo-inicio ">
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
                                <li><a class="dropdown-item" href="AreasComplementarias/GrupoEtnicos.php">Grupos Étnicos</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Artesanias.php">Artesanías</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Creencias.php">Creencias</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Gastronomia.php">Gastronomia</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Bebidas.php">Bebidas</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/FiestasTradiciones.php">Fiestas y Tradiciones</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Ecosistemas.php">Ecosistemas</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Historia.php">Historia</a></li>
                                <li><a class="dropdown-item" href="AreasComplementarias/Simbolismo.php">Simbolismo</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"" href=" #">Clasificacion de las Danzas</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/OrigenPrehispanico.php">Origen Prehispánico</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/AnimalesSimbolicos.php">Animales Simbólicos</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/MorosCristianos.php">Moros y Cristianos</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/DanzaConquista.php">Danza de Conquista</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/Carnavales.php">Carnavales</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/SemantaSanta.php">Semana Santa</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/DanzaActividadesHacendarias.php">Danza de Actividades Hacendarias</a></li>
                                <li><a class="dropdown-item" href="ClasificacionDeDanzas/CiclosAgricolas.php">Ciclos Agrícolas</a></li>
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
                    <img src="img/wallpaper-text/inicio.jpg" class="d-block w-100" alt="Logotipo Principal">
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
        <!-- TEXTO PRINCIPAL -->
        <!-- =====================================  -->
        <section class="w-50 mx-auto text-center pt-5" id="intro">
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Presentacion</h2>
            <p class="p-3 fs-6">
                Esta plataforma se crea a partir de la realización del proyecto denominado “Encuentro de Saberes
                Universitarios para México”, el cual fue generado con el apoyo del Fondo Nacional para la Cultura y las
                Artes (FONCA), mismo que ha dado continuidad y promoción a los Encuentros Nacionales Universitarios de Baile
                Folklórico en Pareja,
                logrando reunir en el 2018 a Representantes de 27 Estados de la República Mexicana entre
                Universidades e Institutos Tecnológicos con la finalidad de dialogar, compartir e intercambiar experiencias
                y conocimientos, mediante conversatorios de maestros, coreógrafos y bailarines así como también a través de
                talleres prácticos y presentaciones artísticas de las parejas representantes de las agrupaciones dancísticas
                de Educación Superior de nuestro País que practican y promueven las expresiones folklóricas dentro de sus
                Instituciones.
            </p>
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Objetivo</h2>
            <p class="p-3 fs-6">
                Ante la ausencia de un portal digital que provea investigación, información y promoción de las expresiones
                folklóricas Mexicanas, se crea un sitio Web con diversos materiales que documenten las danzas y bailes
                populares tradicionales de México, así como el amplio universo que las conforman, con el objeto de servir
                como acervo de consulta pública para estudiantes, maestros, bailarines, coreógrafos y en general todas
                aquellas personas e Instituciones interesadas en la Investigación de las expresiones dancísticas y elementos
                socioculturales que acompañan estas expresiones folklóricas de nuestro País.
            </p>
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Mision</h2>
            <p class="p-3 fs-6">
                Ser un colectivo de profesionales, investigadores y promotores de la danza folklórica Mexicana, que sumando
                su trabajo, experiencia y conocimientos colaboran en la recopilación de acervos y registros de las diversas
                expresiones dancístico musicales tradicionales de México, así como de sus indumentarias, gastronomía,
                fiestas y demás elementos socioculturales que forman parte de nuestro legado cultural, con el objeto de que
                sean accesibles para la sociedad y todos aquellos investigadores y promotores del arte popular tradicional.
            </p>
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Vision</h2>
            <p class="p-3 fs-6">
                Conformar a nivel nacional e internacional un grupo interdisciplinario de excelencia en la investigación,
                documentación, rescate, divulgación y difusión de la historia de las expresiones de la danza tradicional
                mexicana, que, trabajando en colaboración con otras entidades educativas, culturales y de investigación,
                generen la posibilidad conocer, aprender e identificarse con las expresiones dancísticas de México, como
                parte del Patrimonio Cultural Intangible de la Humanidad.
            </p>
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Valores</h2>
            <p class="p-3 fs-6">
                Identidad, sentido de pertenencia, respeto, integridad, lealtad y fraternidad.
            </p>
        </section>
        <!-- =====================================  -->
        <!-- MAPA Y ANIMACION -->
        <!-- =====================================  -->

        <div id="local">
            <div>
                <div class="container ">
                    
                        <h2 class="mb-4 text-primary text-center p-3" id="typewriter"></h2>
                        <p class=" text-center"></p>
                        <section class="d-flex" id="inf-local">
                            <div>
                                <p class="text-primary text-center">Teléfono: </p>
                                <p class=>(222) 503-2790</p>
                            </div>
                            <div>
                                <p class="text-primary text-center">Email contacto:</p>
                                <p class=>r.cristobal.rm@gmail.com</p>
                            </div>
                        </section>
                </div>
            </div>
        </div>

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
        <section class="barraCol-footer fondo-inicio">
            <p class="d-flex  justify-content-center fs-6 m-0 p-3"> DANZA FOLKLORICA MEXICANA | Todos los Derechos
                Reservados 2023</p>
        </section>

        <!-- =====================================  -->
        <!-- VENTANA EMERGENTE DE INICIO -->
        <!-- =====================================  -->
        <div class="modal" id="WindowAfter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header fondo-inicio">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Este proyecto fue apoyado por:</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img  src="img/Fonca_Ventana copy.jpg" alt="Ventana Emergente" height="70">
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY2XofN4zfuZxLkoj1gXtW8ANNCe9d5Y3eG5eD" crossorigin="anonymous"></script>
        <script src="https://unpkg.com/typewriter-effect@latest/dist/core.js"></script>
        <script src="../DanzaFlorklorica/script/animation.js"></script>
        <script src="script/window.js"></script>
        
    </body>

</php>