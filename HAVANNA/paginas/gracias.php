<?php
include_once("../componentes/header.php");
?>
 <main>
      <div class="gracias">
       <?php
       $nombre;
       $mail;
       //nombre

       if(isset($_POST['nombre'])){
        $nombre=htmlspecialchars($_POST['nombre']);
        print "<h2>¡Gracias por tu compra <strong>$nombre</strong>😁!</h2>";
       }
       
       //mail
       if(isset($_POST['mail'])){
        $mail=htmlspecialchars($_POST['mail']);
        print "<p style='text-align:center; color:brown;font-size:24px;'>
        Tu pedido está siendo procesado🛒</p>
        <p style='text-align:center; color:brown;font-size:20px;'>
        Te enviaremos un correo con los detalles de tu pedido por gmail: $mail.</p>";
       }
      ?>
<figure>
    <img src="../img/envio.png" alt="camion en proceso" 
    style='display:block; margin:0 auto;'>
  </figure>
  
  <?php

       $direccion;
      
       if(isset($_POST['direccion'])){
        $direccion=htmlspecialchars($_POST['direccion']);
        print "<p style='text-align:center; color:brown; font-size:20px;'>
        Se mandará a la dirección $direccion.</p>";
       }
       print"<h2>Comprobante de pago: </h2>";

       // enviar archivo

      if(isset($_FILES['archivo'])){
            // var_dump($_FILES['archivo']);
    $nombre = time().".jpg";     
    $temporal = $_FILES['archivo']['tmp_name']; 

    move_uploaded_file($temporal,"../comprobante/$nombre");

    print "<figure>
            <img src=../comprobante/$nombre alt=$nombre style='max-width:400px; display:block; margin:0 auto;'>
            </figure>";
      }
            print "<p style='text-align:center; color:red; font-size:20px;'>Cualquier incoveniente o error no  dudes en consultar
            al 08800-666-1371 o por Gmail a havanna@gmail.com </p>"
?>
 </div>
    </main>

<?php
include_once("../componentes/footer.php");
?>