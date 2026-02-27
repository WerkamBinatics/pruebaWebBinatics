<?php
get_header();
?>
<div id="page-home" class="page-section active">

  <!-- HERO -->
  <section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-dots"></div>
    <div class="container">
      <div class="hero-content">
        <div class="hero-kicker">
          <div class="hero-kicker-line"></div>
          <span>Consultoría TI · Desarrollo de Software · Sistemas de Información</span>
        </div>
        <h1>Soluciones TI que <em>impulsan</em> tu negocio</h1>
        <p>Más de 15 años desarrollando sistemas de información a medida para empresas del sector asegurador, bancario y de automoción. Tecnología que entiende tu negocio.</p>
        <div class="hero-actions">
          <a href="#" class="btn btn-primary pulse" onclick="showPage('servicios-consultoria')">
            Conoce nuestros servicios
          </a>
          <a href="#" class="btn btn-secondary" onclick="showPage('proyectos')">
            Ver proyectos realizados
          </a>
        </div>
        <div class="hero-stats">
          <div>
            <div class="hero-stat-num">15<span>+</span></div>
            <div class="hero-stat-label">Años de experiencia</div>
          </div>
          <div>
            <div class="hero-stat-num">50<span>+</span></div>
            <div class="hero-stat-label">Proyectos entregados</div>
          </div>
          <div>
            <div class="hero-stat-num">25<span>+</span></div>
            <div class="hero-stat-label">Clientes activos</div>
          </div>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-code-card">
        <div class="code-dot-row">
          <div class="code-dot"></div><div class="code-dot"></div><div class="code-dot"></div>
          <span class="code-filename">binatics.config.js</span>
        </div>
        <div class="code-line"><span class="code-kw">const</span> <span style="color:#fff">solution</span> = {</div>
        <div class="code-line" style="padding-left:20px"><span class="code-str">"client"</span>: <span class="code-str">"sector_bancario"</span>,</div>
        <div class="code-line" style="padding-left:20px"><span class="code-str">"tech"</span>: [<span class="code-str">"Java"</span>, <span class="code-str">"REST"</span>, <span class="code-str">"AWS"</span>],</div>
        <div class="code-line" style="padding-left:20px"><span class="code-str">"status"</span>: <span style="color:#A8FFB0">"deployed"</span>,</div>
        <div class="code-line" style="padding-left:20px"><span class="code-str">"uptime"</span>: <span style="color:#A8FFB0">99.97</span></div>
        <div class="code-line">};</div>
        <div class="code-line" style="margin-top:8px"><span class="code-comment">// Soluciones que escalan contigo</span></div>
      </div>
    </div>
    <div class="scroll-indicator">
      <div class="scroll-mouse"><div class="scroll-wheel"></div></div>
      <span>Scroll</span>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section class="section section-gray">
    <div class="container">
      <div class="section-header">
        <div class="tag">Nuestros servicios</div>
        <h2>Soluciones tecnológicas<br>para cada reto de negocio</h2>
        <p>Cubrimos todo el ciclo de vida tecnológico de tu empresa, desde la estrategia hasta el soporte.</p>
      </div>
      <div class="services-grid">
        <div class="service-card fade-up stagger-1">
          <span class="service-card-num">01</span>
          <div class="service-icon">🔍</div>
          <h3>Consultoría TI</h3>
          <p>Analizamos tu negocio y diseñamos la estrategia tecnológica más adecuada para mejorar tus procesos y reducir costes.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-consultoria')">Más información</a>
        </div>
        <div class="service-card fade-up stagger-2">
          <span class="service-card-num">02</span>
          <div class="service-icon">💻</div>
          <h3>Desarrollo Web y Apps</h3>
          <p>Aplicaciones web y móviles a medida con tecnologías actuales. Desde portales corporativos hasta sistemas críticos de negocio.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-desarrollo')">Más información</a>
        </div>
        <div class="service-card fade-up stagger-3">
          <span class="service-card-num">03</span>
          <div class="service-icon">🏗️</div>
          <h3>Arquitectura de Sistemas</h3>
          <p>Infraestructuras robustas y escalables. Diseño de APIs, microservicios, integración cloud y webservices entre empresas.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-arquitectura')">Más información</a>
        </div>
        <div class="service-card fade-up stagger-1">
          <span class="service-card-num">04</span>
          <div class="service-icon">🔗</div>
          <h3>Webservices y APIs</h3>
          <p>Conectamos tus sistemas con terceros de forma segura y eficiente. Integraciones bancarias, seguros, ERPs y plataformas externas.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-desarrollo')">Más información</a>
        </div>
        <div class="service-card fade-up stagger-2">
          <span class="service-card-num">05</span>
          <div class="service-icon">🛒</div>
          <h3>e-Commerce B2B</h3>
          <p>Sistemas de venta y comercio electrónico adaptados a la operativa de negocio empresarial, con integraciones avanzadas.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-desarrollo')">Más información</a>
        </div>
        <div class="service-card fade-up stagger-3">
          <span class="service-card-num">06</span>
          <div class="service-icon">🛡️</div>
          <h3>Mantenimiento y Soporte</h3>
          <p>Monitorización continua, actualizaciones, resolución de incidencias y evolución de tus sistemas. Tu tranquilidad, nuestra responsabilidad.</p>
          <a href="#" class="btn btn-ghost" onclick="showPage('servicios-soporte')">Más información</a>
        </div>
      </div>
    </div>
  </section>

  <!-- POR QUÉ ELEGIRNOS -->
  <section class="section section-dark">
    <div class="container">
      <div class="why-grid">
        <div>
          <div class="tag">Por qué Binatics</div>
          <div class="section-header" style="margin-bottom:40px">
            <h2 style="color:var(--white)">Socios tecnológicos,<br>no solo proveedores</h2>
          </div>
          <div class="why-features">
            <div class="why-feature fade-up">
              <div class="why-feature-icon">🎯</div>
              <div>
                <h4>Metodología orientada al negocio</h4>
                <p>Empezamos escuchando. Entendemos tu proceso antes de proponer cualquier solución tecnológica.</p>
              </div>
            </div>
            <div class="why-feature fade-up stagger-1">
              <div class="why-feature-icon">⚡</div>
              <div>
                <h4>Tecnologías actuales y escalables</h4>
                <p>Stack tecnológico moderno y probado en producción. Sin deuda técnica desde el día uno.</p>
              </div>
            </div>
            <div class="why-feature fade-up stagger-2">
              <div class="why-feature-icon">🤝</div>
              <div>
                <h4>Compromiso post-entrega</h4>
                <p>El proyecto no acaba en el go-live. Soporte continuo, evolución y acompañamiento a largo plazo.</p>
              </div>
            </div>
            <div class="why-feature fade-up stagger-3">
              <div class="why-feature-icon">💬</div>
              <div>
                <h4>Comunicación directa y transparente</h4>
                <p>Sin intermediarios. Interlocutor técnico directo y visibilidad total del avance del proyecto.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="why-visual">
          <div class="why-card-main fade-up">
            <h3>Experiencia real</h3>
            <p>en sectores críticos de la economía española</p>
            <div class="metric-row">
              <div><div class="metric-val">+15</div><div class="metric-lbl">Años en el mercado</div></div>
              <div><div class="metric-val">3</div><div class="metric-lbl">Sectores principales</div></div>
            </div>
            <div class="metric-row">
              <div><div class="metric-val">+50</div><div class="metric-lbl">Proyectos entregados</div></div>
              <div><div class="metric-val">100%</div><div class="metric-lbl">En plazo y presupuesto</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TECNOLOGÍAS -->
  <section class="section">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center">
        <div>
          <div class="tag">Stack tecnológico</div>
          <h2 style="font-family:var(--font-display);font-size:clamp(28px,3.5vw,40px);font-weight:800;letter-spacing:-0.02em;margin-bottom:16px">Las herramientas que<br>hacen posible tu proyecto</h2>
          <p style="font-size:16px;color:var(--text-light);line-height:1.7">Trabajamos con tecnologías probadas y actuales, seleccionando siempre las más adecuadas para cada proyecto y cliente.</p>
        </div>
        <div class="tech-categories">
          <div class="tech-category">
            <h4>Backend</h4>
            <div class="tech-tags">
              <div class="tech-tag"><span class="tech-tag-icon">☕</span> Java</div>
              <div class="tech-tag"><span class="tech-tag-icon">🐍</span> Python</div>
              <div class="tech-tag"><span class="tech-tag-icon">🟢</span> Node.js</div>
              <div class="tech-tag"><span class="tech-tag-icon">🐘</span> PHP</div>
            </div>
          </div>
          <div class="tech-category">
            <h4>Frontend</h4>
            <div class="tech-tags">
              <div class="tech-tag"><span class="tech-tag-icon">⚛️</span> React</div>
              <div class="tech-tag"><span class="tech-tag-icon">🎨</span> TypeScript</div>
              <div class="tech-tag"><span class="tech-tag-icon">🟨</span> JavaScript</div>
              <div class="tech-tag"><span class="tech-tag-icon">🅰️</span> Angular</div>
            </div>
          </div>
          <div class="tech-category">
            <h4>Infraestructura & Cloud</h4>
            <div class="tech-tags">
              <div class="tech-tag"><span class="tech-tag-icon">🐳</span> Docker</div>
              <div class="tech-tag"><span class="tech-tag-icon">☁️</span> AWS</div>
              <div class="tech-tag"><span class="tech-tag-icon">🔵</span> Azure</div>
              <div class="tech-tag"><span class="tech-tag-icon">🐧</span> Linux</div>
              <div class="tech-tag"><span class="tech-tag-icon">🗄️</span> PostgreSQL</div>
              <div class="tech-tag"><span class="tech-tag-icon">🍃</span> MySQL</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PROYECTOS DESTACADOS -->
  <section class="section section-dark">
    <div class="container">
      <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:24px;margin-bottom:48px">
        <div>
          <div class="tag">Portfolio</div>
          <h2 style="color:var(--white)">Proyectos que hablan<br>por sí mismos</h2>
        </div>
        <a href="#" class="btn btn-secondary" onclick="showPage('proyectos')">Ver todos los proyectos →</a>
      </div>
      <div class="projects-grid">
        <div class="project-card proj-banca fade-up stagger-1">
          <div class="project-img">
            <div class="project-img-pattern"></div>
            <span class="project-img-icon">🏦</span>
            <span class="project-badge">Banca</span>
          </div>
          <div class="project-body">
            <h3>Sistema de gestión de riesgos crediticios</h3>
            <p>Plataforma web para análisis y scoring de riesgo en tiempo real integrada con sistemas legados del core bancario.</p>
            <div class="project-techs">
              <span class="project-tech">Java</span>
              <span class="project-tech">REST API</span>
              <span class="project-tech">Oracle</span>
              <span class="project-tech">React</span>
            </div>
          </div>
        </div>
        <div class="project-card proj-seguros fade-up stagger-2">
          <div class="project-img">
            <div class="project-img-pattern"></div>
            <span class="project-img-icon">🛡️</span>
            <span class="project-badge">Seguros</span>
          </div>
          <div class="project-body">
            <h3>Portal de gestión de pólizas y siniestros</h3>
            <p>Sistema multicanal de gestión de pólizas con automatización de procesos de siniestros e integración con corredores.</p>
            <div class="project-techs">
              <span class="project-tech">PHP</span>
              <span class="project-tech">WebServices</span>
              <span class="project-tech">MySQL</span>
              <span class="project-tech">Angular</span>
            </div>
          </div>
        </div>
        <div class="project-card proj-auto fade-up stagger-3">
          <div class="project-img">
            <div class="project-img-pattern"></div>
            <span class="project-img-icon">🚗</span>
            <span class="project-badge">Automoción</span>
          </div>
          <div class="project-body">
            <h3>Plataforma de venta B2B de vehículos</h3>
            <p>e-Commerce B2B para venta de flota entre concesionarios con gestión de stock, pedidos y financiación online.</p>
            <div class="project-techs">
              <span class="project-tech">Node.js</span>
              <span class="project-tech">React</span>
              <span class="project-tech">PostgreSQL</span>
              <span class="project-tech">AWS</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTADORES -->
  <section class="section-sm section-navy-mid">
    <div class="container">
      <div class="counters-grid">
        <div class="counter-card fade-up stagger-1">
          <div class="counter-num"><span class="cnt-plus">+</span><span id="cnt1">15</span></div>
          <div class="counter-label">Años de experiencia</div>
        </div>
        <div class="counter-card fade-up stagger-2">
          <div class="counter-num"><span class="cnt-plus">+</span><span id="cnt2">50</span></div>
          <div class="counter-label">Proyectos entregados</div>
        </div>
        <div class="counter-card fade-up stagger-3">
          <div class="counter-num"><span class="cnt-plus">+</span><span id="cnt3">25</span></div>
          <div class="counter-label">Clientes activos</div>
        </div>
        <div class="counter-card fade-up stagger-4">
          <div class="counter-num"><span id="cnt4">100</span><span class="cnt-pct">%</span></div>
          <div class="counter-label">Proyectos en plazo</div>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIOS -->
  <section class="section">
    <div class="container">
      <div class="section-header centered">
        <div class="tag">Testimonios</div>
        <h2>Lo que dicen nuestros clientes</h2>
        <p>Más de 15 años construyendo relaciones de confianza con empresas líderes en sus sectores.</p>
      </div>
      <div class="testimonials-grid">
        <div class="testimonial-card fade-up stagger-1">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">Binatics ha sido clave en la modernización de nuestros sistemas de backoffice. Su capacidad de entender el sector asegurador y traducirlo en soluciones técnicas es diferencial.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">MC</div>
            <div>
              <div class="testimonial-name">María Castillo</div>
              <div class="testimonial-role">CTO · Seguros Mediterráneo</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card fade-up stagger-2">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">Llevamos 8 años trabajando con el equipo de Binatics. Nos aportan solidez técnica y una proactividad que pocas empresas del sector ofrecen. Son parte de nuestro equipo.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">JR</div>
            <div>
              <div class="testimonial-name">Jordi Ramírez</div>
              <div class="testimonial-role">Director de Sistemas · BancaNord</div>
            </div>
          </div>
        </div>
        <div class="testimonial-card fade-up stagger-3">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">Desarrollaron nuestra plataforma B2B desde cero y en tiempo récord. La integración con nuestros sistemas de flota fue impecable. Muy recomendables para proyectos complejos.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">LP</div>
            <div>
              <div class="testimonial-name">Laura Pérez</div>
              <div class="testimonial-role">Operations Manager · AutoFleet Group</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BLOG -->
  <section class="section section-gray">
    <div class="container">
      <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:24px">
        <div>
          <div class="tag">Blog</div>
          <h2>Últimas novedades<br>y recursos TI</h2>
        </div>
        <a href="#" class="btn btn-outline" onclick="showPage('blog')">Ver todos los artículos →</a>
      </div>
      <div class="blog-grid">
        <div class="blog-card fade-up stagger-1">
          <div class="blog-img" style="background:linear-gradient(135deg,#0D1B2E,#1A3F6A)">
            <span>☁️</span>
            <span class="blog-cat">Cloud</span>
          </div>
          <div class="blog-body">
            <div class="blog-date">12 Nov 2025</div>
            <h3>Migración a microservicios: ¿cuándo es el momento adecuado?</h3>
            <p>Analizamos los indicadores clave que señalan que tu arquitectura monolítica ha llegado a su límite de escalabilidad.</p>
            <a href="#" class="btn btn-ghost">Leer artículo</a>
          </div>
        </div>
        <div class="blog-card fade-up stagger-2">
          <div class="blog-img" style="background:linear-gradient(135deg,#0C3B2E,#1A7A5A)">
            <span>🔐</span>
            <span class="blog-cat">Seguridad</span>
          </div>
          <div class="blog-body">
            <div class="blog-date">28 Oct 2025</div>
            <h3>DORA 2025: lo que necesita saber el sector financiero</h3>
            <p>El Reglamento de Resiliencia Operativa Digital entra en aplicación. Claves para la adecuación tecnológica de entidades financieras.</p>
            <a href="#" class="btn btn-ghost">Leer artículo</a>
          </div>
        </div>
        <div class="blog-card fade-up stagger-3">
          <div class="blog-img" style="background:linear-gradient(135deg,#2E1A0C,#7A4A1A)">
            <span>🤖</span>
            <span class="blog-cat">Tendencias</span>
          </div>
          <div class="blog-body">
            <div class="blog-date">15 Oct 2025</div>
            <h3>IA aplicada a procesos de negocio: casos reales en el sector asegurador</h3>
            <p>De la teoría a la práctica: ejemplos concretos de modelos de IA implementados en compañías de seguros españolas.</p>
            <a href="#" class="btn btn-ghost">Leer artículo</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA FINAL -->
  <section id="cta-final" class="section">
    <div class="container">
      <div class="cta-inner">
        <div>
          <div class="tag">¿Tienes un proyecto?</div>
          <h2>¿Tienes un reto tecnológico?<br><em>Cuéntanos tu idea.</em></h2>
          <p>Analizamos tu situación sin compromiso y te proponemos la solución más adecuada para tu empresa.</p>
        </div>
        <div class="cta-actions">
          <a href="#" class="btn btn-primary" onclick="showPage('contacto')" style="font-size:16px;padding:16px 36px">Solicitar consulta gratuita</a>
          <a href="mailto:info@binatics.net" class="btn btn-secondary">info@binatics.net</a>
        </div>
      </div>
    </div>
  </section>

</div><!-- /home -->


<!-- ═══════════════════════════════════════════
     SERVICIOS — CONSULTORÍA TI
═══════════════════════════════════════════ -->
<div id="page-servicios-consultoria" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a>
        <span>›</span>
        <span style="color:rgba(255,255,255,0.6)">Servicios</span>
        <span>›</span>
        <span style="color:var(--cyan)">Consultoría TI</span>
      </div>
      <div class="tag">Servicio</div>
      <h1>Consultoría TI</h1>
      <p>Estrategia tecnológica para decisiones más inteligentes. Ayudamos a empresas a alinear su tecnología con sus objetivos de negocio.</p>
    </div>
  </div>
  <section class="section">
    <div class="container">
      <div class="service-detail-grid">
        <div>
          <h2 style="font-family:var(--font-display);font-size:28px;font-weight:800;color:var(--navy);margin-bottom:8px">¿Qué incluye este servicio?</h2>
          <p style="color:var(--text-light);margin-bottom:8px">Un análisis profundo de tu situación actual y un plan de acción tecnológico adaptado a tu empresa.</p>
          <div class="service-includes">
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Auditoría tecnológica del estado actual de sistemas e infraestructura</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Análisis de procesos de negocio y detección de ineficiencias tecnológicas</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Diseño de hoja de ruta tecnológica a 1, 3 y 5 años</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Evaluación y selección de proveedores y soluciones tecnológicas</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Gestión del cambio y acompañamiento en la transformación digital</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Análisis de riesgos y planes de contingencia tecnológica</span></div>
          </div>

          <h3 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:40px 0 24px">Nuestro proceso de trabajo</h3>
          <div class="process-steps">
            <div class="process-step"><div class="ps-num">01</div><div class="ps-body"><h4>Descubrimiento</h4><p>Sesiones de trabajo con los responsables de negocio y técnicos para entender la situación real.</p></div></div>
            <div class="process-step"><div class="ps-num">02</div><div class="ps-body"><h4>Análisis y diagnóstico</h4><p>Auditoría de sistemas, procesos y arquitectura actual. Identificación de gaps y oportunidades.</p></div></div>
            <div class="process-step"><div class="ps-num">03</div><div class="ps-body"><h4>Propuesta estratégica</h4><p>Plan de acción con prioridades, estimaciones y roadmap tecnológico claro y accionable.</p></div></div>
            <div class="process-step"><div class="ps-num">04</div><div class="ps-body"><h4>Acompañamiento</h4><p>Seguimiento de la implementación y ajuste del plan según la evolución del negocio.</p></div></div>
          </div>

          <h3 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:40px 0 24px">Preguntas frecuentes</h3>
          <div class="faq-list">
            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">¿Cuánto dura un proceso de consultoría? <span class="faq-icon">+</span></div>
              <div class="faq-a"><div class="faq-a-inner">Depende del alcance, pero habitualmente entre 4 y 12 semanas. Tras las primeras sesiones de descubrimiento podemos darte una estimación precisa.</div></div>
            </div>
            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">¿Trabajáis con empresas de cualquier sector? <span class="faq-icon">+</span></div>
              <div class="faq-a"><div class="faq-a-inner">Tenemos experiencia especializada en banca, seguros y automoción, aunque hemos trabajado con empresas de otros sectores. Nuestro enfoque de entender el negocio antes de proponer tecnología nos permite adaptarnos.</div></div>
            </div>
            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">¿El resultado es solo un informe o también implementáis? <span class="faq-icon">+</span></div>
              <div class="faq-a"><div class="faq-a-inner">Podemos quedarnos en la consultoría estratégica o continuar con la implementación. Lo más habitual es que el proceso de consultoría derive en proyectos de desarrollo o arquitectura que nosotros mismos llevamos a cabo.</div></div>
            </div>
          </div>
        </div>
        <div>
          <div class="contact-sidebar">
            <h3>¿Hablamos de tu proyecto?</h3>
            <p>Cuéntanos brevemente tu situación y te respondemos en menos de 24h.</p>
            <div class="sidebar-form">
              <input type="text" placeholder="Tu nombre *">
              <input type="text" placeholder="Empresa">
              <input type="email" placeholder="Email *">
              <textarea placeholder="¿Qué necesitas?"></textarea>
              <a href="#" class="btn btn-primary" onclick="showPage('contacto')">Enviar consulta</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ═══════════════════════════════════════════
     SERVICIOS — DESARROLLO
═══════════════════════════════════════════ -->
<div id="page-servicios-desarrollo" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a><span>›</span>
        <span style="color:rgba(255,255,255,0.6)">Servicios</span><span>›</span>
        <span style="color:var(--cyan)">Desarrollo Web y Apps</span>
      </div>
      <div class="tag">Servicio</div>
      <h1>Desarrollo Web y Apps</h1>
      <p>Aplicaciones a medida que escalan contigo. Desde portales corporativos hasta sistemas críticos de negocio con alta disponibilidad.</p>
    </div>
  </div>
  <section class="section">
    <div class="container">
      <div class="service-detail-grid">
        <div>
          <h2 style="font-family:var(--font-display);font-size:28px;font-weight:800;color:var(--navy);margin-bottom:8px">¿Qué desarrollamos?</h2>
          <div class="service-includes">
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Aplicaciones web progresivas (PWA) y sistemas de gestión interna</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Portales B2B y plataformas de e-commerce empresarial</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">APIs REST y GraphQL para integración entre sistemas</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Aplicaciones móviles híbridas (React Native)</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Migración y modernización de aplicaciones legacy</span></div>
            <div class="service-include-item"><span class="si-check">✓</span><span class="si-text">Sistemas de workflow y automatización de procesos</span></div>
          </div>
          <div style="margin-top:40px">
            <div class="tag">Tecnologías</div>
            <div class="tech-categories">
              <div class="tech-category">
                <h4>Frontend</h4>
                <div class="tech-tags">
                  <div class="tech-tag">⚛️ React</div><div class="tech-tag">🎨 TypeScript</div><div class="tech-tag">🅰️ Angular</div><div class="tech-tag">⚡ Vue.js</div>
                </div>
              </div>
              <div class="tech-category">
                <h4>Backend</h4>
                <div class="tech-tags">
                  <div class="tech-tag">☕ Java / Spring</div><div class="tech-tag">🟢 Node.js</div><div class="tech-tag">🐍 Python</div><div class="tech-tag">🐘 PHP / Laravel</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div>
          <div class="contact-sidebar">
            <h3>¿Tienes un proyecto de desarrollo?</h3>
            <p>Cuéntanos qué necesitas construir y te damos una estimación inicial.</p>
            <div class="sidebar-form">
              <input type="text" placeholder="Tu nombre *">
              <input type="email" placeholder="Email *">
              <textarea placeholder="Describe tu proyecto..."></textarea>
              <a href="#" class="btn btn-primary" onclick="showPage('contacto')">Solicitar estimación</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ═══════════════════════════════════════════
     PROYECTOS
═══════════════════════════════════════════ -->
<div id="page-proyectos" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a><span>›</span>
        <span style="color:var(--cyan)">Proyectos</span>
      </div>
      <div class="tag">Portfolio</div>
      <h1>Proyectos que demuestran<br>nuestra experiencia</h1>
      <p>Casos reales de empresas que confiaron en Binatics para transformar sus sistemas de información.</p>
    </div>
  </div>
  <section class="section">
    <div class="container">
      <div class="filter-tabs">
        <button class="filter-tab active" onclick="filterProjects('all',this)">Todos</button>
        <button class="filter-tab" onclick="filterProjects('banca',this)">Banca</button>
        <button class="filter-tab" onclick="filterProjects('seguros',this)">Seguros</button>
        <button class="filter-tab" onclick="filterProjects('auto',this)">Automoción</button>
        <button class="filter-tab" onclick="filterProjects('otros',this)">Otros</button>
      </div>
      <div class="projects-grid" id="projects-grid-full">
        <div class="project-card proj-banca" data-cat="banca">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">🏦</span><span class="project-badge">Banca</span></div>
          <div class="project-body">
            <h3>Sistema de gestión de riesgos crediticios</h3>
            <p>Plataforma de scoring y análisis de riesgo en tiempo real integrada con el core bancario.</p>
            <div class="project-techs"><span class="project-tech">Java</span><span class="project-tech">REST API</span><span class="project-tech">Oracle</span><span class="project-tech">React</span></div>
          </div>
        </div>
        <div class="project-card proj-banca" data-cat="banca">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">💳</span><span class="project-badge">Banca</span></div>
          <div class="project-body">
            <h3>Portal de banca digital para PYMEs</h3>
            <p>Aplicación web y móvil de gestión financiera para clientes empresariales con integración completa con core bancario.</p>
            <div class="project-techs"><span class="project-tech">React</span><span class="project-tech">Node.js</span><span class="project-tech">PostgreSQL</span><span class="project-tech">AWS</span></div>
          </div>
        </div>
        <div class="project-card proj-seguros" data-cat="seguros">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">🛡️</span><span class="project-badge">Seguros</span></div>
          <div class="project-body">
            <h3>Portal de gestión de pólizas y siniestros</h3>
            <p>Sistema multicanal con automatización de procesos de siniestros e integración con corredores y reaseguradoras.</p>
            <div class="project-techs"><span class="project-tech">PHP</span><span class="project-tech">WebServices</span><span class="project-tech">MySQL</span><span class="project-tech">Angular</span></div>
          </div>
        </div>
        <div class="project-card proj-seguros" data-cat="seguros">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">📊</span><span class="project-badge">Seguros</span></div>
          <div class="project-body">
            <h3>Plataforma de comparación de seguros B2B</h3>
            <p>Motor de cotización en tiempo real con conexión a múltiples aseguradoras vía webservices y panel de gestión para corredores.</p>
            <div class="project-techs"><span class="project-tech">Python</span><span class="project-tech">REST API</span><span class="project-tech">React</span><span class="project-tech">Docker</span></div>
          </div>
        </div>
        <div class="project-card proj-auto" data-cat="auto">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">🚗</span><span class="project-badge">Automoción</span></div>
          <div class="project-body">
            <h3>Plataforma B2B de venta de vehículos</h3>
            <p>e-Commerce B2B para venta de flota entre concesionarios con gestión de stock, pedidos y financiación online.</p>
            <div class="project-techs"><span class="project-tech">Node.js</span><span class="project-tech">React</span><span class="project-tech">PostgreSQL</span><span class="project-tech">AWS</span></div>
          </div>
        </div>
        <div class="project-card proj-auto" data-cat="auto">
          <div class="project-img"><div class="project-img-pattern"></div><span class="project-img-icon">🔧</span><span class="project-badge">Automoción</span></div>
          <div class="project-body">
            <h3>Sistema de gestión de garantías de posventa</h3>
            <p>Plataforma de gestión de reclamaciones de garantía entre fabricante, concesionarios y talleres oficiales.</p>
            <div class="project-techs"><span class="project-tech">Java</span><span class="project-tech">SOAP</span><span class="project-tech">Oracle</span><span class="project-tech">Angular</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ═══════════════════════════════════════════
     SOBRE NOSOTROS
═══════════════════════════════════════════ -->
<div id="page-sobre-nosotros" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a><span>›</span>
        <span style="color:var(--cyan)">Sobre Nosotros</span>
      </div>
      <div class="tag">La empresa</div>
      <h1>Tecnología con propósito,<br>experiencia con resultado</h1>
      <p>Desde 2008 ayudando a empresas a transformar sus procesos de negocio mediante tecnología que realmente funciona.</p>
    </div>
  </div>

  <section class="section">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:start">
        <div>
          <div class="tag">Nuestra historia</div>
          <h2 style="font-family:var(--font-display);font-size:clamp(28px,3.5vw,40px);font-weight:800;color:var(--navy);margin-bottom:32px;letter-spacing:-0.02em">Más de 15 años construyendo sistemas que importan</h2>
          <p style="font-size:16px;color:var(--text-light);line-height:1.8;margin-bottom:20px">Binatics nació en 2008 con una convicción clara: la informática y las nuevas tecnologías deben estar al servicio de los procesos de negocio del cliente, no al revés. Esta filosofía nos ha guiado en cada proyecto que hemos afrontado.</p>
          <p style="font-size:16px;color:var(--text-light);line-height:1.8">Nuestra experiencia en sectores tan exigentes como el bancario, asegurador y de automoción nos ha enseñado que la tecnología más valiosa es la que desaparece del campo de visión del usuario, haciéndole más eficiente sin que tenga que preocuparse por cómo funciona por dentro.</p>
        </div>
        <div>
          <div class="timeline">
            <div class="timeline-item">
              <div class="timeline-year">2008</div>
              <h4>Fundación de Binatics</h4>
              <p>Constitución de la empresa con foco en consultoría y desarrollo de sistemas de información para el sector empresarial.</p>
            </div>
            <div class="timeline-item">
              <div class="timeline-year">2010–2014</div>
              <h4>Especialización en banca y seguros</h4>
              <p>Primeros grandes proyectos en entidades financieras y aseguradoras. Desarrollo de arquitecturas de webservices de alta disponibilidad.</p>
            </div>
            <div class="timeline-item">
              <div class="timeline-year">2015–2019</div>
              <h4>Expansión al sector de automoción</h4>
              <p>Entrada en el mercado de plataformas B2B para fabricantes y concesionarios. Proyectos de e-commerce y gestión de flota.</p>
            </div>
            <div class="timeline-item">
              <div class="timeline-year">2020–2023</div>
              <h4>Transformación digital post-COVID</h4>
              <p>Aceleración de proyectos de digitalización. Adopción de cloud, microservicios y metodologías ágiles en todos los proyectos.</p>
            </div>
            <div class="timeline-item">
              <div class="timeline-year">2024–hoy</div>
              <h4>Nueva era: IA y modernización</h4>
              <p>Incorporación de capacidades de inteligencia artificial y machine learning en proyectos para clientes del sector financiero y asegurador.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-dark">
    <div class="container">
      <div class="section-header centered">
        <div class="tag">Nuestros valores</div>
        <h2 style="color:var(--white)">Los principios que guían<br>cada proyecto</h2>
      </div>
      <div class="values-grid">
        <div class="value-card fade-up stagger-1">
          <span class="value-icon">🎯</span>
          <h3>Orientación al negocio</h3>
          <p>Entendemos tu proceso de negocio antes de proponer cualquier solución tecnológica. La tecnología es un medio, no un fin.</p>
        </div>
        <div class="value-card fade-up stagger-2">
          <span class="value-icon">🔍</span>
          <h3>Transparencia total</h3>
          <p>Comunicación directa, sin letra pequeña. Sabes en todo momento cómo avanza tu proyecto y qué está pasando.</p>
        </div>
        <div class="value-card fade-up stagger-3">
          <span class="value-icon">⚡</span>
          <h3>Excelencia técnica</h3>
          <p>Código limpio, bien documentado y mantenible. Construimos para durar, no para volver a facturar en 2 años.</p>
        </div>
        <div class="value-card fade-up stagger-1">
          <span class="value-icon">🤝</span>
          <h3>Compromiso real</h3>
          <p>Nos involucramos como si el proyecto fuera nuestro. El éxito de tu negocio es nuestro éxito.</p>
        </div>
        <div class="value-card fade-up stagger-2">
          <span class="value-icon">📈</span>
          <h3>Mejora continua</h3>
          <p>Actualizamos nuestras habilidades constantemente. Lo que aprendemos en un proyecto beneficia al siguiente.</p>
        </div>
        <div class="value-card fade-up stagger-3">
          <span class="value-icon">🛡️</span>
          <h3>Seguridad ante todo</h3>
          <p>Trabajamos en sectores críticos. La seguridad y la fiabilidad no son opcionales, son el punto de partida.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-header centered">
        <div class="tag">El equipo</div>
        <h2>Las personas detrás de Binatics</h2>
      </div>
      <div class="team-grid">
        <div class="team-card fade-up stagger-1">
          <div class="team-avatar">JM</div>
          <div class="team-name">Juan Martínez</div>
          <div class="team-role">CEO & Arquitecto de Sistemas</div>
        </div>
        <div class="team-card fade-up stagger-2">
          <div class="team-avatar">AS</div>
          <div class="team-name">Ana Sánchez</div>
          <div class="team-role">Lead Developer · Java / Cloud</div>
        </div>
        <div class="team-card fade-up stagger-3">
          <div class="team-avatar">PG</div>
          <div class="team-name">Pablo García</div>
          <div class="team-role">Full Stack · React / Node.js</div>
        </div>
        <div class="team-card fade-up stagger-4">
          <div class="team-avatar">LR</div>
          <div class="team-name">Laura Ruiz</div>
          <div class="team-role">Consultoría TI & UX</div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ═══════════════════════════════════════════
     BLOG
═══════════════════════════════════════════ -->
<div id="page-blog" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a><span>›</span>
        <span style="color:var(--cyan)">Blog</span>
      </div>
      <div class="tag">Recursos</div>
      <h1>Blog y recursos TI</h1>
      <p>Artículos, guías y análisis del sector tecnológico escritos por nuestro equipo técnico.</p>
    </div>
  </div>
  <section class="section">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 300px;gap:56px;align-items:start">
        <div>
          <div class="filter-tabs" style="margin-bottom:40px">
            <button class="filter-tab active">Todos</button>
            <button class="filter-tab">Desarrollo Web</button>
            <button class="filter-tab">Cloud</button>
            <button class="filter-tab">Seguridad</button>
            <button class="filter-tab">Consultoría</button>
            <button class="filter-tab">Tendencias</button>
          </div>
          <div class="blog-grid" style="grid-template-columns:1fr">
            <div class="blog-card" style="display:grid;grid-template-columns:280px 1fr">
              <div class="blog-img" style="background:linear-gradient(135deg,#0D1B2E,#1A3F6A);height:auto;min-height:180px"><span>☁️</span><span class="blog-cat">Cloud</span></div>
              <div class="blog-body">
                <div class="blog-date">12 Nov 2025 · 8 min lectura</div>
                <h3>Migración a microservicios: ¿cuándo es el momento adecuado?</h3>
                <p>Analizamos los indicadores clave que señalan que tu arquitectura monolítica ha llegado a su límite de escalabilidad y cómo planificar la transición.</p>
                <a href="#" class="btn btn-ghost">Leer artículo</a>
              </div>
            </div>
            <div class="blog-card" style="display:grid;grid-template-columns:280px 1fr">
              <div class="blog-img" style="background:linear-gradient(135deg,#0C3B2E,#1A7A5A);height:auto;min-height:180px"><span>🔐</span><span class="blog-cat">Seguridad</span></div>
              <div class="blog-body">
                <div class="blog-date">28 Oct 2025 · 12 min lectura</div>
                <h3>DORA 2025: lo que necesita saber el sector financiero</h3>
                <p>Análisis completo del Reglamento de Resiliencia Operativa Digital y claves para la adecuación tecnológica de entidades financieras españolas.</p>
                <a href="#" class="btn btn-ghost">Leer artículo</a>
              </div>
            </div>
            <div class="blog-card" style="display:grid;grid-template-columns:280px 1fr">
              <div class="blog-img" style="background:linear-gradient(135deg,#2E1A0C,#7A4A1A);height:auto;min-height:180px"><span>🤖</span><span class="blog-cat">Tendencias</span></div>
              <div class="blog-body">
                <div class="blog-date">15 Oct 2025 · 10 min lectura</div>
                <h3>IA aplicada a procesos de negocio: casos reales en el sector asegurador</h3>
                <p>Ejemplos concretos de modelos de inteligencia artificial implementados en compañías de seguros españolas con resultados medibles.</p>
                <a href="#" class="btn btn-ghost">Leer artículo</a>
              </div>
            </div>
          </div>
        </div>
        <div style="position:sticky;top:96px">
          <div style="background:var(--off-white);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px">
            <h4 style="font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--navy);margin-bottom:16px">Buscar artículos</h4>
            <input type="text" placeholder="Buscar..." style="width:100%;padding:11px 16px;border:1.5px solid var(--gray-100);border-radius:var(--radius-md);font-family:var(--font-body);font-size:14px;outline:none">
          </div>
          <div style="background:var(--navy);border-radius:var(--radius-lg);padding:28px">
            <h4 style="font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--white);margin-bottom:8px">¿Tienes un proyecto?</h4>
            <p style="font-size:14px;color:rgba(255,255,255,0.45);margin-bottom:20px">Solicita una consulta gratuita con nuestro equipo.</p>
            <a href="#" class="btn btn-primary" onclick="showPage('contacto')" style="width:100%;justify-content:center">Contactar</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ═══════════════════════════════════════════
     CONTACTO
═══════════════════════════════════════════ -->
<div id="page-contacto" class="page-section">
  <div class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="#" onclick="showPage('home')">Inicio</a><span>›</span>
        <span style="color:var(--cyan)">Contacto</span>
      </div>
      <div class="tag">Contacto</div>
      <h1>Hablemos de tu proyecto</h1>
      <p>Cuéntanos tu reto tecnológico. Te respondemos en menos de 24 horas laborables.</p>
    </div>
  </div>
  <section class="section">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info">
          <h3>Información de contacto</h3>
          <div class="contact-item">
            <div class="contact-item-icon">📧</div>
            <div>
              <div class="contact-item-label">Email</div>
              <div class="contact-item-val">info@binatics.net</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">📍</div>
            <div>
              <div class="contact-item-label">Dirección</div>
              <div class="contact-item-val">Barcelona, España</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">🕐</div>
            <div>
              <div class="contact-item-label">Horario de atención</div>
              <div class="contact-item-val">Lun–Vie, 9:00–18:00h</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">🏢</div>
            <div>
              <div class="contact-item-label">CIF</div>
              <div class="contact-item-val">B64283898</div>
            </div>
          </div>
          <div style="margin-top:32px;background:var(--off-white);border-radius:var(--radius-lg);padding:24px">
            <div style="font-family:var(--font-mono);font-size:11px;text-transform:uppercase;letter-spacing:0.1em;color:var(--gray-500);margin-bottom:12px">Sectores en los que trabajamos</div>
            <div style="display:flex;flex-wrap:wrap;gap:8px">
              <span class="tech-tag">🏦 Banca</span>
              <span class="tech-tag">🛡️ Seguros</span>
              <span class="tech-tag">🚗 Automoción</span>
              <span class="tech-tag">📦 Retail</span>
              <span class="tech-tag">🏭 Industria</span>
            </div>
          </div>
        </div>
        <div class="contact-form" id="contactForm">
          <h3 style="font-family:var(--font-display);font-size:24px;font-weight:800;color:var(--navy);margin-bottom:8px">Envíanos un mensaje</h3>
          <p style="font-size:15px;color:var(--text-light);margin-bottom:32px">Todos los campos marcados con <span style="color:var(--cyan)">*</span> son obligatorios.</p>
          <div class="form-row">
            <div class="form-group">
              <label>Nombre <span class="req">*</span></label>
              <input type="text" placeholder="Tu nombre completo">
            </div>
            <div class="form-group">
              <label>Empresa</label>
              <input type="text" placeholder="Nombre de tu empresa">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email <span class="req">*</span></label>
              <input type="email" placeholder="tu@empresa.com">
            </div>
            <div class="form-group">
              <label>Teléfono</label>
              <input type="tel" placeholder="+34 600 000 000">
            </div>
          </div>
          <div class="form-group">
            <label>Servicio de interés</label>
            <select>
              <option value="">Selecciona un servicio...</option>
              <option>Consultoría TI</option>
              <option>Desarrollo Web y Apps</option>
              <option>Arquitectura de Sistemas</option>
              <option>Webservices y APIs</option>
              <option>e-Commerce B2B</option>
              <option>Mantenimiento y Soporte</option>
              <option>Otros</option>
            </select>
          </div>
          <div class="form-group">
            <label>Descripción del proyecto <span class="req">*</span></label>
            <textarea placeholder="Cuéntanos en qué consiste tu proyecto, qué problema quieres resolver y cuál es el plazo aproximado..."></textarea>
          </div>
          <div class="form-check">
            <input type="checkbox" id="privacy">
            <label for="privacy">He leído y acepto la <a href="#">Política de Privacidad</a> y el <a href="#">Aviso Legal</a> de Binatics.</label>
          </div>
          <button class="btn btn-primary form-submit" onclick="submitForm()">Enviar mensaje</button>
          <div class="form-success" id="formSuccess">
            <div style="font-size:48px;margin-bottom:16px">✅</div>
            <h3>¡Mensaje recibido!</h3>
            <p>Gracias por contactar con Binatics. Te respondemos en menos de 24 horas laborables.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php
get_footer();
?>
