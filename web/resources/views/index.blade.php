@include('header')
@if(session('mensaje'))
    <div class="alert alert-success text-center">
        {{ session('mensaje') }}
    </div>
@endif
   
    <main class="dflex fdcolumn aicenter">
      <div>
        <a target="_blank" class="whatsapp cursorpointer" href="https://api.whatsapp.com/send/?phone=5491170665732&text&type=phone_number&app_absent=0" rel="noopener noreferrer">
           <img src="img/whatsapp.svg" alt="Perfecta Imagen">
          </a>
        </div>
<div id="portada" class="width100 row jccenter">
  <div class="col-12 d-flex">
    <div class="col-6 d-flex flex-column justify-content-center">
      <div class="ortadaTitulo">
        <h1>Potencia tu Imagen Personal y Profesional</h1>
        <p>Descubre el poder de la asesoría personalizada para realzar tu estilo y confianza.</p>
      </div>
    </div>
    <div class="col-6">
      <img src="img/portada.jpg" alt="" width="100%" height="100%">
    </div>
  </div>
</div>

<div class="row width100 jccenter" style="display: none;">
    <div class="col-md-7"></div>
    <div class="col-12 col-md-3"> <p class=" fdcolumn bold dosem tacenter dflex" >"El estilo es una forma de decir quien eres sin tener que hablar."<br>  -Christian Dior. </p></div>
</div>

<div id="nosotras" class="row jccenter width100">

  <div class="col-12 d-flex justify-content-between align-items-center">
    <div class="dflex col-6 nosotrasImgs d-flex justify-content-between">
        <div class="w-50 colImgs dflex">
          <img  class="br10px img-fluid mbottom100px width100 h100p" src="img/vani2.jpg" alt="Vanina"  >
        </div>
        <div class="w-50">
          <img class="br10px img-fluid mtop100px width100 h100p" src="img/ceci2.jpg"alt="Cecilia" >
        </div>
    </div>
    <div class="col-6">
        <div class="nosotrasTexto">
          <h2>Sobre Nosotras</h2>
          <p class="mtop30px">
            Nos une la moda, juntas tenemos un proyecto en común. Nos especializamos en ayudar a mujeres a lograr su mejor versión para que sean únicas, imparables y poderosas.
          </p>
          <p class="mtop30px">
            <strong>Una imagen personal, profesional, corporativa y de negocios de excelencia</strong> es muy importante, porque la primera impresión es única y gracias a ella garantizarás una imagen positiva, generando muchos beneficios, te permitirá comunicarte con los demás de una forma asertiva, directa y agradable. Además de brindarte mayor confianza y seguridad en ti misma como persona o como empresa.
          </p>

          <p class="mtop30px">
            <strong>Nosotras estamos dispuestas a todo y vos?</strong>
          </p>

          <p class="nosotrasCita mtop30px ">
            "Puedes conseguir lo que desees si vistes para ello“
            <br>
            Edith Head
          </p>

        </div>
    </div>
  </div>

</div>

<div id="servicios" class=" jccenter row width100 negrofont ">

  <div class="col-12 d-flex flex-column align-items-center">
    <h2 class="text-center mb-5">Servicios que brindamos de manera <br>Presencial y Online</h2>

    <div class="w-100 d-flex justify-content-between serviciosMainContainer">
      <div class="br10px col-4 d-flex flex-column align-items-center ml-2 mr-2 serviciosContainer ">
        <a class="w-100" href="#asesoramiento-imagen">
          <img class=" mb-4 width100 ofcover" src="img/servicio-vogue-background.jpg" alt="" width="100%" height="100%">
          <h3 class="fs20px tacenter negrofont">Asesoramiento de Imagen Personal</h3>
        </a>
      </div>
      <div class="br10px col-4 d-flex flex-column align-items-center ml-2 mr-2 serviciosContainer  ">
        <a class="w-100" href="#curso-intensivo">
          <img class=" mb-4 width100 ofcover" src="img/vani3.jpg" alt="" width="100%" height="100%">
          <h3 class="fs20px tacenter negrofont">Curso intensivo de imagen</h3>
        </a>
      </div>
      <div class="br10px col-4 d-flex flex-column align-items-center ml-2 mr-2 serviciosContainer">
        <a class="w-100" href="#asesora-imagen">
          <img class=" mb-4 width100 ofcover" src="img/curso-asesora-background.jpg" alt="" width="100%" height="100%">
          <h3 class="fs20px tacenter negrofont">Curso de Asesora de Imagen</h3>
        </a>
      </div>
    </div>

  </div>

</div>

<div id="asesoramiento-imagen" class="jccenter width100 row curso">
  <div class="col-12 d-flex cursoContainer">
    <div class="col-4">
      <img class="mb-4 ofcover br10px" src="img/servicio-vogue-background.jpg" alt="" width="100%" height="100%">
    </div>
    <div class="col-8">
      <div class="cursoTitulo mb-4">
        <h2 class="mb-0">Asesoramiento de Imagen Personal</h2>
        <span>Presencial y Online</span>
      </div>
      <div class="cursoDesc">
        <p>
          Potenciá tu imagen personal a través de un asesoramiento integral basado en visagismo, colorimetría, morfología corporal y estilo. ¡Descubrí la mejor versión de vos misma!
        </p>

        <p class="mb-4">
          Descubrí cómo potenciar tu imagen personal a través de los 4 pilares fundamentales que transformarán tu estilo.
        </p>

        <ul class="cursoAcordeon margin">
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Visagismo</h3>
              </summary>
              <p>
                Se te asesorará sobre la forma de tu rostro y en función a él veremos correcciones ópticas de make up, cortes, peinados, recogidos, accesorios, complementos y tipos de escotes logrando así verte más estilizada.
              </p>
            </details>
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Colorimetría</h3>
              </summary>
              <p>
                Mediante un test, veremos cuales son tus colores y en función a ellos te recomendaremos colores en prendas, make up, accesorios, complementos, colores de cabello y esmaltes de uñas. Combinaciones de colores en prendas y donde aplicar el color en tu silueta, para que luzcas más estilizada.
              </p>
            </details>
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Cuerpo</h3>
              </summary>
              <p>
                Veremos que figura tienes y en función a ella haremos las correcciones ópticas, analizando parte por parte para resaltar algunas zonas de tu cuerpo o disimular otras que no te gustan tanto. Te daremos ejemplos de outfits correspondientes a tu tipo de cuerpo, estilo y actividades que realices diariamente.
              </p>
            </details>
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Estilo</h3>
              </summary>
              <p>
                Mediante un cuestionario evaluaremos cuál es tu estilo y en función a él veremos básicos imprescindibles del guardarropa, prendas de temporada, armado de outfits, telas, diseños, texturas y como elevar tu look mediante el color, las prendas estrellas, la suma de accesorios y complementos.
              </p>
            </details>
          </li>
        </ul>

        <a href="https://api.whatsapp.com/send?phone=5491170665732&text=Hola!%20Quiero%20conocer%20m%C3%A1s%20sobre%20Asesoramiento%20de%20Imagen%20Personal..." target="_blank" class="cursorpointer cursoLink">Quiero conocer más</a>

      </div>
    </div>
  </div>
</div>

<div id="curso-intensivo" class="jccenter width100 row curso">
    <div class="col-12 d-flex cursoContainer">
      <div class="col-8">
        <div class="cursoTitulo mb-4">
          <h2 class="mb-0">Curso intensivo de Imagen</h2>
          <span>Presencial y Online</span>
        </div>
        <div class="cursoDesc">
          <p>
            Nuestro curso, el más solicitado durante estos 12 años, se destaca por ser efectivo, fácil de realizar y, sobre todo, muy didáctico. A continuación, te contamos en qué consiste.
          </p>
  
          <p class="mb-4">
            Se trata de 8 clases diseñadas para ayudarte a crear tu propia imagen personal y profesional, desarrollando un criterio estético que podrás aplicar tanto en ti misma como en otros ámbitos: en un local o showroom, con empleados o clientas, en una peluquería, en un emprendimiento como maquilladora, o incluso para trabajar como profesional de la imagen. ¡Donde tú elijas, los conocimientos adquiridos te serán útiles!
          </p>
  
          <div class="clases-container bgwhite mb-4 ohidden">
            <ul class="clases-lista margin">
                <h4>Parte 1</h4>
                <li class="dflex aicenter"><span>Clase 1 y 2:</span> Colorimetría.</li>
                <li class="dflex aicenter"><span>Clase 3 y 4:</span> Visagismo.</li>
                <h4>Parte 2</h4>
                <li class="dflex aicenter"><span>Clase 5 y 6:</span> Siluetas Corporales.</li>
                <li class="dflex aicenter"><span>Clase 7 y 8:</span> Estilos y Práctica.</li>
            </ul>
          </div>

          <p>
            <i>
              Envío del material en formato pdf, certificado de participación al curso, envío de clases grabadas en el caso de no poder asistir al mismo.
            </i>          
          </p>

          <a href="https://api.whatsapp.com/send?phone=5491170665732&text=Hola!%20Quiero%20reservar%20un%20lugar%20para%20Curso%20intensivo%20de%20Imagen..." target="_blank" class="cursorpointer cursoLink">Reservar lugar</a>
  
        </div>
      </div>
      <div class="col-4">
          <img class="mb-4 ofcover br10px" src="img/vani3.jpg" alt="" width="100%" height="100%">
      </div>
    </div>
</div>

<div id="asesora-imagen" class="width100 row curso jccenter">
  <div class="col-12 d-flex cursoContainer">
    <div class="col-4">
      <img class="mb-4 ofcover br10px" src="img/curso-asesora-background.jpg" alt="" width="100%" height="100%">
    </div>
    <div class="col-8">
      <div class="cursoTitulo mb-4">
        <h2 class="mb-0">Curso de Asesora de Imagen</h2>
        <span>Presencial y Online</span>
      </div>
      <div class="cursoDesc">
        <p>
          Los Asesores de Imagen son profesionales que ofrecen sus servicios tanto a particulares como a empresas, a través de presentaciones, seminarios, entrevistas y talleres. Este curso te proporcionará las herramientas necesarias para ayudar a mujeres que, por diferentes razones —como mejorar su autoestima, avanzar en su carrera profesional o afrontar cambios en su vida personal— desean potenciar su imagen.
        </p>

        <p>
          Aprenderás a comunicarte de manera efectiva utilizando la etiqueta social y comercial, fortaleciendo así la marca personal de tus clientas.
        </p>

        <p class="mb-4">
          Durante tres meses, nos enfocaremos en alcanzar el máximo potencial de cada persona.
        </p>

        <ul class="cursoAcordeon margin">
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Módulo I</h3>
              </summary>
              <div class="modulo">
                <ul>
                    <li><strong>Teoría:</strong>
                      <ul>
                          <li>Colorimetría.</li>
                          <li>Siluetas corporales.</li>
                          <li>Visagismo accesorios de acuerdo al tipo de rostro.</li>
                      </ul>
                  </li>
                    <li><strong>Clase Práctica:</strong> Todo lo aprendido.</li>
                </ul>
            </div>
            </details class="p20px">
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Módulo II</h3>
              </summary>
              <div class="modulo">
                <ul>
                  <li><strong>Teoría:</strong>
                    <ul>
                        <li>Colorimetría II.</li>
                        <li>Siluetas Corporales II.</li>
                        <li>Visagismo II.</li>
                    </ul>
                </li>
                    <li><strong>Clase Práctica:</strong> Aplicación de lo aprendido.</li>
                </ul>
            </div>
            </details>
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer" >
                <h3 class="mb-0">Módulo III</h3>
              </summary>
              <div class="modulo">
                <ul>
                    <li><strong>Teoría:</strong>
                        <ul>
                            <li>Diferentes estilos y estilos básicos.</li>
                            <li>Básicos imprescindibles del guardarropa.</li>
                            <li>Combinación de básicos + prendas de temporada.</li>
                        </ul>
                    </li>
                    <li><strong>Construcción del estilo:</strong></li>
                    <li><strong>Armado de Outfits:</strong> Según el estilo y las distintas actividades del cliente. Accesorios y complementos. Prendas estrella. Prendas versátiles. Combinaciones y texturas. Dónde aplicar el color. Cómo diferenciar el día de la noche.</li>
                    <li><strong>Armado del vestidor del cliente:</strong> Armario cápsula. Dónde y en qué condiciones conviene invertir en las prendas fundamentales de un vestidor. Personal shopper. Circuito de compras.</li>
                    <li><strong>Práctica:</strong>Todo lo aprendido.</li>
                </ul>
            </div>
            </details>
          </li>
          <li>
            <details class="p20px">
              <summary class="dflex aicenter cursorpointer">
                <h3 class="mb-0">Módulo IV</h3>
              </summary>
              <div class="modulo">
                <ul>
                    <li><strong>Identidad Profesional:</strong> Herramientas y estrategia, análisis de la competencia, cliente ideal, segmentación, canales de venta y comunicación. Profesionales estratégicos. Cobro del servicio. Flyers de comunicación, armado de web, posicionamiento (diferencia entre SEO y SEM), redes sociales.</li>
                    <li><strong>Primera entrevista:</strong> Relación con el cliente.</li>
                    <li><strong>Armado de informe para el cliente:</strong> Guía para la toma de decisiones sobre compras, peluquería y cambios en el guardarropa.</li>
                    <li><strong>Clase informativa:</strong> Cómo confeccionar cuestionarios tipo para generar un informe para el cliente. Corrección del armado del asesoramiento para evaluación final.</li>
                    <li><strong>Clase final:</strong> Corrección del trabajo práctico (asesoramiento de imagen final) y entrega de certificado.</li>
                </ul>
            </div>
            </details>
            </li>
        </ul>
        <a href="https://api.whatsapp.com/send?phone=5491170665732&text=Hola!%20Quiero%20inscribirme%20en%20el%20Curso%20de%20Asesora%20de%20Imagen..." target="_blank" class="cursorpointer cursoLink">Quiero inscribirme</a>

      </div>
    </div>
  </div>
</div>


<div id="contacto" class="row width100 jccenter ">
  <div class="col-12 d-flex flex-column">
    <h2 class="text-center mb-3">¡Estamos aquí para ayudarte!</h2>
    <p class="text-center mb-5">
      Si tienes preguntas, dudas o necesitas más información sobre nuestros servicios, no dudes en ponerte en contacto con nosotros. ¡Estamos listos para escucharte y ofrecerte la mejor asesoría!
    </p>
    <div class="socialContainer d-flex justify-content-center">
      <a href="https://www.facebook.com/PerfectaImagen1/" target="_blank">
        <img class="img-fluid h50px w50px" src="img/fb-light.svg" alt="" >
      </a>
      <a href="https://www.instagram.com/perfectaimagen_/?hl=es" target="_blank">
        <img class="img-fluid h50px w50px" src="img/ig-light.svg" alt=""  >
      </a>
      <a href="https://api.whatsapp.com/send/?phone=5491170665732&text&type=phone_number&app_absent=0" target="_blank">
        <img class="img-fluid h50px w50px" src="img/whatsapp-light.svg" alt="wpp icon" >
      </a>
      <a href="https://forms.gle/VGqH3RytZizuEVCF9" target="_blank">
        <img class="img-fluid h50px w50px" src="img/google-forms-light.svg" alt="formulario de google" >
      </a>
    </div>
  </div>
</div>


</div>
</main>

    <script src="lib/jquery/jquery-3.3.1.min.js"></script>
    <script src="lib/popper/popper.min.js"></script>
    <script src="lib/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
<div>
