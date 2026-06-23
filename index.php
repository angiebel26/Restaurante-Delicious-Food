<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Página de Bienvenida</title>
<link rel="stylesheet" type="text/css" href="css/index.css">

<style>
  .main-section {
    text-align: center;
  }

  .hero-home-page h1 {
    color: #23A62D; /* Puedes cambiar a "green" para verde */
    font-size: 50px; /* Tamaño de la fuente aumentado */
  }
  
</style>
</head>
<body>


</div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

<main class="main-section">
    <section class="hero-home-page">
        <div class="wrap-hero-home-page">
            <h1>Bienvenidos</h1>
            <p>Estimado cliente en nuestro restaurante DELICIOUS FOOD, podrá disfrutar de cada uno de
                nuestros servicios online. Nuestro compromiso es brindarles la mejor experiencia culinaria. Cada uno de los trabajadores y empleados tiene como deber atender
                bien a cada cliente que acceda a nuestros servicios. Puedes hacer sus pedidos seleccionando cada productos que se encuentra en nuestra pagina, las entregas son de forma inmediata hasta su lugar de domicilios, trabajo o donde quiera que este, porque para nosotros es valioso el tiempo de ustedes a la hora de esperar, como
                el de nosotros tambien.</p>
        </div>
    </section>
</main>

</body>
</html>


<?php 
include_once 'config/Database.php';
include_once 'class/Customer.php';
include_once 'class/Food.php';

$database = new Database();
$db = $database->getConnection();

$customer = new Customer($db);
$food = new Food($db);

if(!$customer->loggedIn()) {  
    header("Location: login.php");  
}
include('inc/header.php');
?>
<style>
    .food-img-holder{
        width:100%;
        height:25;
    }
    .food-img-holder>img{
        width:100%;
        height:100%;
        object-fit:cover;
        object-position:center center;
    }
</style>
<link rel="stylesheet" type = "text/css" href ="css/foods.css">
<?php include('inc/container.php');?>
<div class="content">
    <div class="container-fluid">        
        <div class='row'>        
        <?php include('top_menu.php'); ?> 
        </div>
            <div class='row my-3'>
            <?php 
            $result = $food->itemsList();
            $count=0;
            while ($item = $result->fetch_assoc()) { 
            if ($count == 0) {
                echo "<div class='row'>";
            }
            ?>  

<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mb-3 food-item">
					<form method="post" action="cart.php?action=add&id=<?php echo $item["id"]; ?>">
						<input type="hidden" name="item_name" value="<?php echo $item["name"]; ?>">
						<input type="hidden" name="item_price" value="<?php echo $item["price"]; ?>">
						<input type="hidden" name="item_id" value="<?php echo $item["id"]; ?>">
						<div class="card rounded-0" align="center";>
							<div class="food-img-holder position-relative overflow-hidden">
							<img src="<?php echo $item["images"]; ?>" class="img-top">
							</div>
							<div class="card-body">
								<div class="lh-1">
									<div class="card-title fw-bold h5 mb-0"><?php echo $item["name"]; ?></div>
									<div class="card-description text-muted"><small><?php echo $item["description"]; ?></small></div>
									<div><small class="card-description text-success h6 mb-0">$ <?php echo $item["price"]; ?>/-</small></div>
									<div class="d-grid">
									<div class="input-group input-sm">
										<span class="input-group-text rounded-0">Cantidad</span>
										<input type="number" class="form-control rounded-0 text-center" id="quantity" name="quantity" value="1" required="required">
									</div>
									<input type="submit" name="add" style="margin-top:5px;" class="btn btn-primary btn-sm rounded-0" value="Agregar Carrito">
									</div>
								</div>
							</div>
							
						</div>
					</form>    
				</div>

			<?php 
			$count++;
			if($count==4)
			{
			  echo "</div>";
			  $count=0;
			}
			} 
			?>
			</div>
		   
    </div>        
		
<!-- Tarjetas de comida -->

<section class="wrap section">
    <div class="wrap-title-section">
    <h2 style="color: white;">Tarjetas de Comida</h2>
    </div>
    <div class="column-4 columns">
        <div style="background:url(imagenes/Pizza.png)center;background-size: cover;" class="tarjeta-rest">
            <div class="wrap-text_tarjeta-rest">
                <h3>EXQUISITA PIZZA MIXTA</h3>
                <p>Contiene carne, pollo, maíz y queso; se las recomiendo.</p>
                <div class="cta-wrap_tarjeta-rest">
                    
                </div>
            </div>
        </div>
        <div style="background:url(imagenes/Hamburguesa.png)center;background-size: cover;" class="tarjeta-rest">
            <div class="wrap-text_tarjeta-rest">
                <h3>DELICIOSA HAMBURGUESA</h3>
                <p>Rellena de carne, tomate, cebolla cabezona, lechuga y salsas "rosada, tomate, mayonesa" muy rica.</p>
                <div class="cta-wrap_tarjeta-rest">
                   
                </div>
            </div>
        </div>
        <div style="background:url(imagenes/Nuggets\ de\ pollo.jpg)center;background-size: cover;" class="tarjeta-rest">
            <div class="wrap-text_tarjeta-rest">
                <h3>NUGGETS DE POLLO</h3>
                <p>Es compuesto de una carne de pollo picada (se le agrega a veces cartílago, venas, grasas, nervios de pollo; todo esto triturado; y finalmente en la parte exterior horneados con harina de trigo.</p>
                <div class="cta-wrap_tarjeta-rest">
                    </div>
                 
                </div>
            </div>
        </div>
        <div style="background:url(imagenes/Carne\ a\ la\ plancha.jpg)center;background-size: cover;" class="tarjeta-rest">
            <div class="wrap-text_tarjeta-rest">
                <h3>CARNE A LA PLANCHA</h3>
                <p>Acompañada de papa a la francesa,porcion de arroz y ensalada.</p>
                <div class="cta-wrap_tarjeta-rest">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Restaurante -->
<section class="wrap section">
    <div class="wrap-title-section">
    <h2 style="color: white;">Menú Restaurante</h2>
    </div>
    <div class="column-3 columns">
        <div style="background: url(imagenes/maderamarron.jpg) center;background-size: cover;" class="menu-restaurante">
            <h3>Menú</h3>
            <hr>
            <h4>Platos Fuertes</h4>
            <p>Corrientazo.</p>
            <p>Pollo al limón con arroz de coliflor.</p>
            <p>Salteado de brócoli y carne.</p>
            <p>Ensalada de atún con papa y jitomate cherry.</p>
            <br>
          
        </div>
        <div style="background: url(imagenes/maderamarron.jpg) center;background-size: cover;" class="menu-restaurante">
            <h3>Comida rapidas</h3>
            <hr>
            <h4>Primeros Platos</h4>
            <p>Hamburguesas.</p>
            <p>Salchipapas.</p>
            <p>Hot dogs.</p>
            <p>Pizzas.</p>
            <br>
           
        </div>
        <div style="background: url(imagenes/maderamarron.jpg) center;background-size: cover;" class="menu-restaurante">
            <h3>Bebidas refrescantes</h3>
            <hr>
            <h4>Naturales</h4>
            <p>Limonada.</p>
            <p>Te helado.</p>
            <p>Cafe frappe.</p>
            <p>Horchata.</p>
            <br>
           
        </div>
    </div>
</section>

<!-- Galería de imágenes -->
<section class="section">
    <div class="wrap-title-section">
    <h2 style="color: white;">Galeria de Imagenes</h2>
    </div>
    <div class="column-4 galeria-platos">
        <div class="imagen-galeria">
            <img src="imagenes/pollo al limon.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/carne-brocoli-salteados-cv_1200.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/ensalada_de_atun_con_papa_y_jitomate_cherry.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/tacos.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/corrientazo 2.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/Hamburguesa.png" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/Salchipapa.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/pollo grille.jpeg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/burritos.jpeg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/Corrientazo.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/Vino.jpg" alt="">
        </div>
        <div class="imagen-galeria">
            <img src="imagenes/salmon 2.jpeg" alt="">
        </div>

    </div>
</section>

<!-- Articulos de Blog  -->
<section class="section">
    <div class="wrap-title-section">
    <h2 style="color: white;">Articulos del Blog</h2>
    </div>
    <div class="card-wrap">
        <article class="card">
            <header class="header-card">
                <img src="imagenes/chicharron de pirarucu.jpeg" alt="">
            </header>
            <footer class="footer-card">
                <div class="categoria-card">
                    <span>Pescado</span>
                </div>
                <div class="texto-card">
                    <h3>CHICHARRON DE PIRARUCU.</h3>
                    <p>El chicharrón de Pirarucú es una receta tradicional de la selva colombiana. Se trata de un chicharrón con un pescado de agua dulce muy grande. El mismo se sirve con diferentes salsas, en especial salsa de mango y ha sido una herencia indígena con exquisito sabor.</p>
                </div>
                <div class="perfil-card">
                    <div class="img-perfil-card">
                        <img src="imagenes/ricardo.png" alt="">
                    </div>
                    <div class="text-perfil-card">
                        <span>Ricardo Huani Ramos</span>
                        <span>27/01/2024</span>
                    </div>
                </div>
            </footer>
        </article>
        <article class="card">
            <header class="header-card">
                <img src="imagenes/Carne Llanera.jpg" alt="">
            </header>
            <footer class="footer-card">
                <div class="categoria-card">
                    <span>Carne</span>
                </div>
                <div class="texto-card">
                    <h3>CARNE A LA LLANERA.</h3>
                    <p>A este plato también se le conoce como Mamona o Ternera a la Llanera, esto se debe a que se utiliza carne de ternera, a la cual se le sacrifica cuando todavía mama de la vaca.</p>
                </div>
                <div class="perfil-card">
                    <div class="img-perfil-card">
                        <img src="imagenes/celeste.jpg" alt="">
                    </div>
                    <div class="text-perfil-card">
                        <span>Yeimi Celeste LLanos</span>
                        <span>27/01/2024</span>
                    </div>
                </div>
            </footer>
        </article>
        <article class="card">
            <header class="header-card">
                <img src="imagenes/ajiaco.jpeg" alt="">
            </header>
            <footer class="footer-card">
                <div class="categoria-card">
                    <span>Sopa</span>
                </div>
                <div class="texto-card">
                    <h3>AJIACO.</h3>
                    <p>Sopa de pollo, papa y maíz, que se acompaña con crema de leche, alcaparras y aguacate.</p>
                </div>
                <div class="perfil-card">
                    <div class="img-perfil-card">
                        <img src="imagenes/angie.jpg" alt="">
                    </div>
                    <div class="text-perfil-card">
                        <span>Angie Beltral</span>
                        <span>27/01/2024</span>
                    </div>
                </div>
            </footer>
        </article>
    </div>
</section>

<footer class="footer">
    <div class="wrap-footer">
        <div class="text-element-footer element-footer">
        <div style="color: white;">
    <h3>Restaurante</h3>
    <p>¡Bienvenido a nuestro encantador restaurante! Estamos emocionados de ofrecerte una experiencia culinaria única y servicios excepcionales. Aquí te presentamos algunos de los servicios que hacen que nuestra propuesta gastronómica sea inigualable: Delicioso Menú: Nuestro talentoso equipo de chefs ha creado un menú diverso y exquisito, lleno de sabores frescos y emocionantes. Desde platos clásicos hasta creaciones innovadoras, estamos seguros de que encontrarás algo que satisfaga tus gustos más exigentes. A través de nuestra plataforma en línea, puedes realizar pedidos desde la comodidad de tu hogar o lugar de trabajo. Explora nuestro menú, personaliza tus opciones y realiza el pedido con facilidad para disfrutar de la misma calidad de alimentos que ofrecemos en el restaurante.</p>
</div>

  <div class="info">
  <div style="color: white;">
    <h2>Información del Restaurante</h2>
    <ul>
        <li>Nombre: Restaurante Delicious Food</li>
        <li>Dirección: Colombia</li>
        <li>Teléfono: (+57)318 614 8713</li>
        <li>Correo Electrónico: restauranteDF@gmail.com</li>
        <li>Página Web: <a href="http://localhost/login.register/assets/login.register/bienvenida.php">http://localhost/login.register/assets/login.register/bienvenida.php</a></li>
        <li>Horario de Atención: Lunes a Domingo, 9:00 am - 10:00 pm</li>
    </ul>
</div>

        <div class="rrss-element-footer element-footer">
        <h5 style="color: white;">Redes Sociales</h5>

            <ul>
                <li><a href="/">
                        <img src="data:image/svg+xml;base64,PHN2ZyB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJtNTEyIDc1djM2MmMwIDQxLjM5ODQzOC0zMy42MDE1NjIgNzUtNzUgNzVoLTEyMWwtMzAtMzBoLTMwbC0zMCAzMGgtMTUxYy00MS4zOTg0MzggMC03NS0zMy42MDE1NjItNzUtNzV2LTM2MmMwLTQxLjM5ODQzOCAzMy42MDE1NjItNzUgNzUtNzVoMzYyYzQxLjM5ODQzOCAwIDc1IDMzLjYwMTU2MiA3NSA3NXptMCAwIiBmaWxsPSIjNzk4NGViIi8+PHBhdGggZD0ibTUxMiA3NXYzNjJjMCA0MS4zOTg0MzgtMzMuNjAxNTYyIDc1LTc1IDc1aC0xMjFsLTMwLTMwaC0xNXYtNDgyaDE2NmM0MS4zOTg0MzggMCA3NSAzMy42MDE1NjIgNzUgNzV6bTAgMCIgZmlsbD0iIzQ2NjFkMSIvPjxwYXRoIGQ9Im0zMTYgMTgwdjYwaDkwbC0xNSA5MGgtNzV2MTgyaC05MHYtMTgyaC02MHYtOTBoNjB2LTYwYzAtMzMuMzAwNzgxIDE4LjMwMDc4MS02Mi40MDIzNDQgNDUtNzggMTMuMTk5MjE5LTcuNSAyOC44MDA3ODEtMTIgNDUtMTJoOTB2OTB6bTAgMCIgZmlsbD0iI2VjZWNmMSIvPjxwYXRoIGQ9Im0zMTYgMTgwdjYwaDkwbC0xNSA5MGgtNzV2MTgyaC00NXYtNDEwYzEzLjE5OTIxOS03LjUgMjguODAwNzgxLTEyIDQ1LTEyaDkwdjkwem0wIDAiIGZpbGw9IiNlMmUyZTciLz48L3N2Zz4=" alt="icono redes sociales">
                    </a></li>
                <li><a href="">
                        <img src="data:image/svg+xml;base64,PHN2ZyB2aWV3Qm94PSIwIC0zMSA1MTIgNTEyIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxwYXRoIGQ9Im0yMTEgMjcwLTQwLjkxNzk2OSA0My42NzU3ODEgMTAuOTE3OTY5IDc2LjMyNDIxOSAxMjAtOTB6bTAgMCIgZmlsbD0iIzAwYzBmMSIvPjxwYXRoIGQ9Im0wIDE4MCAxMjEgNjAgOTAgMzAgMjEwIDE4MCA5MS00NTB6bTAgMCIgZmlsbD0iIzc2ZTJmOCIvPjxwYXRoIGQ9Im0xMjEgMjQwIDYwIDE1MCAzMC0xMjAgMjEwLTE4MHptMCAwIiBmaWxsPSIjMjVkOWY4Ii8+PC9zdmc+" alt="icono redes sociales">
                    </a></li>
                <li><a href="">
                        <img src="data:image/svg+xml;base64,PHN2ZyB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJtMjU2IDBjLTE0MC42OTkyMTkgMC0yNTYgMTE1LjMwMDc4MS0yNTYgMjU2IDAgNDYuNSAxMi41OTc2NTYgOTEuNSAzNi4zMDA3ODEgMTMxLjEwMTU2MmwtMzYuMzAwNzgxIDEyNC44OTg0MzggMTI0Ljg5ODQzOC0zNi4zMDA3ODFjMzkuNjAxNTYyIDIzLjY5OTIxOSA4NC42MDE1NjIgMzYuMzAwNzgxIDEzMS4xMDE1NjIgMzYuMzAwNzgxIDE0MC42OTkyMTkgMCAyNTYtMTE1LjMwMDc4MSAyNTYtMjU2cy0xMTUuMzAwNzgxLTI1Ni0yNTYtMjU2em0wIDAiIGZpbGw9IiMwMGRkN2IiLz48cGF0aCBkPSJtNTEyIDI1NmMwIDE0MC42OTkyMTktMTE1LjMwMDc4MSAyNTYtMjU2IDI1NnYtNTEyYzE0MC42OTkyMTkgMCAyNTYgMTE1LjMwMDc4MSAyNTYgMjU2em0wIDAiIGZpbGw9IiMwMGNjNzEiLz48cGF0aCBkPSJtNDE3LjE5OTIxOSAzNjQuMzAwNzgxLTEyIDExLjY5OTIxOWMtMTYuODAwNzgxIDE2LjgwMDc4MS01NS44MDA3ODEgMTUuNTk3NjU2LTgwLjY5OTIxOSAxMC44MDA3ODEtMjIuMTk5MjE5LTQuMTk5MjE5LTQ2LTE0LjEwMTU2Mi02OC41LTI3LjkwMjM0My02MS4xOTkyMTktMzcuMTk5MjE5LTExNi42OTkyMTktMTAzLjE5OTIxOS0xMzAuMTk5MjE5LTE2Mi41OTc2NTctOS4zMDA3ODEtNDAuMjAzMTI1LTQuMTk5MjE5LTc1IDktODguNWwxMi0xMmM2LjYwMTU2My02LjMwMDc4MSAxNy4wOTc2NTctNi4zMDA3ODEgMjMuNjk5MjE5IDBsNDcuNjk5MjE5IDQ3LjY5OTIxOWMzLjMwMDc4MSAzLjMwMDc4MSA1LjEwMTU2MiA3LjUgNS4xMDE1NjIgMTJzLTEuODAwNzgxIDguNjk5MjE5LTUuMTAxNTYyIDEybC0xMiAxMS42OTkyMTljLTEyLjg5ODQzOCAxMy4xOTkyMTktMTIuODk4NDM4IDM0LjUgMCA0Ny42OTkyMTlsNDkuODAwNzgxIDQ4LjkwMjM0MyAyOS4wOTc2NTYgMjguODAwNzgxYzEzLjIwMzEyNSAxMy4xOTkyMTkgMzUuNTAzOTA2IDEzLjE5OTIxOSA0OC43MDMxMjUgMGwxMS42OTkyMTktMTIuMDAzOTA2YzYuMzAwNzgxLTYgMTcuNjk5MjE5LTYgMjQgMGw0Ny42OTkyMTkgNDcuNzAzMTI1YzYuMzAwNzgxIDYuNTk3NjU3IDYuNjAxNTYyIDE3LjA5NzY1NyAwIDI0em0wIDAiIGZpbGw9IiNlY2VjZjEiLz48cGF0aCBkPSJtNDE3LjE5OTIxOSAzNjQuMzAwNzgxLTEyIDExLjY5OTIxOWMtMTYuODAwNzgxIDE2LjgwMDc4MS01NS44MDA3ODEgMTUuNTk3NjU2LTgwLjY5OTIxOSAxMC44MDA3ODEtMjIuMTk5MjE5LTQuMTk5MjE5LTQ2LTE0LjEwMTU2Mi02OC41LTI3LjkwMjM0M3YtODMuMDk3NjU3bDI5LjA5NzY1NiAyOC44MDA3ODFjMTMuMjAzMTI1IDEzLjE5OTIxOSAzNS41MDM5MDYgMTMuMTk5MjE5IDQ4LjcwMzEyNSAwbDExLjY5OTIxOS0xMi4wMDM5MDZjNi4zMDA3ODEtNiAxNy42OTkyMTktNiAyNCAwbDQ3LjY5OTIxOSA0Ny43MDMxMjVjNi4zMDA3ODEgNi41OTc2NTcgNi42MDE1NjIgMTcuMDk3NjU3IDAgMjR6bTAgMCIgZmlsbD0iI2UyZTJlNyIvPjwvc3ZnPg==" alt="icono redes sociales">
                    </a></li>
            </ul>
        </div>
    </div>
    <div class="footer-creds">
        <div class="copy-creds">
            <p>©2022 · Todos los derechos reservados.</p>
        </div>
        <div class="legal-creds">
            <ul>
                <li><a href="">Política de Privacidad</a></li>
                <li><a href="">Plítica de Cookies</a></li>
                <li><a href="">Aviso Legal</a></li>
            </ul>

       
            
</footer>
<footer>
<p style="color: white; text-align: center;">Angie Beltran, Yeimi Moreno y Ricardo Huani <br>Ficha: 2547401<br>Análisis y Desarrollo de Software</p>

</footer>
</body>


