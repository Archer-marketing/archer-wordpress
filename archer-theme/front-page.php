<?php get_header(); ?>

<?php if ( isset( $_GET['enviado'] ) && $_GET['enviado'] === '1' ) : ?>
<div class="success-banner" id="success-banner" role="alert">
    <p>✓ ¡Gracias! Te contactaremos pronto para agendar tu diagnóstico.</p>
    <button onclick="document.getElementById('success-banner').style.display='none'" aria-label="Cerrar">×</button>
</div>
<?php endif; ?>

<!-- HERO -->
<section class="hero fade-in">
    <video autoplay loop muted playsinline class="hero-video" aria-hidden="true">
        <source src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260328_105406_16f4600d-7a92-4292-b96e-b19156c7830a.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="hero-content">
        <div class="hero-top-text" aria-hidden="true">
            <p>Automatizamos ventas, seguimiento y atención al cliente con IA, CRM y WhatsApp.</p>
            <p class="text-right">10+ Giros de negocio automatizados !</p>
        </div>
        <div class="hero-center">
            <span class="hero-label">Partners Certificados Kommo · IA + CRM + WhatsApp</span>
            <h1 class="hero-heading">
                Deja que una<br>
                <span class="shiny-text">máquina se encargue.</span>
            </h1>
            <a href="#contacto" class="hero-cta">
                Agenda tu diagnóstico gratuito
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <strong>5+</strong>
                <span>Años de experiencia</span>
            </div>
            <div class="stat">
                <strong>100%</strong>
                <span>Soluciones a medida</span>
            </div>
            <div class="stat">
                <strong>10+</strong>
                <span>Giros atendidos</span>
            </div>
            <div class="stat">
                <strong>0</strong>
                <span>Paquetes genéricos</span>
            </div>
        </div>
    </div>
</section>

<!-- TAGLINE STRIP -->
<section class="tagline-strip">
    <p>"Sistemas que trabajan cuando tú no puedes."</p>
</section>

<!-- INDUSTRY BLOCKS -->
<section class="industry-section">

    <div class="industry-block">
        <div class="ind-content fade-in">
            <span class="ind-label">Ecommerce</span>
            <h2>LIFE CYCLE STRATEGY</h2>
            <p>Construimos journeys automatizados que convierten visitantes en compradores y compradores en clientes recurrentes. Desde el primer clic hasta la recompra, cada etapa del ciclo de vida activa flujos inteligentes vía WhatsApp, email y CRM que trabajan sin intervención humana.</p>
            <a href="#contacto" class="ind-btn">Ver detalles →</a>
        </div>
        <div class="ind-photo photo-ecommerce" aria-hidden="true"></div>
    </div>

    <div class="industry-block reverse">
        <div class="ind-content fade-in">
            <span class="ind-label">Hoteles &amp; Hospitalidad</span>
            <h2>GUEST SYSTEM</h2>
            <p>Automatiza desde la primera consulta hasta el check-out y la reseña. Sistema de pre-arrival, upselling automático de habitaciones y servicios, atención 24/7 por WhatsApp y seguimiento post-estancia para incentivar la lealtad sin esfuerzo del equipo.</p>
            <a href="#contacto" class="ind-btn">Ver detalles →</a>
        </div>
        <div class="ind-photo photo-hotel" aria-hidden="true"></div>
    </div>

    <div class="industry-block">
        <div class="ind-content fade-in">
            <span class="ind-label">Servicios &amp; Consultoría</span>
            <h2>BOOKING AGENT</h2>
            <p>Un agente de IA que califica leads, responde dudas frecuentes y agenda citas en tu calendario automáticamente. Tus prospectos obtienen respuesta inmediata a cualquier hora; tú recibes sólo las reuniones con las personas correctas, listas para avanzar.</p>
            <a href="#contacto" class="ind-btn">Ver detalles →</a>
        </div>
        <div class="ind-photo photo-booking" aria-hidden="true"></div>
    </div>

</section>

<!-- DOLORES -->
<section class="dolores" id="por-que-archer">
    <div class="section-header fade-in">
        <span class="section-label">¿Por qué Archer?</span>
        <h2>¿Alguno de estos escenarios<br>te suena familiar?</h2>
    </div>
    <div class="dolor-grid fade-in">
        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Se nos van los leads</h4>
            <p>Respuesta tarde, cliente se va con otro.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Primer contacto WhatsApp automático en segundos, cualquier hora.</p>
        </div>

        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Todo es manual</h4>
            <p>Cada tarea depende de que alguien la recuerde y la ejecute.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Flujos automáticos que se ejecutan solos, sin errores, sin recordar.</p>
        </div>

        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Sin visibilidad</h4>
            <p>No sé dónde está cada prospecto ni qué está pasando en la operación.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Info centralizada + alertas automáticas al instante.</p>
        </div>

        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Todo depende de mí</h4>
            <p>Si yo no lo hago, no pasa. El negocio para cuando me ausento.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Sistemas por reglas. La operación sigue aunque cambien las personas.</p>
        </div>

        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Crecer cuesta más</h4>
            <p>Más clientes significa contratar más gente. El margen no mejora.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Automatización para absorber volumen sin crecer en personal.</p>
        </div>

        <div class="dolor-cell pain">
            <span class="cell-tag pain-tag">DOLOR</span>
            <h4>Ya lo intenté</h4>
            <p>Compré herramientas que nadie usa. Pagué integraciones que no funcionaron.</p>
        </div>
        <div class="dolor-cell fix">
            <span class="cell-tag fix-tag">ARCHER</span>
            <p>Diagnóstico real primero. Nada implementado sin entender tu negocio.</p>
        </div>
    </div>
</section>

<!-- DIFERENCIADORES -->
<section class="diferencia">
    <div class="section-header fade-in">
        <span class="section-label">Lo que nos hace diferentes</span>
        <h2>No desaparecemos al entregar.</h2>
        <p class="section-sub">Cinco razones por las que Archer no es otra agencia de automatización.</p>
    </div>
    <div class="dif-grid fade-in">
        <div class="dif-card">
            <span class="dif-num">01</span>
            <h3>Diagnosticamos primero</h3>
            <p>Antes de herramientas o precios, entendemos cómo opera tu negocio. Esta sesión tiene valor por sí sola.</p>
        </div>
        <div class="dif-card">
            <span class="dif-num">02</span>
            <h3>La solución se adapta a ti</h3>
            <p>No adaptas tu empresa a un paquete. Diseñamos para cómo operas tú — no al revés.</p>
        </div>
        <div class="dif-card">
            <span class="dif-num">03</span>
            <h3>5+ años de experiencia real</h3>
            <p>Restaurantes, ecommerce, servicios, distribuidoras. Contexto que no se copia rápido.</p>
        </div>
        <div class="dif-card">
            <span class="dif-num">04</span>
            <h3>Partners certificados Kommo</h3>
            <p>No solo instalamos el CRM — diseñamos el proceso de ventas dentro de él para adopción real.</p>
        </div>
        <div class="dif-card">
            <span class="dif-num">05</span>
            <h3>El sistema escala contigo</h3>
            <p>Monitoreamos, ajustamos y evolucionamos junto con tu negocio.</p>
        </div>
    </div>
</section>

<!-- CONTACTO -->
<section class="contacto" id="contacto">
    <div class="contacto-inner fade-in">
        <span class="section-label">Diagnóstico gratuito</span>
        <h2>¿Tu negocio está listo para <em>escalar</em>?</h2>
        <p>Tu negocio merece ser escuchado. Cuéntanos qué necesitas y encontramos la solución correcta juntos.</p>

        <form class="archer-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
            <?php wp_nonce_field( 'archer_contact', 'archer_nonce' ); ?>
            <input type="hidden" name="action" value="archer_contact">
            <input type="text" name="nombre" placeholder="Nombre" required autocomplete="name">
            <input type="email" name="email" placeholder="Email" required autocomplete="email">
            <input type="tel" name="whatsapp" placeholder="WhatsApp" autocomplete="tel">
            <textarea name="mensaje" placeholder="¿Cuál es tu mayor reto operativo hoy?" rows="5"></textarea>
            <button type="submit">Agendar diagnóstico gratuito →</button>
        </form>
        <p class="form-note">Sin costo · Sin compromiso · Con valor desde la primera sesión</p>
    </div>
</section>

<?php get_footer(); ?>
