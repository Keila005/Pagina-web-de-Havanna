<?php
include_once("../componentes/header.php");
?>
 <main>
       <section class="banner">
        <img src="../img/historia2.jpg" alt="">
       </section>
       <section>
        <h2>Nosotros</h2>
        <p class="texto">
            Havanna es una cadena de cafeterías especializadas en alfajores y chocolates, de producción propia y artesanal, cuya experiencia de marca se vive en sus exclusivos locales.<br>Considerada una marca emblema argentina, ocupa un lugar de privilegio en el sentimiento de todo un país. <br>En la actualidad cuenta con casi 500 sucursales distribuidas en el mundo, estando presente en más de 12 paises.
    </p>
       </section>
       <section id="historia">
        <hr>
    <h2>Historia</h2>
    <!-- Carrusel -->
        <div id="carouselExampleFade" class="carousel slide carousel-fade carrusel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../img/linea1.png" class="d-block w-100" alt="su historia desde 1947">
    </div>
    <div class="carousel-item">
      <img src="../img/linea2.png" class="d-block w-100" alt="su historia desde 1995 a 2003">
    </div>
    <div class="carousel-item">
      <img src="../img/linea3.png" class="d-block w-100" alt="su historia desde 2005 a 2012">
    </div>
     <div class="carousel-item">
      <img src="../img/linea4.png" class="d-block w-100" alt="su historia desde 2017 hasta hoy">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div><!-- fin del carrusel -->
<hr>
       </section>
       <section class="partesII">
        <article>
            <h3>Visión</h3>
            <div class="comparacion">
                <p>
                    Queremos ser una compañía argentina con alcance global, reconocida por sus alfajores y chocolates, y excelencia en el servicio de atención de nuestros Locales.
                </p>
            </div>
        </article>
        <article>
            <h3>Misión</h3>
            <div class="comparacion">
                <p>
                    Elaborar todos nuestros productos y servicios con altos estándares de calidad, manteniendo su origen artesanal.<br>Queremos trasmitir la Experiencia Havanna a través de nuestro estilo de atención: calidez, servicio y pasión.
                </p>
            </div>
        </article>
       </section>
       <section class="telefono">
        <h3>Teléfono de Contacto</h3>
        <p>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
</svg> 08800-666-1371</p>
       </section>
    </main>

<?php
include_once("../componentes/footer.php");
?>