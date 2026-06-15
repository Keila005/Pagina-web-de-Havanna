<?php
include_once("../componentes/header.php");
?>
<main class="fondo-pedido">
    <section class="banner">
        <img src="../img/picante.png" alt="havanna picante">
    </section>  

    <div class="fondo-formulario"> 
        <p class="tituloh2">¡Hace tu Pedido!</p>
        <p class="explicacion">Ordená tu alfajor favorito y elegí cómo querés recibirlo: rápido y seguro.</p>
   
        <form action="gracias.php" method="post" enctype="multipart/form-data"> 
            <section class="partesII">
                <article>
                    <div>
                        <label class="form_titulo" for="nombre">Nombre y apellido:</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </div>
                    <div>
                        <label class="form_titulo" for="mail">Gmail:</label>
                        <input type="email" id="mail" name="mail" required>
                    </div>
                    <fieldset class="elegir">
                        <legend>Elegí tus productos:</legend>
                        <div>
                            <input type="checkbox" name="producto[]" value="alfajor_cacao">
                            <label for="cacao">Alfajor Cacao Puro</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="alfajor_nuez">
                            <label for="nuez"> Alfajor de Nuez</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="alfajor_vegano">
                            <label for="vegano">Alfajor Vegano</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="alfajor_mixto">
                            <label for="mixto_alfajor">Alfajor Mixto</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="havannets_chocolate">
                            <label for="havannets_chocolate">Havannets de chocolate</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="havannets_blanco">
                            <label for="havannets_blanco">Havannets de chocolate blanco</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="coronita">
                            <label for="coronitas">Coronitas</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="tabletas">
                            <label for="tabletas">Tabletas</label>
                        </div>
                        <div>
                            <input type="checkbox" name="producto[]" value="trufas">
                            <label for="trufas">Trufas</label>
                        </div>
                    </fieldset>
                </article>

                <article class="img-formulario">
                    <figure>
                        <img src="../img/dibujo.png" alt="productos de havanna">
                    </figure>
                </article>
            </section> 
            <hr class="separacion">
            <section class="envios">
                <p class="titulo3">Dirección de envío: 🛻</p>
                <div>
                  <label class="form_titulo" for="direccion">Dirección:</label>
                        <input type="text" id="direccion" name="direccion" required>  
                </div>
                <div>
                  <label class="form_titulo" for="direccion2">Segunda dirección:(Opcional)</label>
                        <input type="text" id="direccion2" name="direccion2">  
                </div>

              <div class="col-md-5 mb-3">
                <label class="form_titulo" for="ciudad">Ciudad</label>
                <select class="custom-select d-block w-100" id="ciudad" required>
                  <option>Selecciona...</option>
                  <option>Quilmes</option>
                  <option>Avellaneda</option>
                  <option>La Plata</option>
                  <option>Belgrano</option>
                </select>
            </div>
            <div>
                <label class="form_titulo" for="comentar">Comentar o preguntar algo...</label>
                <textarea name="comentar" id="comentar"></textarea>
            </div>
            <div>
                <label class="form_titulo" for="archivo">Mandar comprobante:</label>
                <input type="file" name="archivo" id="archivo" required>
            </div>
            <div>
                <input class="btn-enviar" type="submit">
            </div>
            </section>
        </form> 
    </div><!-- fin del fondo formulario -->
</main>
<?php
include_once("../componentes/footer.php");
?>
