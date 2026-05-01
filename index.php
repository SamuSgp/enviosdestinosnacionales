<?php
  require "config/Env.php";
  //SUMAR UNA VISITA
  date_default_timezone_set ("America/Bogota");  
  $DIA = date("d");
  $MES = date("m");
  $ANO = date("Y");
  $sql = $conexion->query("INSERT INTO visitas (DIA, MES, ANO) VALUES ('$DIA','$MES','$ANO')");
    $sql = $conexion->query("SELECT * FROM pagina");
      while($paginaweb=$sql->fetch_object()){
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envíos Destinos Nacionales</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/x-icon" href="img/Logos/Logo1.png">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-light header fixed-top">
        <div class="container">
          <a class="navbar-brand" href="#"><img src="img/logo.png" alt=""></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link" href="#">Inicio</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#about">Nosotros</a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="#services">Valores</a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="#portfolio">Servicios</a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="#team">Telefono</a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="#contact">Contactanos</a>
              </li> 
              <li class="nav-item">
                <a class="nav-link activo" href="IniciarSesion">Iniciar sesión</a>
              </li>        
            </ul>
          </div>
        </div>
      </nav>
         
         
         
         <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="upload/<?= $paginaweb->FOTO1 ?>" class="d-block w-100" alt="...">
            <div class="carousel-caption">
              <h5><?= $paginaweb->TITULO1 ?></h5>
              <p><?= $paginaweb->PARRAFO1 ?></p>
              <p><a href="#contact" class="btn botones mt-3">Mas información</a></p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="upload/<?= $paginaweb->FOTO2 ?>"  class="d-block w-100" alt="...">
            <div class="carousel-caption">
              <h5><?= $paginaweb->TITULO2 ?></h5>
              <p><?= $paginaweb->PARRAFO2 ?></p>
              <p><a href="#contact" class="btn botones mt-3">Mas información</a></p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="upload/<?= $paginaweb->FOTO3 ?>"  class="d-block w-100" alt="...">
            <div class="carousel-caption">
            <h5><?= $paginaweb->TITULO3 ?></h5>
            <p><?= $paginaweb->PARRAFO3 ?></p>
            <p><a href="#contact" class="btn botones mt-3">Mas información</a></p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
      <div class="carta-calculadora">
        <label class="boton">
            <input type="checkbox" id="enviosButton" value="1" id="checkbox1"><i class='bx bxs-truck'></i> Envios
        </label>
        <label class="boton">
            <input type="checkbox" id="pasajesButton" value="2" ><i class='bx bxs-bus'></i> Pasajes
        </label>       
        <div id="contenido1">
            <form action="calculadora.php" method="POST">
                <div class="select-container">
                    <select id="origen" placeholder="Origen" class="form-select" name="Origen">
                        <option value="0">Seleccione ciudad de origen</option>
                        <?php
                          $sql = $conexion->query("SELECT * FROM ciudades WHERE Origen = '1' AND Estado = '1'");
                          while($cuidadeso=$sql->fetch_object()){
                        ?>
                          <option value="<?= $cuidadeso->Nombre ?>"><?= $cuidadeso->Nombre ?></option>
                        <?php
                          }
                        ?>                        
                    </select>
                    <select id="destino" placeholder="Destino" class="form-select" name="Destino">
                        <option value="0">Seleccione ciudad de destino</option>
                        <?php
                          $sql = $conexion->query("SELECT * FROM ciudades WHERE Destino = '1' AND Estado = '1'");
                          while($cuidadeso=$sql->fetch_object()){
                        ?>
                          <option value="<?= $cuidadeso->Nombre ?>"><?= $cuidadeso->Nombre ?></option>
                        <?php
                          }
                        ?>  
                    </select>
                </div>
                <br>
                <input type="hidden" name="Tipo" value="envió">
                <button type="submit" id="whatsappButton" class=" whatsappButton"><i class='bx bxl-whatsapp'></i> SOLICITAR ENVIO</button>
            </form>                        
        </div>
        <div id="contenido2">
            <form action="calculadora.php" method="POST">
                <div class="select-container">
                    <select id="origen" placeholder="Origen" class="form-select" name="Origen">
                        <option value="0">Seleccione ciudad de origen</option>
                        <?php
                          $sql = $conexion->query("SELECT * FROM ciudades WHERE Origen = '1' AND Pasajes = '1' AND Estado = '1'");
                          while($cuidadeso=$sql->fetch_object()){
                        ?>
                          <option value="<?= $cuidadeso->Nombre ?>"><?= $cuidadeso->Nombre ?></option>
                        <?php
                          }
                        ?>    
                    </select>
                    <select id="destino" placeholder="Destino" class="form-select" name="Destino">
                        <option value="0">Seleccione ciudad de destino</option>
                        <?php
                          $sql = $conexion->query("SELECT * FROM ciudades WHERE Destino = '1' AND Pasajes = '1' AND Estado = '1'");
                          while($cuidadeso=$sql->fetch_object()){
                        ?>
                          <option value="<?= $cuidadeso->Nombre ?>"><?= $cuidadeso->Nombre ?></option>
                        <?php
                          }
                        ?>  
                    </select>
                </div>
                <br>
                <input type="hidden" name="Tipo" value="pasaje">
                <button type="submit" id="whatsappButton" class=" whatsappButton"><i class='bx bxl-whatsapp'></i> SOLICITAR PASAJE</button>
            </form>  
        </div>
    </div>
      <section id="about" class="about section-padding">
          <div class="container">
              <div class="row">
                  <div class="col-lg-4 col-md-12 col-12">
                      <div class="about-img">
                          <img src="upload/<?= $paginaweb->FOTO4 ?>"   alt="" class="img-fluid">
                      </div>
                  </div>
                  <div class="col-lg-8 col-md-12 col-12 ps-lg-5 mt-md-5">
                      <div class="about-text">
                            <h2>Misión</h2>
                            <p>
                              <?= $paginaweb->MISION  ?>
                            </p>
                            <h2>Visión</h2>
                            <p>
                            <?= $paginaweb->VISION  ?>
                            </p>
                            <a href="#contact" class="btn botones mt-3">Mas información</a>
                      </div>
                  </div>
              </div>
          </div>
      </section>
      <section class="services section-padding" id="services">
          <div class="container">
              <div class="row">
                  <div class="col-md-12">
                      <div class="section-header text-center pb-5">
                          <h2><?= $paginaweb->TITULO4 ?></h2>
                      </div>
                  </div>
              </div>
              <div class="row">
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card text-white text-center header pb-2">
                        <div class="card-body">
                            <i class="bi bi-laptop"></i>
                            <h3 class="card-title"><?= $paginaweb->CARTATITULO1 ?></h3>
                            <p class="lead"><br><?= $paginaweb->CARTAPARRAFO1 ?> <br><br></p>
                            <button class="btn botones">Mas información</button>
                        </div>
                    </div>
                </div>
                  <div class="col-12 col-md-12 col-lg-4">
                      <div class="card text-white text-center header pb-2">
                          <div class="card-body">
                            <i class="bi bi-journal"></i>
                              <h3 class="card-title"><?= $paginaweb->CARTATITULO2 ?></h3>
                              <p class="lead"><?= $paginaweb->CARTAPARRAFO2 ?></p>
                              <button class="btn botones">Mas información</button>
                          </div>
                      </div>
                  </div>
                  <div class="col-12 col-md-12 col-lg-4">
                      <div class="card text-white text-center header pb-2">
                          <div class="card-body">
                            <i class="bi bi-intersect"></i>
                              <h3 class="card-title"><?= $paginaweb->CARTATITULO3 ?></h3>
                              <p class="lead"><?= $paginaweb->CARTAPARRAFO3 ?></p>
                              <button class="btn botones">Mas información</button>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>
      <section id="portfolio" class="portfolio section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-header text-center pb-5">
                        <h2><?= $paginaweb->TITULO5 ?></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card text-light text-center bg-white pb-2">
                        <div class="card-body text-dark">
                          <div class="img-area mb-4">
                              <img src="upload/<?= $paginaweb->FOTO5 ?>"   class="img-fluid" alt="">
                          </div>
                            <h3 class="card-title"><?= $paginaweb->CARTATITULO4 ?></h3>
                            <p class="lead"><?= $paginaweb->CARTAPARRAFO4 ?> </p>
                            <button class="btn botones">Mas información</button>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card text-light text-center bg-white pb-2">
                        <div class="card-body text-dark">
                          <div class="img-area mb-4">
                              <img src="upload/<?= $paginaweb->FOTO6 ?>"   class="img-fluid" alt="">
                          </div>
                            <h3 class="card-title"><?= $paginaweb->CARTATITULO5 ?></h3>
                            <p class="lead"><?= $paginaweb->CARTAPARRAFO5 ?></p>
                            <button class="btn botones">Mas información</button>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card text-light text-center bg-white pb-2">
                        <div class="card-body text-dark">
                          <div class="img-area mb-4">
                              <img src="upload/<?= $paginaweb->FOTO7 ?>"   class="img-fluid" alt="">
                          </div>
                            <h3 class="card-title"><?= $paginaweb->CARTATITULO6 ?></h3>
                            <p class="lead"><?= $paginaweb->CARTAPARRAFO5 ?><br><br></p>
                            <button class="btn botones">Mas información</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </section>
	<section class="team section-padding" id="team">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-header text-center pb-5">
						<h2><?= $paginaweb->TITULO6  ?></h2>
						<p><?= $paginaweb->PARRAFO6  ?></p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12 col-md-6 col-lg-3">
					<div class="card text-center">
						<div class="card-body">							
							<h3 class="card-title py-2"><?= $paginaweb->CARTATITULO7 ?></h3>
							<p class="card-text"><?= $paginaweb->CARTAPARRAFO7 ?></p>							
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6 col-lg-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="card-title py-2"><?= $paginaweb->CARTATITULO8 ?></h3>
							<p class="card-text"><?= $paginaweb->CARTAPARRAFO8 ?></p>							
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6 col-lg-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="card-title py-2"><?= $paginaweb->CARTATITULO9 ?></h3>
							<p class="card-text"><?= $paginaweb->CARTAPARRAFO9 ?></p>							
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6 col-lg-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="card-title py-2"><?= $paginaweb->CARTATITULO10 ?></h3>
							<p class="card-text"><?= $paginaweb->CARTAPARRAFO10 ?></p>							
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="team section-padding" >
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-header text-center pb-5">
						<h2>Aliados</h2>
						<p>Juntos, forjamos un camino hacia un futuro más brillante. Nuestra alianza es la clave para el éxito compartido, donde la innovación y la colaboración se unen en armonía para alcanzar nuevos horizontes.</p>
					</div>
				</div>
			</div>
			<div class="row">
        <?php
          $sql = $conexion->query("SELECT * FROM aliados WHERE Estado = '1'");
            while($aliados=$sql->fetch_object()){
        ?>
				<div class="col-12 col-md-6 col-lg-3">
					<div class="card text-center">
						<div class="card-body">							
							<p class="card-text"><img src="upload/<?= $aliados->Foto ?>" alt="<?= $aliados->Nombre ?>" width="90%" height="150px"></p>							
						</div>
					</div>
			  </div>
        <?php
          }
        ?>
		</div>
	</section>
      <section id="contact" class="contact section-padding">
        <div class="container mt-5 mb-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-header text-center pb-5">
                        <h2>Contáctanos.</h2>
                        <p>Estamos aquí para ti, contáctanos y hagamos realidad tus necesidades.</p>
                    </div>
                </div>
            </div>
			<div class="row m-0">
				<div class="col-md-12 p-0 pt-4 pb-4">
					<form action="#" class="bg-light p-4 m-auto">
						<div class="row">
							<div class="col-md-12">
								<div class="mb-3">
									<input class="form-control" placeholder="Nombre completo" required="" type="text">
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<input class="form-control" placeholder="Correo" required="" type="email">
								</div>
							</div>
							<div class="col-md-12">
								<div class="mb-3">
									<textarea class="form-control" placeholder="Su mensaje" required="" rows="3"></textarea>
								</div>
							</div><button class="btn botones btn-block mt-3" type="button">Contáctanos</button>
						</div>
					</form>
				</div>
			</div>
		</div>
      </section>
      <footer class="bg-dark p-2 text-center">
          <div class="container">
              <p class="text-white">© Copyright 2023, JUAN SEBASTIAN FONSECA PARDO.</p>
          </div>
      </footer>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script>
      const mostrarBoton = document.getElementById("enviosButton");
      const ocultarBoton = document.getElementById("pasajesButton");
      const contenido1 = document.getElementById("contenido1");
      const contenido2 = document.getElementById("contenido2");


      mostrarBoton.addEventListener("click", function() {
      contenido1.style.display = "block";
      contenido2.style.display = "none";
      });

      ocultarBoton.addEventListener("click", function() {
      contenido1.style.display = "none";
      contenido2.style.display = "block";
      });

  </script>
</body>
</html>
<?php
  }    
?>

