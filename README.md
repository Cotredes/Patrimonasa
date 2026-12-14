<div align="center">

# 🏠 Patrimonasa

### *Esta es mi casa. Aquí están sus papeles. Sé cómo verlos y cómo añadir otro.*

**El archivo privado de la familia para saber qué tenemos, dónde está y dónde están sus papeles.**
Casas, terrenos, vehículos y recuerdos — con sus fotos, documentos y fechas importantes —
en un solo lugar tranquilo, pensado para que una persona mayor lo use sin miedo.

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Tailwind v4](https://img.shields.io/badge/Tailwind-v4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite 8](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)](https://vite.dev)
[![SQLite](https://img.shields.io/badge/SQLite-local-003B57?logo=sqlite&logoColor=white)](https://www.sqlite.org)
[![Tests 24 en verde](https://img.shields.io/badge/tests-24_en_verde-brightgreen?logo=phpunit&logoColor=white)](#-cómo-probarlo)

*Privado por diseño · Sin finanzas · Sin registro público · En español claro*

[💛 Por qué existe](#-por-qué-existe) ·
[✨ Qué hace hoy](#-qué-puedes-hacer-hoy) ·
[🚀 Pruébalo en 2 minutos](#-ponla-en-marcha-en-2-minutos) ·
[🗺️ Roadmap](#️-hacia-dónde-va)

</div>

---

> ✅ **Estado actual (18 sep 2026):** primera versión familiar funcionando en local y preparada para producción en `patrimonio.casetashormigon.es`.
> Acceso familiar privado, bienes, categorías, documentos y fotos protegidos, buscador único,
> recordatorios, favoritos, archivado, papelera con restauración, exportación ZIP por bien
> e instalación como aplicación web. Detalle en [`AGENTS.md`](AGENTS.md) → Historial de cambios.

---

## 💛 Por qué existe

En cada familia hay una carpeta, un cajón o una caja con escrituras, planos, seguros e ITV.
Cuando hace falta un papel, nadie sabe dónde está.

**Patrimonasa pone orden con calma:**

| Antes 😟 | Con Patrimonasa 😌 |
|----------|-------------------|
| «¿Dónde están las escrituras de la casa del pueblo?» | Ficha **Casa del pueblo** → pestaña documentos → *Escrituras* |
| Fotos sueltas en varios móviles | Fotos del bien guardadas junto a sus papeles |
| «¿Cuándo pasa la ITV el coche?» | Recordatorio sencillo con fecha y bien relacionado |
| Miedo a borrar algo importante | Nada se borra del todo: primero **papelera**, luego restaurar |

**Lo que no es:** no lleva cuentas, gastos, valoraciones, alquileres ni redes sociales.
Solo **bienes, papeles, fotos y recordatorios**. Y eso lo hace bien.

---

## ✨ Qué puedes hacer hoy

<table>
<tr>
<td width="50%">

### 🏡 Mis bienes
Crea un bien solo con **tipo + nombre**.
El resto se completa después, sin prisa.
Edita, marca ⭐ favorito y archiva sin perder papeles;
los archivados se ven y se **recuperan** con un toque.

### 📄 Documentos y fotos
Sube varios PDF o fotos a la vez desde el
ordenador o el móvil. Las **fotos se guardan
solas al elegirlas**. Títulos comprensibles
como *«Escrituras de la casa»*. Un papel se puede
guardar desde cualquier sitio, aunque aún no
sepas de qué bien es.

### 🔍 Un buscador para todo
Una sola caja grande arriba del todo; los
resultados salen **justo debajo**, sin nada más.
Encuentra por nombre, localidad, matrícula,
título o nombre de archivo.

</td>
<td width="50%">

### 🔔 Recordatorios tranquilos
Fechas que importan — ITV, seguros, revisiones —
ligadas a su bien. Márcalas como hechas
cuando toquen.

### 🗂️ Archivar y papelera
Archivar guarda y esconde sin borrar.
La papelera permite **restaurar** y solo la
persona administradora puede borrar del todo.

### 📦 Llévatelo contigo
Descarga un bien completo con sus datos,
documentos y fotos en un **ZIP**.
Instálala desde Chrome como aplicación.

</td>
</tr>
</table>

Además: categorías vivas con dibujos para elegir (crear, renombrar, archivar y reactivar), formulario de datos que solo enseña lo que toca a cada tipo de bien, ubicación de Google Maps por bien con botón directo en su ficha, flecha **← Volver** grande en todas las pantallas y mensajes claros como *«Los datos de Casa del pueblo se han guardado»*.

---

## 🧑‍🦳 Diseñada para mi padre

> Si él puede usarla sin llamar para preguntar, cualquiera puede.

- 🔠 **Texto grande y legible**, botones amplios y bien separados.
- 🗣️ **Español llano**, iconos siempre con texto, pocas decisiones a la vez.
- 🧭 **Navegación estable:** Inicio · Mis bienes · Documentos · Recordatorios. En el móvil, **barra fija abajo** con un botón ＋ Añadir en el centro.
- 🏠 **Inicio con 4 botones grandes** («Añadir un bien», «Guardar un papel», «Ver todos los papeles», «Apuntar una fecha») y aviso si hay una fecha cerca.
- ❗ **Errores en español llano**, por ejemplo *«Falta rellenar el nombre.»*
- ↩️ **Todo se puede deshacer:** archivar, papelera, restaurar.
- 📱 Funciona con ratón, teclado y dedo, en ordenador, tableta y móvil.
- ⌨️ Accesible: salto al contenido, etiquetas claras y contraste cuidado.

---

## 🚀 Ponla en marcha en 2 minutos (Laragon / Windows)

```powershell
# 1. Primera vez: instala, genera clave, migra y compila
composer setup

# 2. Desarrollo diario: servidor + cola + logs + vite
composer dev

# 3. Abre en el navegador
http://localhost:8000
```

> La primera vez se crea la base SQLite local (`database/database.sqlite`).
> Ese archivo viaja vacío en Git: **nunca subas datos reales de tu familia.**

### 🧪 Comprueba que todo va bien

```powershell
composer test           # 24 pruebas en verde
npm run build           # compilación frontend
vendor/bin/pint --test  # estilo PHP (arreglar con vendor/bin/pint)
```

---

## 📸 Cómo se ve

Estamos preparando capturas reales con datos de ejemplo (sin papeles de verdad).

Si quieres añadirlas, guarda las imágenes en `docs/capturas/` y avísanos para enlazarlas aquí:

- `inicio.png` → Inicio con buscador grande
- `ficha-bien.png` → Ficha con foto, documentos y recordatorios
- `movil.png` → Vista en móvil con botones amplios

_Nada de imágenes falsas: solo lo que ya funciona de verdad._

---

## 🌐 Producción en Loading

Dominio privado: `https://patrimonio.casetashormigon.es` · PHP 8.3 · Despliegue por SSH con copia de seguridad automática.

<details>
<summary><strong>Ver guía de despliegue (clic para abrir)</strong></summary>

<br>

**Primera instalación (una sola vez, por SSH):**

1. Raíz de documentos del subdominio → `/patrimonio.casetashormigon.es/app/public`.
2. Copia `.env.production.example` a `.env`, rellena `DB_*` y genera clave:
   `/ldnwebserver/php83/bin/php artisan key:generate --force`
3. Publica con el comando único de abajo. Crea las tablas sin borrar nada.
4. Primera cuenta (privada, por SSH):
   `/ldnwebserver/php83/bin/php artisan patrimonasa:crear-usuario tu@correo.es --nombre="Tu nombre" --admin`
   No hay registro público: nadie puede apropiarse de la cuenta antes que tú.

**Publicar una nueva versión (desde este ordenador):**

```powershell
npm run build
composer test
git add -A; git commit -m "Descripción del cambio"; git push origin main
```

**Actualizar el servidor (único comando, por SSH):**

```bash
cd /patrimonio.casetashormigon.es/app && git pull --ff-only origin main && bash scripts/deploy-loading.sh
```

El script comprueba requisitos, valida `.env` sin modificarlo jamás, guarda copia real de la base de datos, migra y regenera cachés. Si falla, reabre el servicio y deja la copia en `../copias-seguridad`. Detalles en la cabecera del script.

> Documentos y fotos solo se sirven a usuarios identificados. `.env`, clave, base de datos y archivos subidos se conservan en cada actualización.

</details>

---

## 🔒 Privado por diseño

- Sin registro abierto. Las cuentas familiares se crean por comando privado.
- Sin enlaces públicos. Ver y descargar exigen haber entrado con cuenta.
- Sin finanzas. Nada de cuentas, gastos ni valoraciones.
- Repositorio público sin secretos: `.env`, base de datos, claves y copias están ignorados en Git y nunca se suben. Solo viajan plantillas vacías de ejemplo.
- Fotos solo JPG/PNG/WebP, freno anti-contraseñas en el acceso y aviso antes de borrar algo para siempre.
- Repositorio familiar: no subas `database.sqlite` con datos reales ni fotos de documentos verdaderos a modo de ejemplo.

---

## 🗺️ Hacia dónde va

Queremos recorridos completos, no botones de adorno. Cuando algo funciona de principio a fin — crear, guardar, volver a abrir, buscar, archivar y restaurar — lo marcamos ✅.

- [x] Acceso familiar con zona privada y documentos protegidos
- [x] Mis bienes: crear con tipo + nombre y editar después
- [x] Ficha del bien: foto principal, información, documentos, fotos, notas y recordatorios
- [x] Documentos: subida múltiple, título comprensible, ver / descargar / papelera
- [x] Fotos: varias por bien, principal, vista ampliada, guardado automático
- [x] Buscador único de bienes y documentos
- [x] Categorías vivas: crear, renombrar, archivar y reactivar sin perder bienes
- [x] Guardar un papel desde cualquier pantalla (con o sin bien asignado)
- [x] Bienes archivados visibles y recuperables
- [x] Archivar y papelera con restauración y borrado definitivo solo admin
- [x] Recordatorios sencillos con fecha y bien relacionado
- [x] Exportar un bien en ZIP con datos, documentos y fotos
- [ ] Administración de usuarios desde la propia aplicación
- [ ] Duplicados / versiones de documentos y relaciones entre bienes
- [ ] Exportación completa de la familia con copia restaurable

---

## 🧪 Cómo probarlo paso a paso

1. Entra en `http://localhost:8000` y entra con tu cuenta familiar.*
2. Pulsa **Añadir un bien**, elige vivienda y escribe *Casa del pueblo*.
3. Añade una foto (se guarda sola) y la localidad desde **Editar datos**.
4. En la ficha pulsa **Añadir papel**, elige un PDF, toca *Escritura* y **Guardar**.
5. Desde el Inicio pulsa **Guardar un papel** y súbelo sin elegir bien: sale en Documentos como *Sin bien asignado*.
6. Busca *pueblo* en el Inicio: los resultados salen justo debajo del buscador.
7. Archiva el bien, encuéntralo en **Más → Bienes archivados** y pulsa **Recuperarlo**; prueba también la papelera y el ZIP.
8. Desde Chrome usa **Instalar Patrimonasa** para abrirla como aplicación.

\* Ya no hay registro público: la primera cuenta se crea con `php artisan patrimonasa:crear-usuario`.
En local ya existen cuentas familiares de prueba (credenciales comunicadas fuera del código, nunca en el repo).

> Si algún paso falla o un botón no hace nada, es un error: cuéntanoslo. No presentamos funciones a medias como terminadas.

---

## 📁 Estructura (resumen)

```
app/            Modelos y controladores (Asset, Document, Category, Reminder…)
routes/web.php  Rutas principales (bienes, documentos, fotos, papelera…)
resources/      Vistas Blade + CSS + JS (Vite + Tailwind v4)
database/       Migraciones + SQLite local (vacía en Git)
tests/          24 tests Feature de recorridos críticos
scripts/        Despliegue Loading con copia de seguridad
AGENTS.md       Guía viva + historial de cambios del proyecto
```

**Tecnología:** Laravel 13 · PHP 8.3 · Vite 8 · Tailwind CSS v4 (CSS-first, sin `tailwind.config.js`) · SQLite

---

## 📝 Diario del proyecto

Cada cambio queda apuntado el mismo día en `AGENTS.md` (tabla *Historial de cambios*) y en este `README` (*Estado*, *Cómo probarlo* o *Roadmap*). Sin tecnicismos, con tono claro y cálido.

---

<div align="center">

✦

**Hecho por Ángel Muñoz con mucho cariño**

*Hecho con calma en casa, para que los papeles de la familia estén siempre a mano.* 🏠

</div>
