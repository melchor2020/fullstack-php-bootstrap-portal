# fullstack-php-bootstrap-portal

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Security](https://img.shields.io/badge/Security-PDO%20%26%20CSRF-0A66C2?style=for-the-badge)](#)

  **Autor / Author:** Melchor Armando Morales García — LinkedIn | GitHub

**EN:** Full-stack web portal built with **PHP 8.2+**, **MySQL (PDO)**, and **Bootstrap 5**, structured with production standards: separation of config and public web root, prepared statements against SQL injection, and bilingual technical docs.

**ES:** Portal web *full-stack* en **PHP 8.2+**, **MySQL (PDO)** y **Bootstrap 5**, estructurado bajo estándares de producción: separación de configuración y código público, consultas preparadas contra inyección SQL y documentación técnica bilingüe. 

---

## Arquitectura / Architecture

```mermaid
flowchart LR
    U[Browser / Client] --> B[Bootstrap 5 UI]
    B --> P[public/index.php]
    P --> C[config/database.php]
    C --> E[.env Variables]
    C --> DB[(MySQL 8.0 / PDO)]
