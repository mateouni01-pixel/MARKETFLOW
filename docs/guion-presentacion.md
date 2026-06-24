# Guion de presentación — Backend Facturación SaaS

**Duración sugerida:** 8–10 minutos (3 estudiantes, ~3 min cada uno)

**Abrir diapositivas:** `docs/presentacion-backend.html` en Chrome/Edge  
**Flechas ← →** o botones para avanzar | **Ctrl+P** para imprimir/PDF

---

## Estudiante 1 — Introducción y arquitectura (diapositivas 1–3)

### Diapositiva 1 — Portada
> "Buenos días/tardes. Somos [nombres]. Presentamos el avance del backend de nuestro sistema SaaS de facturación para supermercados, desarrollado en Laravel con base de datos MySQL en Laragon."

### Diapositiva 2 — Problema
> "Identificamos que los supermercados pequeños tienen filas largas en caja, errores de inventario y facturas incompletas. Nuestro backend unifica productos, clientes, ventas, compras y cierre de caja en una sola plataforma."

### Diapositiva 3 — Stack y estado
> "Usamos Laravel 13, PHP 8.3 y MySQL con la base facturacion_db. Ya tenemos implementados: autenticación, CRUD de productos y clientes, ventas con PDF, compras y cierre de caja."

**Pasa la palabra al Estudiante 2.**

---

## Estudiante 2 — Auth y CRUD (diapositivas 4–6)

### Diapositiva 4 — Login y Registro
> "Implementamos AuthController con login, registro y logout. Las rutas internas están protegidas con middleware auth: sin cuenta no se puede vender ni cerrar caja."

**DEMO:** Mostrar `/register` o login con `admin@facturacion.com` / `password123` → entrar al panel.

### Diapositiva 5 — Clientes
> "El ClienteController tiene CRUD completo. Guardamos nombre, CI/NIT, teléfono y dirección. Estos datos se usan después en la factura."

**DEMO:** Ir a `/clientes` → mostrar listado o crear uno nuevo.

### Diapositiva 6 — Productos
> "Productos ya tenía CRUD funcional. Cada producto tiene código, precios, stock y relación con categoría y proveedor."

**DEMO:** `/productos` → mostrar tabla. Opcional: abrir Heidi y mostrar tabla `productos`.

**Pasa la palabra al Estudiante 3.**

---

## Estudiante 3 — Ventas, Compras y Cierre (diapositivas 7–10)

### Diapositiva 7 — Ventas y factura
> "En ventas usamos transacciones de base de datos: guardamos la venta, el detalle de cada producto y descontamos stock. La factura PDF incluye CI, nombre completo, fecha y lista de productos."

**DEMO:** `/ventas` → llenar CI y nombre → agregar producto → Finalizar → se descarga el PDF.

### Diapositiva 8 — Compras
> "En compras registramos proveedor y productos. Al guardar, el stock sube automáticamente. Todo queda en las tablas compras y detalle_compras."

**DEMO:** `/compras` → mostrar historial o crear una compra rápida.

### Diapositiva 9 — Cierre de caja
> "El dashboard muestra ventas del día por efectivo, QR y tarjeta. Al cerrar caja, las ventas se archivan en cierres_caja y los contadores del día se reinician."

**DEMO:** `/dashboard` → mostrar totales → botón cerrar caja (si hay ventas del día).

### Diapositiva 10 — Conclusión
> "En resumen, el backend cumple los requerimientos del análisis: usuarios autenticados, CRUD, facturación con datos del cliente, control de inventario y cierre de turno. ¿Preguntas?"

---

## Checklist antes de presentar

- [ ] Laragon encendido (Apache + MySQL)
- [ ] Proyecto abierto en `http://facturacion.test`
- [ ] Usuario admin o cuenta de prueba lista
- [ ] Al menos 1 producto con stock en la BD
- [ ] Poner nombres reales en portada y repositorio GitHub
- [ ] Probar demo de venta + PDF una vez antes de exponer

## Reparto sugerido si el profesor pregunta "¿quién hizo qué?"

| Estudiante | Responsabilidad en el proyecto |
|------------|-------------------------------|
| 1 | Análisis del problema, BD, migraciones, arquitectura |
| 2 | Auth, Clientes, Productos |
| 3 | Ventas, Compras, Dashboard, Cierre de caja, Factura PDF |

*(Ajusten según lo que realmente hizo cada integrante del grupo.)*
