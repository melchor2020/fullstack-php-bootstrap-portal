# Security Baseline for Production PHP Portals / Línea Base de Seguridad para Portales PHP

**Author / Autor:** Melchor Armando Morales García  
---
**Context / Contexto:** Full-stack web applications and database-backed portals / Aplicaciones web *full-stack* y portales con base de datos  
**Focus / Enfoque:** SQLi prevention, XSS escaping, and secret isolation / Prevención de SQLi, escape XSS y aislamiento de secretos

---

## Core Security Controls / Controles clave

1. **Prepared Statements (PDO) / Consultas preparadas:** Disable emulated prepares (`PDO::ATTR_EMULATE_PREPARES => false`) and parameterize every SQL query. / Desactiva emulación de *prepares* y parametriza cada consulta SQL.
2. **Output Escaping / Escape de salida:** Wrap dynamic HTML output with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` to block XSS. / Escapa toda salida dinámica en HTML para bloquear XSS.
3. **HTTP Security Headers / Cabeceras HTTP:** Send `X-Frame-Options`, `X-Content-Type-Options`, and `Referrer-Policy` on every response. / Envía cabeceras de seguridad básicas en cada respuesta.
4. **Secret Isolation / Aislamiento de secretos:** Never commit `.env` files; expose only `.env.example` with placeholder values. / Nunca subas archivos `.env`; publica únicamente `.env.example` con valores de ejemplo.
