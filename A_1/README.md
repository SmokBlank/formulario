# Sistema de Gestión de Productos Eléctricos (PHP + HTML)

Este proyecto es una aplicación web simple desarrollada con PHP y HTML, sin base de datos.  
El sistema permite seleccionar productos eléctricos desde un listado predefinido y registrar su precio y cantidad disponible.  
Si un producto ya existe, se actualizan automáticamente sus datos.

---

## Descripción General

El objetivo del sistema es facilitar la administración básica de inventario para productos eléctricos.  
El usuario puede seleccionar un tipo de producto, asignarle precio y stock, y visualizar la información en una tabla dinámica.

---

## Funcionalidades

- Selección de productos eléctricos desde un rango predefinido:
  - Caja de conexiones
  - Multímetro
  - Disyuntor
  - Cables
  - Enchufes
- Registro de precio y cantidad para cada producto.
- Actualización automática de datos cuando el producto ya existe.
- Persistencia temporal de los datos mediante variables de sesión (`$_SESSION`).
- Interfaz simple y funcional, ejecutable en cualquier servidor local PHP.

---

## Estructura del Proyecto

sistema_productos/
│
├── index.php       # Código principal (formulario y tabla)
├── style.css       # Estilos (opcional)
└── README.md       # Documentación del proyecto

---

## Requisitos

- Servidor local con soporte PHP (por ejemplo, XAMPP, WAMP o Laragon).
- Navegador web actualizado.

---

## Instrucciones de Ejecución

1. Instalar y ejecutar el servidor local (por ejemplo, XAMPP).
2. Copiar la carpeta `sistema_productos` dentro de la carpeta `htdocs` del servidor:
   C:\xampp\htdocs\
3. Iniciar el servicio Apache desde el panel de control de XAMPP.
4. Abrir el navegador y acceder a la siguiente dirección:
   http://localhost/sistema_productos/

---

## Ejemplo de Uso

1. Seleccionar un producto eléctrico desde el menú desplegable.  
2. Ingresar el precio del producto.  
3. Ingresar la cantidad o stock disponible.  
4. Presionar el botón **Agregar / Actualizar**.  

El producto aparecerá en la tabla con los datos ingresados.  
Si se vuelve a seleccionar el mismo producto y se ingresan nuevos valores, estos reemplazarán los anteriores.

---

## Ejemplo de Interfaz

-----------------------------------------------
Producto: [Caja de conexiones ▼]
Precio:   [     ]
Stock:    [     ]
[Agregar / Actualizar]
-----------------------------------------------

Inventario Actual
-----------------------------------------------
| Producto        | Precio (Bs) | Stock        |
-----------------------------------------------
| Multímetro      | 120.50      | 15           |
| Disyuntor       | 85.00       | 10           |
-----------------------------------------------

---

## Tecnologías Utilizadas

- Lenguaje Backend: PHP 7 o superior  
- Frontend: HTML5 y CSS3  
- Sesiones PHP: para manejo temporal del inventario  
- Entorno: Servidor local (XAMPP o similar)

---

## Futuras Mejoras

- Conexión con base de datos MySQL para persistencia real.  
- Implementación de un sistema de eliminación de productos.  
- Validaciones avanzadas en el formulario.  
- Exportación de datos a formatos como CSV o PDF.  

---

## Autor

Mark  
Ingeniero de Sistemas y Desarrollador Web  
Especialista en aplicaciones empresariales y sistemas de automatización.
