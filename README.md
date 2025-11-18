# ETL - Normalización de datos de productos

Este proyecto contine la creación de un ETL (Extract, Transform, Load), desarrollado en PHP Puro como demostración de habilidades de desarrollo y compresión de problemas.
El objetivo es limpiar y estandarizar la información antes de pasarla a un archivo csv limpio y pasar la información a un centro de persistencia en esta caso MYSQL.

---

## 1. Funcionalidades del ETL

El proceso realiza lo siguiente:

### ✔ **Extracción (E)**
- Se lee un archivo CSV con columnas:
  - `nombre`
  - `categoria`
  - `precio`
  - `stock`
  - `fecha`
  - `sku`

### **Transformación (T)**
Incluye varias validaciones y sanitización:

- **Sanitización de texto** (`sanitize`)  
  Quita espacios y caracteres no deseados.

- **Validación de email** (si aplica)  
  Usado como ejemplo práctico con `filter_var()`.

- **Normalización de números** (`normalizarNumero`)  
  Convierte precios en diferentes formatos:
  - LATAM: `1.800.000,50`
  - US: `1,800,000.50`
  - Formatos mixtos
  - Sin decimales
  - Hasta 4 decimales

  El objetivo es obtener siempre un valor final en formato **float estándar**, por ejemplo:  
  `1800000.50`

- **Validación de stock**  
  - Valores negativos pasan como 0.
  - Valores vacíos pasan como 0.

- **Validación de fecha**  
  - Se convierte a formato `Y-m-d`.
  - Se descartan fechas inválidas.

### **Carga (L)**
Actualmente este ejemplo:
- Crea un archivo CSV con los datos actualizados.
- Inserta los datos actualizados en MYSQL.

---

## Autor

Desarrollado como demostración de habilidades en PHP y procesos ETL.
