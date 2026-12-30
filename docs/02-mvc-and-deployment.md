# Web Root Isolation and Production Deployment / Aislamiento de Web Root y Despliegue en Producción

**Author / Autor:** Melchor Armando Morales García  
---

**Context / Contexto:** Apache/Nginx hosting and maintainable PHP structure / Hosting Apache/Nginx y estructura mantenible en PHP  
**Focus / Enfoque:** Document root hardening and repeatable releases / Endurecimiento del *document root* y despliegues repetibles

---

## Key Practices / Prácticas clave

1. **Expose Only `public/` / Exponer solo `public/`:** Point Nginx or Apache `DocumentRoot` to `public/` so `config/` and `.env` remain unreachable over HTTP. / Apunta el `DocumentRoot` de Nginx o Apache a `public/` para mantener `config/` y `.env` inaccesibles vía HTTP.
2. **Disable Debug Output / Desactivar modo depuración:** Set `APP_DEBUG=false` and log errors internally instead of displaying stack traces to end users. / Usa `APP_DEBUG=false` y registra errores en logs internos sin mostrar trazas al usuario.
3. **TLS Everywhere / TLS obligatorio:** Terminate HTTPS at the reverse proxy and enforce HTTP-to-HTTPS redirects. / Termina HTTPS en el proxy inverso y fuerza redirección desde HTTP.
