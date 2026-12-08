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
        <header class="container-fluid fondo-publicaciones d-flex justify-content-center">
            <a class="text-decoration-none" href="index.php">
                <h1 class="text-dark p-2 text-uppercase m-2 fs-2 tracking-in-expand">Danza Folklórica Mexicana</h1>
            </a>
        </header>
        <p class="container-fluid d-flex justify-content-center fondo-publicaciones m-0 fs-3 text-uppercase tracking-in-expand">
            Repositorio
            Interuniversitario Saberes para México</p>
        <nav class="navbar navbar-expand-lg d-flex justify-content-center text-dark fondo-publicaciones ">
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
                    <img src="img/wallpaper-text/publicaciones.jpg" class="d-block w-100" alt="Logotipo Principal">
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
            <h2 class="lineUp p-3 fs-2 border-top border-3"> Publicaciones</h2>
            <p class="p-3 fs-6">
                Este es un apartado, el cual podemos visualizar un extra sobre lo importante que es evaluar, mantener,
                todo aspecto de nuestra cultura, ya que, muchas personas se han tomado el tiempo, se han dedicado a realizar
                publicaciones e investigaciones para el sustento de esta información e historia.
            </p>
        </section>

        <!-- =====================================  -->
        <!-- ACCESO A BOTON-->
        <!-- =====================================  -->
        <seccion class="container-fuid text-center">
            <div class="row w-75 mx-auto">
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="descargas" aria-hidden="true" aria-labelledby="descargasLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header fondo-publicaciones ">
                                    <h1 class="modal-title fs-5 " id="descargasLabel">Documentacion</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://mediateca.inah.gob.mx/repositorio/islandora/object/articulo:18147">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Etnomusicología Mexicana</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.scielo.org.mx/scielo.php?script=sci_arttext&pid=S0188-46112013000100007">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Huasteco e Identidad Regional</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.elem.mx/genero/datos/19">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Lírica del Son Huasteco</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.guiaturisticamexico.com/atractivo.php?id_blog=00530">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Jarabe</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://citlali-folklore.blogspot.com/2017/12/huapango-potosino-los-huapangueros-de.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Huapango Potosino</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/maya-el-pueblo-un-grupo-indigena-que.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Turismo Rural II</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://culturacolectiva.com/historia/grupos-etnicos-de-mexico-que-son-y-lista-por-estado">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Grupos Etnicos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://programas.cuaed.unam.mx/repositorio/moodle/pluginfile.php/1228/mod_resource/content/1/contenido/index.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Socioculturales del Mexicano en la Organización</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://masdemx.com/2017/04/documentales-sobre-mexico-mejores/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">8 Documentales Esenciales</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.danzasmexicanas.com/matlachines/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Matlachines</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://arteycultura.com.mx/la-fiesta-de-los-chicahuales/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Fiesta de los Chicahuales</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://musicaenmexico.com.mx/musica-mexicana/la-musica-tradicional-aguascalientes/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Música de Aguascalientes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://diversidaddeculturasedodelarepublica.blogspot.com/2014/10/guerrero-en-elestado-de-guerrero.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Diversidad de Culturas de los Estados</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://mowlac.files.wordpress.com/2012/11/50-danzas-esp.pdf">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Encuentros de Música y Danza Indígena</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.cndh.org.mx/sites/all/doc/cartillas/2015-2016/05-Sitios-sagrados-Pueblos-Indigenas.pdf">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sitios Sagrados y Derechos Humanos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://mediateca.inah.gob.mx/repositorio/islandora/object/articulo:18147">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Etnomusicología Mexicana. Estudios de Diversidad</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.scielo.org.mx/scielo.php?script=sci_arttext&pid=S0188-46112013000100007">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Son Huasteco e Identidad Regional</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.elem.mx/genero/datos/19">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Lírica del Son Huasteco</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.guiaturisticamexico.com/atractivo.php?id_blog=00530">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Atractivos Turísticos de México</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/maya-el-pueblo-un-grupo-indigena-que.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Turismo Rural II </h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://citlali-folklore.blogspot.com/2017/12/huapango-potosino-los-huapangueros-de.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Huapango Potosino</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://web.uaemex.mx/cieap/libros/14_hitos/hitos_poblacion_indigena.pdf">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Hitos Demográficos del Siglo XXI</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://otomis12.blogspot.com/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Otomis del Estado de México</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://culturacolectiva.com/historia/grupos-etnicos-de-mexico-que-son-y-lista-por-estado">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Grupos Étnicos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://programas.cuaed.unam.mx/repositorio/moodle/pluginfile.php/1228/mod_resource/content/1/contenido/index.html">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Socioculturales del Mexicano en la Organización</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://masdemx.com/2017/04/documentales-sobre-mexico-mejores/">
                                                <img src="img/iconos/google.png" alt="Google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">8 Documentales Esenciales para Empaparte</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn fondo-publicaciones m-4" data-bs-target="#descargas" data-bs-toggle="modal">Documentacion</button>
                </div>

                <!-- ============== --->
                    <!--  LIBRO --->
                <!-- ============== --->
                
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="libro" aria-hidden="true" aria-labelledby="libroLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header fondo-publicaciones ">
                                    <h1 class="modal-title fs-5 " id="libroLabel">Libro</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="Libros/Libro_20.pdf" download="Repositorio de Investigación y Educación Artísticas del Instituto Nacional 
                                            de Bellas Artes">
                                                <img src="img/iconos/pdf.png" alt="PDF" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Libro de Investigación y Educación Artísticas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn fondo-publicaciones m-4" data-bs-target="#libro" data-bs-toggle="modal">Libro</button>
                </div>
            </div>
        </seccion>

        <!-- =====================================  -->
        <!-- ACCESO A ESTADOS -->
        <!-- =====================================  -->
        <seccion class="container-fuid text-center">
            <div class="row w-75 mx-auto">
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Aguascalientes" aria-hidden="true" aria-labelledby="AguascalientesLabel" tabindex="-1">
                        <!-- =====================================  -->
                        <!-- AGUASCALIENTES -->
                        <!-- =====================================  -->
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="AguascalientesLabel">Aguascalientes - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Aguascalientes2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Aguascalientes2" aria-hidden="true" aria-labelledby="AguascalientesLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="AguascalientesLabel2"> Aguascalientes - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Aguascalientes_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Aguascalientes </h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://enciclopedia.us.es/index.php/Historia_de_Aguascalientes_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.danzasmexicanas.com/matlachines/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Matlachines</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://arteycultura.com.mx/la-fiesta-de-los-chicahuales/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Fiesta de Chicahuales</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://musicaenmexico.com.mx/musica-mexicana/la-musica-tradicional-aguascalientes/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sones, Jarabes y Tradicion Colonial</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://hotelcasadeljardin.com/un-poco-de-historia-sobre-la-feria-de-san-marcos-aguascalientes/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Feria de San Marcos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Aguascalientes" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Aguascalientes" role="button">
                        <img src="img/mapas/aguascalientes.jpg" alt="Aguascalientes" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Aguascalientes</h3>
                    </div>
                </div>

                <!-- =====================================  -->
                <!-- BCN -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="bajacalifornianorte" aria-hidden="true" aria-labelledby="bajacalifornianorteLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="bajacalifornianorteLabel">Baja California Norte -
                                        Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#bajacalifornianorte2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="bajacalifornianorte2" aria-hidden="true" aria-labelledby="bajacalifornianorteLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="bajacalifornianorteLabel2"> Baja California Norte -
                                        Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Baja_California_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Baja California</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://musicaenmexico.com.mx/musica-mexicana/la-musica-tradicional-baja-california/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia a Ritmo de Polcas y Corridos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://folklorcoyolxauhqui.wordpress.com/2015/05/22/calabaceado/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Calabaceado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://cadenanoticias.com/nacional/2018/10/con-cantos-danza-y-comida-tradicionales-celebro-su-fiesta-la-comunidad-kumiai">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Fiesta la Comunidad Kumiai</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#bajacalifornianorte" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#bajacalifornianorte" role="button">
                        <img src="img/mapas/bajacalifornianorte.jpg" alt="bajacalifornianorte" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Baja California Norte</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- BCS -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="bajacaliforniasur" aria-hidden="true" aria-labelledby="bajacaliforniasurLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="bajacaliforniasurLabel">Baja California Sur - Canales
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#bajacaliforniasur2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="bajacaliforniasur2" aria-hidden="true" aria-labelledby="bajacaliforniasurLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="bajacaliforniasurLabel2"> Baja California Sur - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Baja_California_Sur_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Baja California Sur</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://sites.google.com/site/enefdanzaakta41/investigaciones-danza/conejo-de-baja-california">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Conejo de Baja California</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.lifeder.com/danzas-tipicas-baja-california-sur/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">8 Danzas Tipicas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.facebook.com/suplementOjarasca/posts/852963064856592/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Kumiai</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://repositorio.ciesas.edu.mx/bitstream/handle/123456789/261/D252.pdf?sequence=1&isAllowed=y">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danzando la Identidad</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#bajacaliforniasur" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#bajacaliforniasur" role="button">
                        <img src="img/mapas/bajacaliforniasur.jpg" alt="bajacaliforniasur" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Baja California Sur</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- CAMPECHE -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="campeche" aria-hidden="true" aria-labelledby="campecheLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="campecheLabel">Campeche - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=dWH6t9gxCVg">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danzas de Jarana de Iturbide</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=ILt6PTpweBI">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudades con Historia</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#campeche2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="campeche2" aria-hidden="true" aria-labelledby="campecheLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="campecheLabel2">Campeche - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Campeche_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Campeche</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/mexico-estados-monografia-campeche.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Monografía del Estado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/pueblos-indigenas-de-campeche.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Turismo - Kanjobal</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://musicaenmexico.com.mx/musica-mexicana/la-musica-tradicional-campeche/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Mezcla Cultural a ritmo de Jarana</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://revistas.ucm.es/index.php/REAA/article/view/58285/52435">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Esbozos Etnográficos sobre la Migracion de Mayas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.mayaturistic.com/cultura-campeche-jicaritas-una-danza-muy-colorida/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Jicaritas, Danza muy colorida</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#campeche" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#campeche" role="button">
                        <img src="img/mapas/campeche.jpg" alt="campeche" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Campeche</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- COAHUILA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="coahuila" aria-hidden="true" aria-labelledby="coahuilaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="coahuilaLabel">Coahuila - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=E-haYnkPbGk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tribu Kikapú</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#coahuila2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="coahuila2" aria-hidden="true" aria-labelledby="coahuilaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="coahuilaLabel2">Coahuila - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Coahuila_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Coahuila</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.radio.cz/es/rubrica/notas/como-adoptaron-los-mexicanos-la-polka-checa">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Polka Checa</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/los-kikapues-un-pueblo-que-se-resiste-a-perder-su-identidad-coahuila.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Kikapúes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://hablemosdeculturas.com/indios-apaches/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Indios Apaches</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="ttps://www.elsiglodetorreon.com.mx/noticia/1008133.los-kikapu.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Kikapú</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#coahuila" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#coahuila" role="button">
                        <img src="img/mapas/coahuila.jpg" alt="coahuila" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Coahuila</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- COLIMA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="colima" aria-hidden="true" aria-labelledby="colimaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="colimaLabel">Colima - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=npDUDdxKb9E">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Andares de Historia - Fundación Parte 1</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=EsTxYh_vItk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Andares de Historia - Fundación Parte 2</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=NWWBo0BKNIM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Creación del Estado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=PbrcnK4N5Oo">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Talpa de Allende - Jalisco 2019</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#colima2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="colima2" aria-hidden="true" aria-labelledby="colimaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="colimaLabel2">Colima - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Colima">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Colima</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.loschayacates.localizanet.com/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Celebración de los Chayacates</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://musicaenmexico.com.mx/musica-mexicana/la-musica-tradicional-de-colima/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sones con Amor a las Mujeres y Región</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#colima" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#colima" role="button">
                        <img src="img/mapas/colima.jpg" alt="colima" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Colima</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- CHIAPAS -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Chiapas" aria-hidden="true" aria-labelledby="ChiapasLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="ChiapasLabel">Chiapas - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=EWfxKKtCs00">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Carnaval de San Juan Chamula</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Chiapas2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Chiapas2" aria-hidden="true" aria-labelledby="ChiapasLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="ChiapasLabel2"> Chiapas - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Chiapas_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Chiapas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/mexico-estados-monografia-chiapas.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Monografia del Estado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/carnaval-san-juan-chamula.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Carnaval de San Juan Chamula</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.revistabuenviaje.com/conocemexico/destinos/chiapas/san_juan_chamula/kinta_jimultic.php">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Kinta-Jimultik</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/pueblos-indigenas-de-chiapas.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblos Indigenas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.corazondechiapas.com/descubre/comunidades-indigenas/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Comunidades Indigenas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.lavozdelnorte.com.mx/2018/01/31/danza-de-moros-y-cristianos-en-la-costa-de-chiapas/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Moros Cristianos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Chiapas" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Chiapas" role="button">
                        <img src="img/mapas/chiapas.jpg" alt="Chiapas" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chiapas</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- CHIHUAHUA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Chihuahua" aria-hidden="true" aria-labelledby="ChihuahuaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="ChihuahuaLabel">Chihuahua - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://youtu.be/CuGxlXfvYvE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Mujer en Cosmovisión</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=QVhjp4z6i_M">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Ódami o Tepehuanes</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Chihuahua2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Chihuahua2" aria-hidden="true" aria-labelledby="ChihuahuaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="ChihuahuaLabel2"> Chihuahua - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Chihuahua_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Chihuahua</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://itzelsilvestreybriandamontijo.blogspot.com/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Música Tipica</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.facebook.com/MuseoNacionaldeAntropologiaOficial/videos/444849892952453/UzpfSTEwMDAwMTUyNTg3MjM4ODpWSzoyMzc1Mjg5NDg5MTk0NDgw/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Mujer Ralámuli</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/los-matachines-soldados-de-la-virgen-chihuahua.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Matachines</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.lifeder.com/grupos-etnicos-chihuahua/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Grupos Etnicos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.dimensionantropologica.inah.gob.mx/?p=1088">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Rutuguli y Yumali - Descripción de Danzas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Chihuahua" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Chihuahua" role="button">
                        <img src="img/mapas/chihuahua.jpg" alt="Chihuahua" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chihuahua</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- DURANGO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Durango" aria-hidden="true" aria-labelledby="DurangoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="DurangoLabel">Durango - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Durango2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Durango2" aria-hidden="true" aria-labelledby="DurangoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="DurangoLabel2"> Durango - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Durango_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Durango</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://danzasdedurango.blogspot.com/p/aprendiendo-bailar.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Norte, Polkas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.travelerbase.com/index.php?proc=search&term=Huicholes%2520de%2520Huazamota%252CDgo.">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Huicholes de Huazamota</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://padlet.com/anapauzanella/Bookmarks">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Etnias de Durango</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.horacero.com.mx/vida-y-cultura/alacran-sello-distintivo-las-artesanias-tierras-durango/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Alacrán - Sello de Artesanias y Tierras</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Durango" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Durango" role="button">
                        <img src="img/mapas/durango.jpg" alt="Durango" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Durango</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- GUANAJUATO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Guanajuato" aria-hidden="true" aria-labelledby="GuanajuatoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="GuanajuatoLabel">Guanajuato - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=JxJlY5s7oxs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudad Colonial y Tradiciones</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=zx09qLYZ1qw">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chichimecas - Nuestros Ancestros</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=hidxNiIoz_c">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Corazon de México</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Guanajuato2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Guanajuato2" aria-hidden="true" aria-labelledby="GuanajuatoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="GuanajuatoLabel2"> Guanajuato - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Guanajuato_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Guanajuato</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://balaju.uv.mx/index.php/balaju/article/view/2527/4413">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Misión de Chichimecas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Guanajuato" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Guanajuato" role="button">
                        <img src="img/mapas/guanajuato.jpg" alt="Guanajuato" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Guanajuato</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- GUERRERO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Guerrero" aria-hidden="true" aria-labelledby="GuerreroLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="GuerreroLabel">Guerrero - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=xkjOw5ZiznE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sones de Tarima - Música Típica</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=LigfC6l5nTg">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Nao de China</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=N7YM_hmvC7U">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Región Montaña</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Guerrero2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Guerrero2" aria-hidden="true" aria-labelledby="GuerreroLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="GuerreroLabel2"> Guerrero - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Guerrero_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Guerrero</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://costachicanuestra.blogspot.com/2010/05/danza-los-doce-pares-de-francia.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Costa Chica Nuestra</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.enciclopediagro.org/index.php/indices/indice-cultura-general/441-danzas-regionales?showall=&start=1">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danzas Regionales</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.tohuetohue.com/tradiciones/las-danzas-de-guerrero">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Tecuani o Tecuanes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.lamantaylaraya.org/?tag=baile-de-artesa">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Bailes y Sones de Artesa</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/pueblos-indigenas-del-estado-de-guerrero.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblos Indígenas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Guerrero" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Guerrero" role="button">
                        <img src="img/mapas/guerrero.jpg" alt="Guerrero" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Guerrero</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- HIDALGO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Hidalgo" aria-hidden="true" aria-labelledby="HidalgoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="HidalgoLabel">Hidalgo - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=hgxWd1JHcbA">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Curiosidades del Estado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=VmZ5rxpm4YI">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia del Estado</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Hidalgo2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Hidalgo2" aria-hidden="true" aria-labelledby="HidalgoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="HidalgoLabel2"> Hidalgo - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Estado_de_Hidalgo">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Hidalgo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Danza_de_los_arcos">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Arcos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Danza_del_Huapango">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Huapango</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://repository.uaeh.edu.mx/bitstream/bitstream/handle/123456789/17223/catalogo_pueblos_y_comunidades_indigenas.pdf?sequence=1&isAllowed=y">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Catalogo de Pueblos y Comunidades</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://cultura.hidalgo.gob.mx/el-xantolo-en-la-huasteca-hidalguense-el-xantolo-en-la-huasteca-hidalguense/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Xantolo en la Huasteca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.dailymotion.com/video/x2a0sz2">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Atractivos, Cultura y Tradiciones</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://journals.openedition.org/trace/1757">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Valle del Mezquital</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Hidalgo" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Hidalgo" role="button">
                        <img src="img/mapas/hidalgo.jpg" alt="Hidalgo" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Hidalgo</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- JALISCO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Jalisco" aria-hidden="true" aria-labelledby="JaliscoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="JaliscoLabel">Jalisco - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Jalisco2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Jalisco2" aria-hidden="true" aria-labelledby="JaliscoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="JaliscoLabel2"> Jalisco - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Jalisco_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Jalisco</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://alianzanahuaca.org/2015/04/06/tastoanes-santo-santiago-apostol-tonala-jalisco-2013/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Santo Santiago Apóstol</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://sites.google.com/site/laredanzaudg/la-danza-en-mexico/mestizas/danzas/los-sonajeros-de-tuxpan">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Recopilación de la Danza y Folklor Mexicanos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://ciudadolinka.com/2018/07/23/tastoanes-tradicion-jalisciense-contra-la-colonizacion/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tastoanes, Tradición Jalisciense</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.scielo.org.mx/scielo.php?script=sci_arttext&pid=S0185-16592012000300009">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danzas Aztecas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://elrio.mx/tradicion-y-devocion-es-la-danza-matlachines-san-judas-tadeo-de-lagos/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tradición y Devoción - Danza Matlachines</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://gruposetnicosequipo5.blogspot.com/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Grupo Etnicos</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Jalisco" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Jalisco" role="button">
                        <img src="img/mapas/jalisco.jpg" alt="Jalisco" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Jalisco</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- MEXICO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Mexico" aria-hidden="true" aria-labelledby="MexicoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MexicoLabel">México - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=ipvc3qMyEhk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Antigua - CDMX</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=4ZkVYsUBPKM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Cuenca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=aiH2xV-UOw0">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia Política</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=UZVn_263UIw">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tiempos de Porfirio Diaz</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=ai2RNIQ4uto">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Azteca - Basilica de Guadalupe</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Mexico2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Mexico2" aria-hidden="true" aria-labelledby="MexicoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MexicoLabel2"> México - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Ciudad_de_M%C3%A9xico">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudad de México</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.chilango.com/cultura/barrios-magicos-en-el-df/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">10 Barrios Mágicos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Mexico" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Mexico" role="button">
                        <img src="img/mapas/ciudaddemexico.jpg" alt="Mexico" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">México</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- MICHOACAN -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Michoacan" aria-hidden="true" aria-labelledby="MichoacanLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MichoacanLabel">Michoacan - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Michoacan2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Michoacan2" aria-hidden="true" aria-labelledby="MichoacanLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MichoacanLabel2"> Michoacan - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Michoac%C3%A1n_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Michoacán</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/mexico-estados-monografia-michoacan.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Monografía</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.laexpresion.mx/noticia/nota,150/titulo,Danza+del+paloteo%2C+embajadores+de+cultura+y+tradici%C3%B3n./">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Paloteo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://magiasdemexico-julie.blogspot.com/2011/03/la-danza-de-los-viejitos.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Danza de los Viejitos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.aboutespanol.com/la-danza-de-los-viejitos-1187480">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Viejitos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://rei.iteso.mx/bitstream/handle/11117/4358/Los+mayordomos+pur%C3%A9pechas+de+la+Noria+identidad+ind%C3%ADgena+y+vida+como+resistencia.pdf?sequence=4">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Identidad Indígnea y Vida como Resistencia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Danza_de_los_C%C3%BArpites">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Cúrpites</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.historiacultural.com/2015/02/cultura-pueblo-mazahua.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cultura Mazahua</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Michoacan" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Michoacan" role="button">
                        <img src="img/mapas/michoacan.jpg" alt="Michoacan" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Michoacan</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- MORELOS -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Morelos" aria-hidden="true" aria-labelledby="MorelosLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MorelosLabel">Morelos - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=L5n1wCu6PeY">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chinelos de Tlayacapan</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=5ouJn31eQnE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Chinelos en Yautepec</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=1wstDCYwY0E">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudades con Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=GZMHhF51frE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Origen del Chinelo - Huehuentzin</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Morelos2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Morelos2" aria-hidden="true" aria-labelledby="MorelosLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="MorelosLabel2"> Morelos - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Morelos_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Morelos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/sombrero-de-chinelo.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sombrero de Chinelo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://danzasybailestipicos.blogspot.com/2014/10/los-vaqueritos_13.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza y Bailes de Axochiapan</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.aboutespanol.com/danza-de-los-chinelos-fiesta-y-algarabia-en-los-pueblos-de-morelos-1187485">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Chinelos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://turismoycultura.morelos.gob.mx/video/las-negras-atlatlahucan-morelos">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Las Negras</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.launion.com.mx/blogs/turismo/noticias/126443-morelos-y-sus-pueblos-con-historia-y-tradicion.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Morelos y sus Pueblos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Morelos" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Morelos" role="button">
                        <img src="img/mapas/morelos.jpg" alt="Morelos" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Morelos</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- NAYARIT -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Nayarit" aria-hidden="true" aria-labelledby="NayaritLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="NayaritLabel">Nayarit - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://youtu.be/dZRkqxQU5Lw">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Judea Cora</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=L_8LLCoAe3M">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblo Huichol de Chapalilla</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Nayarit2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Nayarit2" aria-hidden="true" aria-labelledby="NayaritLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="NayaritLabel2"> Nayarit - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Nayarit_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Nayarit</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://tusamigosenmexico.tumblr.com/post/41371771448/jarabenaya">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Nuestra Música</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://sites.google.com/site/enefdanzaakta41/investigaciones-danza/el-gallito">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Gatillo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://culturanayarit.blogspot.com/2011/11/bailes-de-nayarit.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Bailes de Nayarit</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://etnias.mx/huicholes/organizacion-social-de-los-huicholes/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Org. Social de Huicholes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://etnias.mx/huicholes/estilo-de-vida-de-los-huicholes/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estilo de Vida Huicholes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.imer.mx/rmi/el-dato-que-debes-saber-la-judea-cora-de-nayarit/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Judea Cora</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://flamingos.villadelpalmar.mx/blog/destino/cultura-huichol-en-la-riviera-nayarit">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cultura Huichol en la Riviera</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Nayarit" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Nayarit" role="button">
                        <img src="img/mapas/nayarit.jpg" alt="Nayarit" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Nayarit</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- NUEVO LEON -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="NuevoLeon" aria-hidden="true" aria-labelledby="NuevoLeonLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="NuevoLeonLabel">Nuevo Leon - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=URKuW_fYKFk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chicaleros</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=Y84sEvSweOU">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Patrimonio Cultural</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=VaO3XlANJOM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cultura en NL</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=eWfjgFyYvq4">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Virreinato</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=HMvT46DUqaQ">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Nuestra Historia</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#NuevoLeon2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="NuevoLeon2" aria-hidden="true" aria-labelledby="NuevoLeonLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="NuevoLeonLabel2"> Nuevo Leon - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Nuevo_Le%C3%B3n_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Nuevo León</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://komoni.chemisax.com/la-danza-de-los-chicaleros/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Chicaleros</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.periodicodigitalgratis.com/gratis/una-tradicion-desde-galeana-nuevo-leon--%E2%80%9Cla-danza-de-los-viejos-chicaleros%E2%80%9D-con10845">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Danza de los Viejos Chicaleros</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://newsweekespanol.com/2018/08/una-radiografia-de-las-comunidades-indigenas-de-nuevo-leon/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Comunidades Indigenas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#NuevoLeon" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#NuevoLeon" role="button">
                        <img src="img/mapas/nuevoleon.jpg" alt="NuevoLeon" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Nuevo Leon</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- OAXACA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Oaxaca" aria-hidden="true" aria-labelledby="OaxacaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="OaxacaLabel">Oaxaca - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://youtu.be/IK4wVEQv_zs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia - Flor de Piña</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=0TlXmie9078">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cultura Mixteca</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Oaxaca2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Oaxaca2" aria-hidden="true" aria-labelledby="OaxacaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="OaxacaLabel2"> Oaxaca - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Oaxaca">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Oaxaca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://tradicionesdepinotepa.blogspot.com/p/la-danza-de-las-mascaritas.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de las Mascaritas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.somosnegrosdelacosta.org/musica-y-danza/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Música y Danza de la Costa</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://exploraoaxaca.mx/8544/fiestas-y-tradiciones/la-danza-de-los-diablos-expresion-cultural-que-se-expande/ ">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Diablos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.guiaturisticamexico.com/atractivo.php?id_blog=00740 ">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Atractivos Turisticos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.e-oaxaca.mx/2017/01/22/danzas-de-las-mascaritas-y-los-chilolos-legado-europeo-que-pervive/ ">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de las Mascaritas y los Chilolos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.facebook.com/RoloHerreraOficial/videos/1942229909339121/UzpfSTEwMDAwODE2MDA
                                                2NjA1NzpWSzoyMjAxNzMyMTc5ODgzNTQ2/?multi_permalinks=2363615887028507&notif_id=1559102145002898&notif_t=group_activity">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tuxtepecano</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Oaxaca" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Oaxaca" role="button">
                        <img src="img/mapas/oaxaca.jpg" alt="Oaxaca" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Oaxaca</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- PUEBLA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Puebla" aria-hidden="true" aria-labelledby="PueblaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="PueblaLabel">Puebla - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=jIZnI2V_GXk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de la Fundación</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=dzCnd8l66Ec">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Desaparición y Resemantización de la Danza de Acatlaxquis</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=en_pIs9UZEE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Mezcla de Culturas e Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=SNDy2B7ym78">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Coloridos Trajes Regionales</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Puebla2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Puebla2" aria-hidden="true" aria-labelledby="PueblaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="PueblaLabel2"> Puebla - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://emmavazpas.blogspot.com/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Monografía</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.yaonahuac.com.mx/danza-de-los-quetzales/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Quetzales</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Danza_de_los_negritos_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Negritos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://arqueologiamexicana.mx/mexico-antiguo/tigres-tigrillos-leones-y-tecuanes">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tigres, Tigrillos, Leones y Tecuanes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://raicesdelpuebloacatlan.blogspot.com/2010/11/danza-de-tecuanes.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Tecuanes</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.imer.mx/rmi/la-ceremonia-ritual-de-los-voladores-una-herencia-ancestral/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ritual de los Voladores</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.corazondepuebla.com.mx/descubre/santa-maria-tonantzintla/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Santa María Tonantzintla</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.turespacio.com/pueblos-magicos/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblos Mágicos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Puebla" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Puebla" role="button">
                        <img src="img/mapas/puebla.jpg" alt="Puebla" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Puebla</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- QUERETARO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Queretaro" aria-hidden="true" aria-labelledby="QueretaroLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="QueretaroLabel">Queretaro - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=GrbKcHlOvLI">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudades con Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=3OfjxzESWNs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Herencia Cultural de la Muñeca Otomí</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=3qEM9SkEZNs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Concheros de San Francisquito - Parte 1</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=a5vAQmUKCGI">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Concheros de San Francisquito - Parte 2</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Queretaro2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Queretaro2" aria-hidden="true" aria-labelledby="QueretaroLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="QueretaroLabel2"> Queretaro - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Quer%C3%A9taro_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Querétaro </h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://sites.google.com/site/laredanzaudg/historia/culturas/danza-azteca">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Azteca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://www.eluniversalqueretaro.mx/nuestras-historias/14-09-2017/concheros-danzantes-tradicion-para-mostrar-su-fe#imagen-3 ">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Concheros Danzantes</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Queretaro" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Queretaro" role="button">
                        <img src="img/mapas/queretaro.jpg" alt="Queretaro" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Queretaro</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- QUINTANA ROO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="QuintanaRoo" aria-hidden="true" aria-labelledby="QuintanaRooLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="QuintanaRooLabel">Quintana Roo - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=UQKQtf8pacc">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Chicle - Cultura por Jaime Novelo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=WhSYqMZKhxE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Las Mágicas Costumbres y Tradiciones</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=iQ83Dp68l1M">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Exploración Maya - 284</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#QuintanaRoo2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="QuintanaRoo2" aria-hidden="true" aria-labelledby="QuintanaRooLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="QuintanaRooLabel2"> Quintana Roo - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Quintana_Roo_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Quintana Roo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://historiadequintanaroo1-1.blogspot.com/2015/11/danza.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia - Baile Tradicional</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.eluniversal.com.mx/articulo/estados/2016/08/17/mayapax-tradicion-desde-hace-150-anos-en-qroo">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Mayapax - Tradicion de Abuelos Mayas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/pueblos-indigenas-de-quintana-roo.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Turismo Rural - Pueblos Indigenas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://historiaygeografiadequintanaroo.wordpress.com/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia y Geografía de Quintana Roo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://historiadequintanaroo1-1.blogspot.com/2015/11/escudo.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Escudo - Su Significado</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#QuintanaRoo" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#QuintanaRoo" role="button">
                        <img src="img/mapas/quintanaroo.jpg" alt="QuintanaRoo" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Quintana Roo</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- SAN LUIS POTOSI -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="SanLuisPotosi" aria-hidden="true" aria-labelledby="SanLuisPotosiLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SanLuisPotosiLabel">San Luis Potosi - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=8T4miXl5ORo">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudades con Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=8-9CMoSgps8">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Rio Verde - 400 años de Grandeza</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=sM6DSIbmyZM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Pames</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=v92KdiEULFs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza a la Santa Cruz</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#SanLuisPotosi2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="SanLuisPotosi2" aria-hidden="true" aria-labelledby="SanLuisPotosiLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SanLuisPotosiLabel2"> San Luis Potosi - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_San_Luis_Potos%C3%AD_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de San Luis Potosí</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://sic.cultura.gob.mx/ficha.php?table=frpintangible&table_id=345">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Xochitines o Danza de las Flores</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.paratodomexico.com/estados-de-mexico/estado-san-luis-potosi/index.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Descripción del Estado</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://mexicomegadiversoinfo1.blogspot.com/2016/10/musica-una-de-las-cosas-que-no-pueden.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cultura Huasteca</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#SanLuisPotosi" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#SanLuisPotosi" role="button">
                        <img src="img/mapas/sanluispotosi.jpg" alt="SanLuisPotosi" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">San Luis Potosi</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- SINALOA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Sinaloa" aria-hidden="true" aria-labelledby="SinaloaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SinaloaLabel">Sinaloa - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=l44DXippLU8">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Fariseos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=qbRQ1Dr5-lA">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Un Estado con Historia</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=VOxkFUk9Oi0">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Un Estado con Historia - Parte 2</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=xzfDzbUVp9Y">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Musica y Danza Tradicional Yoreme</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Sinaloa2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Sinaloa2" aria-hidden="true" aria-labelledby="SinaloaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SinaloaLabel2"> Sinaloa - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Sinaloa_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Sinaloa</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://tusbuenasnoticias.com/arte-edu-y-cultura/matachines-calles-sinaloa-semana-santa/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Matachines - Camino a Semana Santa</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Sinaloa" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Sinaloa" role="button">
                        <img src="img/mapas/sinaloa.jpg" alt="Sinaloa" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sinaloa</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- SONORA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="Sonora" aria-hidden="true" aria-labelledby="SonoraLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SonoraLabel">Sonora - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=PfKGNVY5tAo">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Desierto de Sonora</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=7eaaFEQ-9QQ">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Opatas - Etnia Casi Extinta</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=QZhSz0cxeDs">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Celebración del Año Nuevo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=Obm1ecSMIxE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Fariseo</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Sonora2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="Sonora2" aria-hidden="true" aria-labelledby="SonoraLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="SonoraLabel2"> Sonora - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Hermosillo_(estado_de_Sonora)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Hermosillo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.debate.com.mx/losmochis/Las-raices-de-sonora-y-sus-etnias--20150715-0113.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Raices de Sonora y sus Etnias</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.mexicodesconocido.com.mx/los-tohono-oodham-el-pueblo-desconocido-de-sonora.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Tohono O´odham</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://arqueologiamexicana.mx/mexico-antiguo/los-seris-el-mar-el-desierto-y-su-sistema-lunar">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Los Seris, el Mar y Sistema Lunar</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#Sonora" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#Sonora" role="button">
                        <img src="img/mapas/sonora.jpg" alt="Sonora" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Sonora</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- TABASCO -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="tabasco" aria-hidden="true" aria-labelledby="tabascoLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tabascoLabel">Tabasco - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=uEybf4hTofE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Tigre</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=yOTmHJI4Bc8">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Zona Arqueológica Olmeca</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=DsUnf1aX6IA">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Entre el Agua y Fuego</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=9AT3mkQ_dq0">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Villahermosa de Antaño</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tabasco2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tabasco2" aria-hidden="true" aria-labelledby="tabascoLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tabascoLabel2">Tabasco - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Tabasco_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Tabasco</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://entretejidos.iconos.edu.mx/thesite/danzas-indigenas-rituales-de-identidad-en-comunidades-chontales-de-tabasco/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danzas Indigenas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://blog.seccionamarilla.com.mx/danza-del-pocho-tenosique-tabasco/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Pochó</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Fiestas_tradicionales_de_Tabasco">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Fiestas tradicionales de Tabasco</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tabasco" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#tabasco" role="button">
                        <img src="img/mapas/tabasco.jpg" alt="tabasco" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tabasco</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- TAMAULIPAS -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="tamaulipas" aria-hidden="true" aria-labelledby="tamaulipasLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tamaulipasLabel">Tamaulipas - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=zeI1vxTuZcc">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cuadro de Danza - Jaumave</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=97gYOKeqG90">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de Abasolo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=YRyjm-B8bfA">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de Tampico - Parte 1</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=Umr20Od_VqM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de Tampico - Parte 2</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=9drbdncU-zM">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Estado de Tamaulipas</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tamaulipas2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tamaulipas2" aria-hidden="true" aria-labelledby="tamaulipasLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tamaulipasLabel2">Tamaulipas - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Tamaulipas_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Tamaulipas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://es.wikipedia.org/wiki/Tamaulipas">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tamaulipas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://amadomexico.com/c-tamaulipas/matamoros-tamaulipas/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Oracion a San Alejo</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tamaulipas" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#tamaulipas" role="button">
                        <img src="img/mapas/tamaulipas.jpg" alt="tamaulipas" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tamaulipas</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- TLAXCALA -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="tlaxcala" aria-hidden="true" aria-labelledby="tlaxcalaLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tlaxcalaLabel">Tlaxcala - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=2dRDrv6lAgY">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tlaxcaltecas y Españoles</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=EUmPAtcF7Yk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Joyas del Patrimonio de Tlaxcala</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=sT_WGMxLIlE">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cedula de Fundación de Tlaxcala</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=BZk2DdHx2DA">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cacaxtla y Xochitécatl</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=jP9wlm0tDhk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Basílica de Ocotlán</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tlaxcala2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tlaxcala2" aria-hidden="true" aria-labelledby="tlaxcalaLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="tlaxcalaLabel2">Tlaxcala - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://rei.iteso.mx/bitstream/handle/11117/2494/tesis-el-performance-de-los-colorados-como-forma-inmc3b3vil-de-una-tradicic3b3n-dic-2013.pdf?sequence=2">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Carnaval de Tlaxcala como forma (in)móvil de una Tradición</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Tlaxcala_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Tlaxcala</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href=" http://rcci.net/globalizacion/2007/fg696.htm">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Simbolos del Carnaval</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://mascarasmexicanas.wordpress.com/tag/catrines/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Carnaval de Tlaxcala</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://es.calameo.com/read/002026348826d70b75c8b ">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Cuchillos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://yosoytr.blogspot.com/2018/04/pueblos-indigenas-de-tlaxcala.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Pueblos Indigenas de Tlaxcala</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#tlaxcala" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#tlaxcala" role="button">
                        <img src="img/mapas/tlaxcala.jpg" alt="tlaxcala" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Tlaxcala</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- VERACRUZ -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="veracruz" aria-hidden="true" aria-labelledby="veracruzLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="veracruzLabel">Veracruz - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#veracruz2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="veracruz2" aria-hidden="true" aria-labelledby="veracruzLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="veracruzLabel2">Veracruz - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Veracruz_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Veracruz</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://masdemx.com/2015/12/el-son-jarocho-idilicas-historias-destinadas-a-ser-cantadas/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Son Jarocho</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://masdemx.com/2018/10/mexico-veracruz-tradiciones-extranas-curiosas-danzas-payasos-fotos/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Veracruzana </h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.academia.edu/3322060/La_danza_de_Los_viejos_._Una_representaci%C3%B3n_de_la_muerte_en_Tempoal_Veracruz">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de los Viejos</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://arqueologiamexicana.mx/mexico-antiguo/el-volador-datos-historicos-y-simbolismo-de-la-danza">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">El Volador</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#veracruz" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#veracruz" role="button">
                        <img src="img/mapas/veracruz.jpg" alt="veracruz" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Veracruz</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- YUCATAN -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="yucatan" aria-hidden="true" aria-labelledby="yucatanLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="yucatanLabel">Yucatan - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=FtvYAbGWl9g">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza del Pavo</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=FNxb9AsCXLk">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de Yucatán</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=ELn_BcBXdXc">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Peto Yucatán</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#yucatan2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="yucatan2" aria-hidden="true" aria-labelledby="yucatanLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="yucatanLabel2">Yucatán - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Yucat%C3%A1n_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Yucatán</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://blog.seccionamarilla.com.mx/vestimenta-tradicional-de-las-mujeres-mayas-en-yucatan/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Vestimenta Tradicional de Mujeres Mayas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://viajes.nationalgeographic.com.es/a/chichen-itza-corazon-imperio-maya_11202">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Chichen Itzá</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.facebook.com/meridafotografiahistorica/videos/2174716802843881/UzpfSTEwMDAwODE2MDA2NjA1NzpWSzoyMjQ0ODkyMjg1NTY3NTM1/?multi_permalinks=2363615887028507&notif_id=1559102145002898&notif_t=group_activity">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Jarana de Yucatán</h3>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#yucatan" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#yucatan" role="button">
                        <img src="img/mapas/yucatan.jpg" alt="yucatan" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Yucatán</h3>
                    </div>
                </div>
                <!-- =====================================  -->
                <!-- ZACATECAS -->
                <!-- =====================================  -->
                <div class="col-lg-4 col-md-6 col-sm-1">
                    <div class="modal fade" id="zacatecas" aria-hidden="true" aria-labelledby="zacatecasLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="zacatecasLabel">Zacatecas - Canales</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=aBr0xwB_xPQ">
                                                <img src="img/iconos/youtube.png" alt="Logotipo Youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Ciudad de Zacatecas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=_2SqHqwZm2g">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Quemada - Documental</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=3-jbaiyf-T0">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Historia de Zacatecas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://www.youtube.com/watch?v=l9CZYnrA0i4">
                                                <img src="img/iconos/youtube.png" alt="Logotipo youtube" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">La Morisma de Bracho</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#zacatecas2" data-bs-toggle="modal">Paginas
                                        Relacionadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="zacatecas2" aria-hidden="true" aria-labelledby="zacatecasLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ">
                                <div class="modal-header fondo-publicaciones">
                                    <h1 class="modal-title fs-5 text-dark" id="zacatecasLabel2">Zacatecas - Paginas
                                        Relacionadas
                                    </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col">
                                            <a href="https://www.ecured.cu/Estado_de_Zacatecas_(M%C3%A9xico)">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Estado de Zacatecas</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://cronicasdejalpa.blogspot.com/2017/08/los-caxcanes-las-huellas-del-hombre.html">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Cronicas de Jalpa</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="https://fototecavillaguadalupe.wordpress.com/danza-matlachines/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza Matlachin</h3>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <a href="http://ljz.mx/2015/06/10/danza-de-caballitos-en-zacatecas/">
                                                <img src="img/iconos/google.png" alt="Logotipo google" width="70" height="70">
                                            </a>
                                            <div>
                                                <h3 class="text-center fs-5 mt-4 px-4 pb-1">Danza de Caballitos</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn text-dark fondo-publicaciones" data-bs-target="#zacatecas" data-bs-toggle="modal">Regresa
                                        a
                                        Videos</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-bs-toggle="modal" href="#zacatecas" role="button">
                        <img src="img/mapas/zacatecas.jpg" alt="zacatecas" width="280" height="180">
                    </a>
                    <div>
                        <h3 class="text-center fs-5 mt-4 px-4 pb-1">Zacatecas</h3>
                    </div>
                </div>
            </div>
            </div>
        </seccion>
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
        <section class="barraCol-footer fondo-publicaciones">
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