# Archer AI WordPress Theme — Setup Instructions

## Installation

1. Zip the entire `archer-theme/` folder
2. WordPress Admin → **Apariencia → Temas → Subir tema** → selecciona el `.zip` → Instalar → Activar

## Page Setup

3. Crear página **"Inicio"** → Publicar → en Atributos de página seleccionar plantilla **"Front Page"** (o dejar por defecto si es la página de inicio)
4. **Ajustes → Lectura → Página de inicio estática** → seleccionar "Inicio"
5. Crear página **"Aviso de Privacidad"** → seleccionar plantilla **"Aviso de Privacidad"** → Slug: `aviso-de-privacidad`
6. Crear página **"Términos y Condiciones"** → seleccionar plantilla **"Términos y Condiciones"** → Slug: `terminos-y-condiciones`

## Navigation Menu

7. **Apariencia → Menús** → Crear menú "Principal" → agregar páginas deseadas → asignar ubicación **"Menú Principal"** → Guardar menú

## Contact Form

El formulario de contacto envía correos automáticamente a `hola@archer.marketing` usando `wp_mail()` nativo de WordPress. No se requieren plugins adicionales.

Para verificar que los correos se envían correctamente instala el plugin **WP Mail SMTP** y configura tu servidor SMTP.

## Video Hero

El video del hero carga desde CloudFront CDN — no necesitas subir ningún archivo de video.

## Security

- Todos los envíos del formulario están protegidos con nonces de WordPress (CSRF).
- Los datos del formulario son sanitizados antes de procesarse.

## Notes

- El efecto "shiny text" es CSS puro, sin dependencia de JavaScript.
- El menú móvil incluye overlay con animación del hamburger.
- Las secciones tienen animación fade-in con IntersectionObserver.
