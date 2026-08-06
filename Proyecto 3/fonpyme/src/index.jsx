// Importamos el hook useState desde React para manejar estados locales
import { useState } from "react";
// importamos el cintillo
import cintillo from "./component/Assets/cintillo.jpg";
import logonav from "./component/Assets/logonav.png";
import publicacion from "./component/Assets/publicacion.jpg";

// Definimos el componente funcional Primerapantalla
function Primerapantalla() {
  
  // Creamos dos estados locales para controlar la visibilidad de los elementos
  const [izqVisible, setIzqVisible] = useState(false); // Estado de la barra izquierda
  const [derVisible, setDerVisible] = useState(false); // Estado de la barra derecha

  return (
    <>
      {/* Sección superior que contiene el cintillo y la barra de navegación */}
      <div className="arriba">
        <div className="cintillo">
          <img src={cintillo} alt="Cintillo" />
        </div>
        <header>
          <nav>
            {/* Logo en la parte izquierda de la barra de navegación */}
            <div className="logonizq">
              <img src={logonav} alt="Logo de navegación" />
            </div>
            {/* Menú de navegación izquierda */}
            <div className="nizq">
              <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Opción 1</a></li>
                <li><a href="#">Opción 2</a></li>
              </ul>
            </div>
            {/* Menú de navegación derecha con opción de iniciar sesión */}
            <div className="nder">
              <ul>
                <li className="ini">
                  <a href="login.html">Iniciar Sesión</a>
                </li>
              </ul>
            </div>
          </nav>
        </header>
      </div>
      
      {/* Contenedor principal de contenido */}
      <div className="contenedor">
        <div className="contcent">
          {/* Botón para mostrar/ocultar la barra izquierda */}
          <button
            id="btnLeft"
            className="btn-left"
            onClick={() => setIzqVisible(!izqVisible)}
          >
            N<br />O<br />T<br />I<br />C<br />I<br />A<br />S
          </button>

          {/* Barra izquierda con noticias */}
          <div
            className="izq"
            style={{
              transform: izqVisible ? "translateX(330px)" : "translateX(0)",
            }}
          >
            <ul>
              <li>Noticia 1</li>
              <li>Noticia 2</li>
              <li>Noticia 3</li>
              <li>Noticia 4</li>
              <li>Noticia 5</li>
              <li>Noticia 6</li>
              <li>Noticia 7</li>
              <li>Noticia 8</li>
              <li>Noticia 9</li>
              <li>Noticia 10</li>
            </ul>
          </div>

          {/* Sección central con imagen de publicación */}
          <div className="mid">
            <div className="informaciones">
              <img
                src={publicacion}
                srcSet="publicacion.jpg 2x"
                alt="Imagen del post"
              />
            </div>
          </div>

          {/* Barra derecha con enlaces adicionales */}
          <div
            className="der"
            style={{
              transform: derVisible ? "translateX(-330px)" : "translateX(0)",
            }}
          >
            <ul>
              <li><a href="#">Manuales Vigentes</a></li>
              <li><a href="#">Empleados</a></li>
            </ul>
          </div>

          {/* Botón para mostrar/ocultar la barra derecha */}
          <button
            id="btnRight"
            className="btn-right"
            onClick={() => setDerVisible(!derVisible)}
          >
            M<br />Á<br />S<br /><br />I<br />N<br />F<br />O
          </button>
        </div>
      </div>

      {/* Sección inferior con pie de página */}
      <div className="abajo">
        <div className="footerup">extra</div>
        <footer>footer</footer>
      </div>
    </>
  );
}

// Exportamos el componente para usarlo en otros archivos
export default Primerapantalla;