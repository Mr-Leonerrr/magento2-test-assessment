# Magento 2 – Technical Assessment

Solución desarrollada como parte de una prueba técnica de Magento 2, enfocada en la creación de módulos personalizados, implementación de controladores frontend, herencia de temas, personalización de interfaces y sobrescritura de clases existentes.

El proyecto fue desarrollado utilizando **Magento Open Source 2.4.9 y PHP 8.5**, siguiendo los mecanismos de extensión y las buenas prácticas de desarrollo de Magento.

## Objetivos

- Crear un módulo personalizado llamado `VendorTest_HelloWorld`.
- Implementar un controlador frontend en la ruta `/helloworld/index/index`.
- Mostrar el mensaje "Hola Mundo desde mi módulo".
- Crear un tema personalizado llamado `customtheme`, basado en `Magento/luma`.
- Reemplazar el logo predeterminado de la tienda por una imagen personalizada.
- Mostrar el título del producto en color rojo en la página de detalle.
- Sobrescribir la clase `Magento\Catalog\Block\Product\View\Description`.
- Agregar un mensaje personalizado al final de la descripción del producto, conservando su contenido original.
- Documentar los pasos de instalación, ejecución, decisiones técnicas y supuestos considerados.

## Tecnologías utilizadas

| Tecnología | Versión |
|---|---|
| Magento Open Source | 2.4.9 |
| PHP | 8.5 |
| Composer | 2.x |

Otras tecnologías y herramientas utilizadas:

- XML
- LESS / CSS
- MySQL
- OpenSearch
- Git

## Estructura del proyecto

La siguiente estructura corresponde a los archivos personalizados desarrollados para la prueba técnica:

```text
app/
├── code/
│   └── VendorTest/
│       └── HelloWorld/
│           ├── Block/
│           │   └── Product/
│           │       └── View/
│           │           └── DescriptionOverride.php
│           ├── Controller/
│           │   └── Index/
│           │       └── Index.php
│           ├── etc/
│           │   ├── frontend/
│           │   │   └── routes.xml
│           │   ├── di.xml
│           │   └── module.xml
│           └── registration.php
└── design/
    └── frontend/
        └── VendorTest/
            └── customtheme/
                ├── Magento_Theme/
                │   └── layout/
                │       └── default.xml
                ├── web/
                │   ├── css/
                │   │   └── source/
                │   │       └── _extend.less
                │   └── images/
                │       └── logo.png
                ├── registration.php
                └── theme.xml
```

## Implementación

### 1. Módulo HelloWorld

Se desarrolló un módulo personalizado siguiendo la arquitectura modular de Magento 2.

| Propiedad | Valor |
|---|---|
| Nombre | `VendorTest_HelloWorld` |
| Ubicación | `app/code/VendorTest/HelloWorld` |
| Área | Frontend |
| Método HTTP | GET |
| Tipo de respuesta | Raw |
| Ruta | `/helloworld/index/index` |

El módulo se registra mediante `registration.php` y se declara en `etc/module.xml`. La ruta frontend se configura mediante `etc/frontend/routes.xml`.

El controlador utiliza `RawFactory` mediante inyección de dependencias para generar una respuesta HTTP directa, sin necesidad de renderizar una página completa.

```php
public function execute(): Raw
{
    $result = $this->rawFactory->create();
    $result->setContents('Hola Mundo desde mi módulo');

    return $result;
}
```

Resultado esperado:

```text
Hola Mundo desde mi módulo
```

### 2. Tema personalizado

Se creó un tema frontend que hereda los estilos, layouts, plantillas y recursos del tema nativo Luma.

| Propiedad | Valor |
|---|---|
| Nombre | Custom Theme |
| Identificador | `VendorTest/customtheme` |
| Tema padre | `Magento/luma` |
| Área | Frontend |
| Ubicación | `app/design/frontend/VendorTest/customtheme` |

La herencia se establece mediante el archivo `theme.xml`:

```xml
<?xml version="1.0"?>
<theme xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
       xsi:noNamespaceSchemaLocation="urn:magento:framework:Config/etc/theme.xsd">
    <title>Custom Theme</title>
    <parent>Magento/luma</parent>
</theme>
```

Este enfoque permite personalizar la apariencia de la tienda sin modificar los archivos originales de Magento.

### 3. Personalización del logo

Se reemplazó el logo predeterminado mediante una extensión del layout global de `Magento_Theme`.

Archivo de configuración:

```text
app/design/frontend/VendorTest/customtheme/Magento_Theme/layout/default.xml
```

Imagen personalizada:

```text
app/design/frontend/VendorTest/customtheme/web/images/logo.png
```

Se utilizó `referenceBlock` para modificar los argumentos del bloque de logo existente, evitando reemplazar completamente el layout original.

La personalización se aplica a las páginas de la tienda que utilizan dicho bloque.

### 4. Personalización del título del producto

Se extendieron los estilos del tema padre mediante el archivo:

```text
app/design/frontend/VendorTest/customtheme/web/css/source/_extend.less
```

La regla LESS aplicada es:

```less
.catalog-product-view {
    .page-title-wrapper {
        .page-title {
            color: #ff0000;
        }
    }
}
```

El selector `.catalog-product-view` limita la personalización a la página de detalle del producto, evitando modificar los títulos de otras páginas de la tienda.

### 5. Sobrescritura del bloque de descripción del producto

Se implementó una sobrescritura de la clase nativa de Magento:

```php
Magento\Catalog\Block\Product\View\Description
```

Mediante el mecanismo de preferencias de inyección de dependencias, se reemplaza la implementación original por la clase personalizada:

```php
VendorTest\HelloWorld\Block\Product\View\DescriptionOverride
```

La sobrescritura se declara en el archivo `etc/di.xml` del módulo:

```xml
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:framework:ObjectManager/etc/config.xsd">
    <preference
        for="Magento\Catalog\Block\Product\View\Description"
        type="VendorTest\HelloWorld\Block\Product\View\DescriptionOverride"/>
</config>
```

La clase personalizada extiende el bloque original y sobrescribe el método protegido `_toHtml()` para modificar el contenido HTML generado durante el renderizado.

Mediante la llamada a `parent::_toHtml()` se conserva el contenido original y posteriormente se agrega el mensaje personalizado.

El resultado requerido en la página de detalle del producto es:

```text
Descripción original del producto.

Descripción modificada por Vendor_Module
```

Esta implementación modifica la representación visual de la descripción sin alterar la información almacenada en la base de datos ni modificar directamente los archivos del núcleo de Magento.

## Requisitos previos

La solución fue desarrollada sobre Magento Open Source 2.4.9, utilizando PHP 8.5 como versión de referencia para el entorno de ejecución.

Para instalar y ejecutar el proyecto se requiere:

- Magento Open Source 2.4.9.
- PHP 8.5 y las extensiones requeridas por Magento.
- Composer en una versión compatible.
- MySQL o MariaDB en una versión compatible.
- OpenSearch en una versión compatible.
- Servidor web Apache o Nginx.
- Git.
- Acceso a la terminal y al panel administrativo de Magento.
- Credenciales de Adobe Commerce Marketplace, cuando sean requeridas para instalar las dependencias.

Las versiones de los servicios adicionales deben cumplir con los requisitos oficiales de Magento 2.4.9.

Consultar la [documentación oficial de requisitos del sistema](https://experienceleague.adobe.com/en/docs/commerce-operations/installation-guide/system-requirements).

### Verificación del entorno

Antes de instalar la solución, verificar las versiones de PHP y Composer:

```bash
php -v
composer --version
```

Una vez instaladas las dependencias, verificar la versión de Magento:

```bash
php bin/magento --version
```

Las versiones de referencia del proyecto son:

```text
Magento Open Source 2.4.9
PHP 8.5
```

## Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/Mr-Leonerrr/magento2-test-assessment.git
cd magento2-test-assessment
```

### 2. Instalar las dependencias

Desde la raíz del proyecto, ejecutar:

```bash
composer install
```

En caso de que Composer solicite credenciales de Adobe Commerce Marketplace, estas deberán configurarse localmente.

El archivo `composer.lock` permite reproducir las versiones de las dependencias utilizadas en el proyecto.

### 3. Configurar Magento

La solución requiere una instalación funcional de Magento 2.4.9.

#### Instalación desde cero

Configurar previamente los siguientes servicios:

- Servidor web.
- Base de datos.
- Motor de búsqueda OpenSearch.
- PHP 8.5 y sus extensiones.

Posteriormente, ejecutar el comando `setup:install` con los parámetros correspondientes al entorno.

Ejemplo de instalación local:

```bash
php bin/magento setup:install \
    --base-url="http://localhost/" \
    --db-host="localhost" \
    --db-name="magento" \
    --db-user="magento_user" \
    --db-password="DB_PASSWORD" \
    --admin-firstname="Admin" \
    --admin-lastname="User" \
    --admin-email="admin@example.com" \
    --admin-user="admin" \
    --admin-password="ADMIN_PASSWORD" \
    --language="en_US" \
    --currency="USD" \
    --timezone="America/Bogota" \
    --use-rewrites=1 \
    --search-engine="opensearch" \
    --opensearch-host="localhost" \
    --opensearch-port=9200
```

Los valores anteriores son ilustrativos y deben reemplazarse por los correspondientes al entorno de instalación. Se deben utilizar credenciales seguras y configurar la autenticación y conexión de OpenSearch cuando corresponda.

El servidor web debe estar configurado para servir el directorio `pub/` de Magento.

#### Instalación existente

Si ya se dispone de una instalación funcional de Magento 2.4.9, los archivos personalizados pueden incorporarse conservando su estructura dentro de los directorios:

```text
app/code/VendorTest/HelloWorld/
app/design/frontend/VendorTest/customtheme/
```

Posteriormente, continuar con la habilitación del módulo y la activación del tema.

La configuración sensible del entorno no se incluye en el repositorio por motivos de seguridad.

Para obtener más información, consultar la [documentación oficial de instalación](https://experienceleague.adobe.com/en/docs/commerce-operations/installation-guide/overview).

### 4. Registrar y habilitar el módulo

Magento reconoce el módulo mediante los archivos `registration.php` y `etc/module.xml`.

Para habilitarlo, ejecutar:

```bash
php bin/magento module:enable VendorTest_HelloWorld
```

Actualizar el registro de componentes de Magento:

```bash
php bin/magento setup:upgrade
```

Este proceso también permite registrar el tema personalizado.

Verificar que el módulo se encuentre habilitado:

```bash
php bin/magento module:status VendorTest_HelloWorld
```

### 5. Registrar y activar el tema

El tema se registra mediante los archivos `registration.php` y `theme.xml`.

A diferencia de los módulos, los temas no se habilitan mediante el comando `module:enable`, sino que se asignan a la tienda desde el panel administrativo.

Para activar el tema:

1. Ingresar al panel administrativo de Magento.
2. Navegar a **Content → Design → Configuration**.
3. Seleccionar la vista de tienda correspondiente.
4. Pulsar **Edit**.
5. Localizar la sección **Default Theme**.
6. Seleccionar **Custom Theme** en el campo **Applied Theme**.
7. Guardar los cambios mediante **Save Configuration**.

Para consultar la URL del panel administrativo:

```bash
php bin/magento info:adminuri
```

### 6. Compilar y desplegar los recursos

Consultar el modo de ejecución actual de Magento:

```bash
php bin/magento deploy:mode:show
```

En modo producción, ejecutar la compilación de dependencias:

```bash
php bin/magento setup:di:compile
```

Desplegar los archivos estáticos del tema:

```bash
php bin/magento setup:static-content:deploy -f
```

Finalmente, limpiar la caché:

```bash
php bin/magento cache:clean
```

En modo desarrollador, la compilación de dependencias y el despliegue manual de archivos estáticos generalmente no son necesarios.

### 7. Configurar un producto de prueba

Si la instalación no dispone de productos, crear uno desde el panel administrativo:

1. Navegar a **Catalog → Products**.
2. Crear un producto de tipo Simple Product.
3. Configurar su nombre, SKU, precio y descripción.
4. Configurar su inventario y disponibilidad.
5. Asignarlo al sitio web correspondiente.
6. Habilitar el producto y establecer una visibilidad que permita acceder a su página de detalle.
7. Guardar los cambios.

Si es necesario, actualizar los índices y limpiar la caché:

```bash
php bin/magento indexer:reindex
php bin/magento cache:clean
```

Este producto permitirá verificar la personalización del título y de la descripción.

## Ejecución de la solución

Una vez instalado Magento, habilitado el módulo y aplicado el tema personalizado, realizar las siguientes comprobaciones.

### Módulo HelloWorld

Acceder desde el navegador a:

```text
http://localhost/helloworld/index/index
```

Resultado esperado:

```text
Hola Mundo desde mi módulo
```

La respuesta se muestra directamente en el navegador, sin renderizar el encabezado, pie de página ni otros elementos del tema.

También es posible comprobar la respuesta desde la terminal:

```bash
curl -i http://localhost/helloworld/index/index
```

### Logo personalizado

Acceder a la página principal de la tienda y comprobar que el logo predeterminado de Luma ha sido reemplazado por la imagen personalizada.

### Título del producto

Acceder a la página de detalle de un producto y verificar que su título se muestra en color rojo (`#ff0000`).

### Descripción personalizada del producto

Acceder a un producto que tenga una descripción configurada y localizar la sección correspondiente.

Comprobar que:

- Se conserva la descripción original del producto.
- Se muestra al final el mensaje "Descripción modificada por Vendor_Module".
- La información original almacenada en la base de datos permanece intacta.
- El mensaje no se agrega a otros atributos del producto.

La URL `http://localhost` debe reemplazarse por la URL base configurada en la instalación de Magento.

## Verificación de funcionalidades

La siguiente tabla describe los criterios de aceptación de la solución.

| Funcionalidad | Resultado esperado |
|---|---|
| Registro del módulo | Magento reconoce `VendorTest_HelloWorld`. |
| Estado del módulo | El módulo se encuentra habilitado. |
| Controlador frontend | La ruta responde correctamente. |
| HelloWorld | Se muestra el mensaje solicitado. |
| Registro del tema | Custom Theme aparece en el administrador. |
| Activación del tema | El tema se encuentra aplicado a la tienda. |
| Herencia del tema | Se conserva el diseño base de Luma. |
| Logo personalizado | Se muestra la nueva imagen. |
| Título del producto | Se visualiza en color rojo. |
| Alcance de los estilos | Los títulos de otras páginas no se ven afectados. |
| Sobrescritura de clase | Magento utiliza la implementación personalizada. |
| Descripción original | Se conserva el contenido original. |
| Descripción personalizada | Se muestra el mensaje adicional solicitado. |
| Integridad de los datos | La información original del producto no se modifica. |

## Decisiones técnicas

Durante el desarrollo de la solución se tomaron las siguientes decisiones técnicas.

### Uso de Magento 2.4.9 y PHP 8.5

Se utilizó Magento Open Source 2.4.9 junto con PHP 8.5 como entorno de desarrollo de referencia.

Las dependencias y los servicios adicionales deben ajustarse a los requisitos de compatibilidad de esta versión.

### Uso de RawFactory

Se eligió `RawFactory` en lugar de `PageFactory` debido a que el requerimiento únicamente solicita mostrar un mensaje en pantalla.

Esta decisión permite generar una respuesta HTTP directa sin necesidad de crear layouts, bloques o plantillas adicionales para el controlador, reduciendo la complejidad de la implementación.

### Inyección de dependencias

Se utilizó la inyección de dependencias mediante el constructor para obtener las dependencias necesarias del controlador, evitando el uso directo de `ObjectManager` y favoreciendo el desacoplamiento del código.

### Separación entre módulo y tema

Aunque el enunciado relaciona la creación del tema con el módulo, se decidió mantener ambos componentes en sus respectivos directorios:

- `app/code/`: lógica y funcionalidades.
- `app/design/frontend/`: diseño y personalización visual.

Esta separación respeta la arquitectura de Magento 2 y facilita el mantenimiento independiente de ambos componentes.

### Herencia de Magento/luma

Se creó un tema hijo de Luma para reutilizar sus estilos, layouts, plantillas y recursos existentes sin duplicar ni modificar los archivos originales.

Esto permite implementar únicamente las personalizaciones solicitadas.

### Extensión de layouts XML

Se utilizó `referenceBlock` para modificar los argumentos del bloque de logo existente, evitando sobrescribir completamente el layout heredado.

### Extensión de estilos mediante LESS

Se utilizó `_extend.less` para incorporar estilos personalizados sin reemplazar las hojas de estilo originales.

Además, se delimitó el alcance de la regla CSS mediante `.catalog-product-view` para evitar efectos secundarios en otras páginas de la tienda.

### Sobrescritura mediante Preference

Se eligió una Preference de inyección de dependencias para realizar la sobrescritura explícita de la clase `Magento\Catalog\Block\Product\View\Description`, cumpliendo con el enfoque solicitado en el ejercicio.

Aunque Magento permite modificar el resultado de métodos públicos mediante Plugins, se optó por una Preference para demostrar el mecanismo de sustitución de clases y herencia.

Como consideración técnica, las Preferences pueden generar conflictos cuando varios módulos intentan reemplazar la misma clase.

En un escenario donde únicamente se requiera modificar el resultado de un método público, un Plugin podría representar una alternativa menos invasiva.

### Sobrescritura del método _toHtml()

Se decidió sobrescribir el método protegido `_toHtml()` en lugar del método público `toHtml()` para modificar el contenido generado por el bloque, conservando el flujo de renderizado administrado por Magento.

Aunque el enunciado menciona explícitamente `toHtml()`, la implementación modifica su salida a través de `_toHtml()`, que participa en el proceso de generación del HTML del bloque.

Mediante la llamada a `parent::_toHtml()` se reutiliza el comportamiento original y se agrega únicamente el contenido adicional.

### Integridad de la información

La personalización de la descripción se realiza durante el renderizado del bloque, sin modificar la información original almacenada en la base de datos.

No se requiere crear atributos adicionales, tablas ni procesos de actualización de datos.

### Simplicidad y mantenimiento

Se evitó incorporar componentes o dependencias adicionales que no fueran necesarios para cumplir los requerimientos.

Todas las personalizaciones se implementaron utilizando los mecanismos de extensión de Magento, sin modificar directamente el código fuente original.

## Supuestos y consideraciones

Para el desarrollo y ejecución de la solución se consideraron los siguientes supuestos:

- El entorno de evaluación utiliza Magento Open Source 2.4.9 y PHP 8.5.
- No se garantiza la compatibilidad con versiones anteriores de Magento o PHP, debido a que no se han documentado pruebas específicas sobre dichas versiones.
- Los servicios requeridos por Magento se encuentran disponibles y correctamente configurados.
- El tema `Magento/luma` se encuentra instalado.
- El usuario dispone de acceso a la terminal y al panel administrativo.
- El mensaje HelloWorld debe mostrarse directamente en el navegador, sin necesidad de integrarse con la interfaz visual de la tienda.
- El módulo no requiere persistencia de datos, tablas adicionales ni configuraciones administrativas.
- La tienda dispone de al menos un producto visible con una descripción configurada, o se creará uno para realizar las comprobaciones.
- La configuración administrativa del logo no tiene prioridad sobre la imagen personalizada definida en el tema.
- El cambio de color del título debe limitarse a la página de detalle del producto.
- La descripción original del producto debe conservarse sin modificaciones.
- El mensaje adicional de la descripción es estático y no requiere configuración administrativa.
- La modificación de la descripción afecta únicamente a su representación visual.
- No existen otros módulos que sobrescriban la misma clase mediante una Preference.
- No se requiere instalar extensiones de terceros para implementar las funcionalidades solicitadas.
- Las credenciales y configuraciones sensibles deben proporcionarse localmente.
- La compilación de dependencias y el despliegue de archivos estáticos pueden variar según el modo de ejecución de Magento.
- Las URLs, credenciales y configuraciones utilizadas como ejemplo en esta documentación deben adaptarse al entorno de evaluación.

## Seguridad y control de versiones

Se configuró un archivo `.gitignore` para excluir credenciales, dependencias, archivos temporales y recursos generados automáticamente por Magento.

| Archivo o directorio | Motivo |
|---|---|
| `app/etc/env.php` | Configuración sensible del entorno. |
| `auth.json` | Credenciales de autenticación de Composer. |
| `vendor/` | Dependencias instaladas. |
| `node_modules/` | Dependencias frontend. |
| `generated/` | Código generado automáticamente. |
| `var/` | Caché, registros y archivos temporales. |
| `pub/static/` | Recursos estáticos generados. |
| `pub/media/` | Archivos multimedia de la tienda. |
| `.env` | Variables de entorno sensibles. |

Los archivos `composer.json` y `composer.lock` se mantienen en el repositorio para facilitar la reproducción de las dependencias del proyecto.

Los archivos personalizados del módulo y del tema forman parte del control de versiones.

Las personalizaciones desarrolladas no requieren modificaciones directas en el código fuente original de Magento.

## Referencias

- [Magento 2 – Developer Documentation](https://developer.adobe.com/commerce/)
- [Adobe Commerce – System Requirements](https://experienceleague.adobe.com/en/docs/commerce-operations/installation-guide/system-requirements)
- [Adobe Commerce – Installation Guide](https://experienceleague.adobe.com/en/docs/commerce-operations/installation-guide/overview)
- [Magento 2 – Frontend Development](https://developer.adobe.com/commerce/frontend-core/guide/)
- [Magento 2 – Routing](https://developer.adobe.com/commerce/php/development/components/routing/)
- [Magento 2 – Dependency Injection Configuration](https://developer.adobe.com/commerce/php/development/build/dependency-injection-file/)
- [Magento 2 – Plugins](https://developer.adobe.com/commerce/php/development/components/plugins/)

## Autor

**Leonardo Natera**

GitHub: [Mr-Leonerrr](https://github.com/Mr-Leonerrr)

Repositorio: [magento2-test-assessment](https://github.com/Mr-Leonerrr/magento2-test-assessment)

---
