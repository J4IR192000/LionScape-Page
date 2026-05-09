<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LionScape - Página Principal</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header id="site-header">
    <div class="page-container nav-inner">
      <a href="#inicio" class="brand">LionScape</a>
      <nav id="main-nav">
        <a href="#ini cio">Inicio</a>
        <a href="#quienes-somos">Quienes Somos</a>
        <a href="#servicios">Servicios</a>
        <a href="#referencias">Referencias</a>
        <a href="#contacto">Contacto</a>
      </nav>
      <button class="burger" id="burger" aria-label="Abrir menú">☰</button>
      <div class="mobile-menu" id="mobile-menu">
        <a href="#inicio">Inicio</a>
        <a href="#quienes-somos">Quienes Somos</a>
        <a href="#servicios">Servicios</a>
        <a href="#referencias">Referencias</a>
        <a href="#contacto">Contacto</a>
      </div>
    </div>
  </header>

  <main class="page-container">
    <section id="inicio" class="hero">
      <div class="hero-content">
        <h1>LIONSCAPE</h1>
        <p>CONSTRUCTION INC.</p>
        <div class="cta-group">
          <a href="#contacto" class="btn btn-primary">Contactar ahora</a>
          <a href="#servicios" class="btn btn-secondary">Ver servicios</a>
        </div>
      </div>
    </section>

    <section id="quienes-somos">
      <div class="section-header">
        <h2>Quienes Somos</h2>
      </div>
      <p class="section-text">Somos un equipo creativo y técnico especializado en soluciones web. Ofrecemos diseño, desarrollo y soporte para que tu marca crezca con presencia digital sólida y elegante.</p>
      <div class="cards">
        <article class="card">
          <h3>Misión</h3>
          <p>Crear sitios claros, rápidos y efectivos que conecten tu mensaje con clientes potenciales y dejen una impresión profesional.</p>
        </article>
        <article class="card">
          <h3>Visión</h3>
          <p>Convertirnos en un aliado digital confiable, reconocido por calidad, creatividad y atención enfocada en resultados.</p>
        </article>
        <article class="card">
          <h3>Valores</h3>
          <p>Transparencia, compromiso y cercanía. Trabajamos contigo para entregar soluciones reales y fáciles de gestionar.</p>
        </article>
      </div>
    </section>

    <section id="servicios">
      <div class="section-header">
        <h2>Servicios</h2>
      </div>
      <p class="section-text">Ofrecemos servicios completos para tu sitio web y presencia digital. Te ayudamos desde la planificación hasta la entrega y soporte.</p>
      <div class="cards">
        <article class="card">
          <h3>Diseño Web</h3>
          <p>Creación de páginas con estilo propio, navegación clara y adaptadas a todos los dispositivos.</p>
        </article>
        <article class="card">
          <h3>Desarrollo</h3>
          <p>Implementación técnica con código optimizado, rápido y seguro para tu sitio o tienda online.</p>
        </article>
        <article class="card">
          <h3>Soporte y Actualizaciones</h3>
          <p>Mantenimiento continuo y mejoras periódicas para mantener tu sitio siempre funcionando correctamente.</p>
        </article>
      </div>
    </section>

    <section id="referencias">
      <div class="section-header">
        <h2>Referencias</h2>
      </div>
      <p class="section-text">Trabajamos con clientes de diversos sectores, ofreciendo resultados concretos y diseños que comunican el valor de cada marca.</p>
      <div class="reference">
        <article class="reference-item">
          <h4>Empresa de servicios</h4>
          <p>Rediseñamos su sitio para mejorar la captación de clientes, con formularios claros y una estructura más atractiva.</p>
        </article>
        <article class="reference-item">
          <h4>Marca personal</h4>
          <p>Desarrollamos una landing page profesional para un consultor, con una presentación moderna y llamada a la acción visible.</p>
        </article>
        <article class="reference-item">
          <h4>Proyecto local</h4>
          <p>Implementamos una página responsive para una tienda pequeña, enfocada en redes sociales y contacto rápido por WhatsApp.</p>
        </article>
      </div>
    </section>

    <section id="contacto">
      <div class="section-header">
        <h2>Contacto</h2>
      </div>
      <p class="section-text">Encuentra las formas más directas de comunicarte con nosotros. Estamos disponibles para ayudarte por redes sociales, WhatsApp, correo y teléfono.</p>
      <div class="contact-grid">
        <div class="contact-card">
          <h3>Redes sociales y contacto directo</h3>
          <div class="contact-list">
            <div class="contact-item">
              <span>f</span>
              <div>
                <strong>Facebook</strong>
                <small>/LionScapePage</small>
              </div>
            </div>
            <div class="contact-item">
              <span>📸</span>
              <div>
                <strong>Instagram</strong>
                <small>@LionScape</small>
              </div>
            </div>
            <div class="contact-item">
              <span>💬</span>
              <div>
                <strong>WhatsApp</strong>
                <small>+51 999 999 999</small>
              </div>
            </div>
            <div class="contact-item">
              <span>📞</span>
              <div>
                <strong>Teléfono</strong>
                <small>+51 999 999 999</small>
              </div>
            </div>
            <div class="contact-item">
              <span>✉️</span>
              <div>
                <strong>Correo</strong>
                <small>hola@lionscape.com</small>
              </div>
            </div>
          </div>
        </div>
        <div class="contact-card">
          <h3>Enviar mensaje</h3>
          <form class="contact-form" action="#" method="post">
            <div class="input-group">
              <label for="nombre">Nombre</label>
              <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required />
            </div>
            <div class="input-group">
              <label for="email">Correo electrónico</label>
              <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required />
            </div>
            <div class="input-group">
              <label for="mensaje">Mensaje</label>
              <textarea id="mensaje" name="mensaje" placeholder="Escribe tu consulta..." required></textarea>
            </div>
            <div class="form-actions">
              <button class="btn btn-primary" type="submit">Enviar mensaje</button>
            </div>
          </form>
        </div>
      </div>
      <div class="footer">LionScape © 2026 · Navegación rápida: Inicio · Quienes Somos · Servicios · Referencias · Contacto</div>
    </section>
  </main>

  <script src="./scripts.js"></script>
</body>
</html>
