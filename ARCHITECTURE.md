# 🏗️ Arquitectura del Proyecto

El proyecto sigue el patrón **MVC (Modelo-Vista-Controlador)** de forma estricta para separar la lógica de negocio de la interfaz.

## 📂 Componentes Core (`src/Core`)
- **Router.php**: Gestiona las URLs amigables y despacha las peticiones a los controladores.
- **Database.php**: Singleton para la conexión PDO.
- **Controller.php**: Clase base que gestiona el renderizado de vistas y carga de modelos.
- **Middleware.php**: Filtros de capa (Auth, Guest, Owner) que se ejecutan antes de llegar al controlador.

## 🔄 Flujo de una Petición
1. La petición entra por `public/index.php`.
2. El **Router** analiza la URL y verifica si tiene **Middlewares** asignados.
3. Si el Middleware autoriza, se llama al **Controller** correspondiente.
4. El Controller solicita datos al **Model**.
5. El Model consulta a la DB vía **PDO**.
6. El Controller envía los datos a la **View** y se muestra al usuario.

## 📦 Autoloading
Implementación de **PSR-4** mediante Composer para la carga automática de clases bajo el namespace `App\`.