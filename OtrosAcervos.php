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
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <!-- ======================================== -->
    <!-- ENCABEZADO -->
    <!-- ======================================== -->
    <header class="container-fluid fondo-acervos d-flex justify-content-center ">
        <a class="text-decoration-none" href="index.php">
            <h1 class="text-white p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
        </a>
    </header>
    <p class="container-fluid d-flex justify-content-center fondo-acervos m-0 fs-3 text-uppercase text-white tracking-in-expand">
        Repositorio
        Interuniversitario Saberes para México</p>
    <nav class="navbar navbar-expand-lg d-flex justify-content-center text-dark fondo-acervos ">
        <div class="container-fluid  text-uppercase m-0">
            <button class="navbar-toggler text-center" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav " id="menu">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Areas Basicas</a>
                        <ul class=" dropdown-menu align-items-center">
                            <li><a class="dropdown-item" href="AreasBasicas/Danza.php">Danza</a></li>
                            <li><a class="dropdown-item" href="AreasBasicas/Baile.php">Baile</a></li>
                            <li><a class="dropdown-item" href="AreasBasicas/Musica.php">Música</a></li>
                            <li><a class="dropdown-item" href="AreasBasicas/Indumentaria.php">Indumentaria</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Areas complementarias</a>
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
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false"" href=" #">Clasificacion de las Danzas</a>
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
                            <li><a class="dropdown-item"
                                    href="ClasificacionDeDanzas/DanzaActividadesHacendarias.php">Danza de Actividades
                                    Hacendarias</a></li>
                            <li><a class="dropdown-item" href="ClasificacionDeDanzas/CiclosAgricolas.php">Ciclos
                                    Agrícolas</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link text-white" href="OtrosAcervos.php">Otros Acervos</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link text-white " href="Libros.php">Libros</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link text-white " href="Publicaciones.php">Publicaciones</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link text-white" href="Encuentro.php">Encuentro de Saberes</a>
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
                <img src="img/wallpaper-text/otrosacervos.jpg" class="d-block w-100" alt="Logotipo Principal">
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
    <!-- TEXTO PRINCIPAL -->
    <!-- =====================================  -->
    <section class="w-50 mx-auto text-center pt-5" id="intro">
        <h2 class="lineUp p-3 fs-2 border-top border-3"> Material Extra</h2>
        <p class="p-3 fs-6">
            Esta plataforma se crea a partir de la realización del proyecto denominado “Encuentro de Saberes
            Universitarios para México”, el cual fue generado con el apoyo del Fondo Nacional para la Cultura y las
            Artes (FONCA), mismo que ha dado continuidad y promoción a los Encuentros Nacionales Universitarios de Baile
            Folklórico en Pareja organizados por el Ballet Folklórico de la Benemérita Universidad Autónoma de Puebla,
            logrando reunir en el 2017 (2018) a Representantes de 27 Estados de la República Mexicana entre
            Universidades e Institutos Tecnológicos con la finalidad de dialogar, compartir e intercambiar experiencias
            y conocimientos, mediante conversatorios de maestros, coreógrafos y bailarines así como también a través de
            talleres prácticos y presentaciones artísticas de las parejas representantes de las agrupaciones dancísticas
            de Educación Superior de nuestro País que practican y promueven las expresiones folklóricas dentro de sus
            Instituciones.
        </p>
    </section>
    <seccion class="container-fuid text-center">
        <div class="row w-75 mx-auto">
            <div class="col-lg-4 col-md-6 col-sm-1">
                <div class="modal fade" id="documentacion" aria-hidden="true" aria-labelledby="documentacionLabel"
                    tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header fondo-acervos text-white">
                                <h1 class="modal-title fs-5" id="documentacionLabel">Documentacion</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="container text-center">
                                <div class="row">
                                    <div class="col">
                                        <a href="https://cenididanza.inba.gob.mx/index.php">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cenididanza</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a
                                            href="https://cenididanza.inba.gob.mx/index.php/cordinacion-de-difusion/repisa">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cenididanza - Biblioteca</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="https://www.inali.gob.mx/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Inali</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="https://es.wikipedia.org/wiki/Moros_y_cristianos">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Moros y Cristianos</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="http://terramestizomania.blogspot.com">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tierra Mestiza</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="https://www.culturaspopulareseindigenas.gob.mx/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Direccion General de Culturas
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a
                                            href="https://www.unamenlinea.unam.mx/seccion/index/bibliotecas-tesis-acervo-digital/0/2238">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Bibliotecas Digitales - UNAM
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="http://danzasyculturas.blogspot.com/2012/11/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Culturas de Mexico</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a
                                            href="https://liv2z5.wordpress.com/2017/03/02/bailes-de-cada-estado-de-la-republica-mexicana/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Bailes de Cada Estado </h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a
                                            href="http://www.historicas.unam.mx/publicaciones/revistas/nahuatl/ecnnum.php">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estudios de Cultura Nahuatl</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="http://etnias.mx/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Etnias y Grupos Indigenas en
                                                México</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a
                                            href="https://www.facebook.com/Mexistor%C3%ADa-Consultor%C3%ADa-Antropol%C3%B3gica-249598108493685/?__tn__=kCH-R&eid=ARCHSpAqzbmanvZZBdk4Q3SwpDBBtF3kr_E8bV0sVYOkfMCQVvbyLKrdRxAyOZxyAjr58bZ1-c1_Hs8N&hc_ref=ARQDa3ZSrM7GRZm9N0s7FeutPg85ZnZ6KuZfI6aLs5wYz3IrJaWFZy9e743DBcg_0BM&__xts__[0]=68.ARDAzO-nriAibtc01QiW6gHJukB1hMnXex9bkA3OBSgG3B2j0YlgTQugb64QySLmq5gpR7-cmh_tneqWZ8SyteITX3UT6ao5Px-14Wmo00sXAUbYRcbGLXuZJ5_nB7_7tnB3kOJ099R625o8juQPCTcUMu6J_jTXimcg6Efz8SPOHGJcmy2ufcZRpiFG16-YjMmfXMk8sXQ3ptuFhTf0CUDJPQYP7p3TJSBSkpuBL8cQuGT0jTjCIkegzY8647qpW_xmDfjCwYf3YOut_2Qgf-hZs73gPOBOnHAkLQ7L1YBBb6KH5F5h_IhYD0c1dKCWiLoT8Ecw8v6D2twTmi5drXuTLzoIRwNv3w">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Mexistoría Consultoría
                                                Antropológica</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="http://200.57.183.23/">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70" height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">INPI - Gobierno de México</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="https://www.gob.mx/inpi">
                                            <img src="img/iconos/google.png" alt="Logotipo Google" width="70" height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Catálogo Koha </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn fondo-acervos m-4 text-white" data-bs-target="#documentacion"
                    data-bs-toggle="modal">Documentacion</button>
                <div class="modal fade" id="descargas" aria-hidden="true" aria-labelledby="descargasLabel"
                    tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header fondo-acervos text-white">
                                <h1 class="modal-title fs-5 " id="descargasLabel">Archivos de Descarga</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="container text-center">
                                <div class="row">
                                    <div class="col">
                                        <a href="https://www.gob.mx/cms/uploads/attachment/file/35735/cdi-regiones-indigenas-mexico.pdf" download="Regiones Indigenas">
                                            <img src="img/iconos/pdf.png" alt="pdf" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Regiones indígenas de México</h3>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <a href="https://www.gob.mx/cms/uploads/attachment/file/255517/monografia_nacional_pueblos_indigenas_mexico.pdf">
                                            <img src="img/iconos/pdf.png" alt="pdf" width="70"
                                                height="70">
                                        </a>
                                        <div>
                                            <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblos Indignenas de México</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn fondo-acervos text-white" data-bs-target="#descargas"
                    data-bs-toggle="modal">Descargas</button>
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
        <section class="barraCol-footer fondo-acervos">
            <p class="d-flex  justify-content-center fs-6 m-0 p-3 text-white"> DANZA FOLKLORICA MEXICANA | Todos los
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
</body>

</php>