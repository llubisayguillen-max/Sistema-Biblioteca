# SISTEMA DE GESTIÓN BIBLIOTECA - PARCIAL 1 PP

# INFORMACIÓN DEL ALUMNO

## Alumna
- **Nombre:** Llubisay Guillen
- **Carrera:** Analista de Sistemas  
- **Comision** ACN1BV
*********************************************************************************
## CONTENIDOS APLICADOS 
- Aplicar los pilares de la POO:
  - Clases, objetos, herencia, encapsulamiento.
  - Constructores, Getters y setters.
  - Interfaces y clases abstractas.
  - Métodos y propiedades estáticas.  
- Formularios HTML con envío de datos por POST, uso de bootstrap y hoja de styles.  
- Integro app con DB con PDO como extension estandar para trabajar con diferentes motores de DB

***********************************************************************************
## CREDENCIALES TEST
- **Administrador:**  
  - Email: llubiadmin@gmail.com 
  - Contraseña: 123  

- **Bibliotecario:**  
  - Email: bibliotecario@gmail.com
  - Contraseña: 123  

- **Usuario:**  
  - Email: luisUser@gmail.com 
  - Contraseña: 123
***********************************************************************************

## FUNCIONALIDADES

### Login de usuarios
- Autenticación mediante **email y contraseña**.
- Diferenciación de roles:
  - **Administrador**
  - **Bibliotecario**
  - **Usuario**
- Validación de credenciales contra la base de datos.

### Gestión de libros (Administrador y bibliotecario)
- Alta de libros (título, autor, año, ejemplares).
- Modificación y eliminación.
- Listado en tabla HTML.
- Cada libro representado como **clase `Libro`** con propiedades y métodos.

### Gestión de usuarios (solo Administrador)
- Alta de bibliotecarios y usuarios.
- Listado de todos los usuarios registrados.
- Modificación y eliminación.

***********************************************************************************

## DESCRIPCIÓN Y ARGUMENTACIÓN DEL CODIGO DE ACUERDO A LA ESTRUCTURA DE CARPETAS 

assets/images
    Imagenes de libros y imgs usadas para la interface visual

clases/ Libro 
	uso de encapsulamiento
	uso propiedad estatica
	uso de $stmt un objeto de tipo PDOStatement.
	$stmt->bindParam para pasar valores a los parámetros de la consulta
	Uso de PDO::FETCH_ASSOC que devuelve como un array asociativo
	Uso de self:: refiriendose a la clase en sí misma
	métodos crud para Libros

clases/ Usuario	es una clase abstracta que implementa la interfaz  Autenticable
	uso de encapsulamiento
	Tiene constructor, getters y setters encapsulados
	métodos crud para Usuario

config/ database
	uso de PDO:
	PDO::ATTR_ERRMODE atributo que define cómo se manejan los errores
	PDO::ERRMODE_EXCEPTION para que PDO lance excepciones si hay un error
	PDO::ATTR_DEFAULT_FETCH_MODE define cómo devuelve los resultados
	PDO::FETCH_ASSOC devuelve las filas como arrays asociativos
	EMULATE_PREPARES para mas seguridad al trabajar con consultas

interface/ Autenticable cualquier clase que implemente la interfaz debe tener un método llamado autenticar

libros/ **en todo el CRUD de Libros:**
	maneja la sesion_star del usr y guarda datos en la variable global $_SESSION.se asegura que el usr sea Administrador o bibliotecario
	Importo las dependencias

	libros / agregar / similar a editar
        El 'REQUEST_METHOD' se ejecuta solo si fue enviado por un post
        Crea conexión a DB y objeto Libro
        En el manejo de subida de img adicionalmente, genera un nombre único con uniquid para no sobreescribir archivos
        Guardo en la db
        //Form
        Uso de htmlspecialchars en input
        Uso de Bootstrap 
        Uso de required para validar información en el input antes de  enviar a db
        Se usan validaciones en los inputs ejem: la cant de ejemplares debe ser > 1 

libros / eliminar
	Comprueba que se haya pasado un parámetro id por la URL ejem (eliminar.php?id=3)
	Si no existe, redirecciona a la lista de libros (listar.php) para evitar errores
	Conecta a la DB, instancia el objeto Libro y llama al método delete de la class Libro 

libros/ listar
	Llama al método getAll() de la clase Libro
	Uso fetchAll() para convertir en un array asociativo con los campos de la tabla libros
	Uso de una table class de Bootstrap para mostrar libros
	Uso de rawurlencode que codifica una cadena
	Muestro el total de libros cargados en la biblioteca


roles/ Administrador-Bibliotecario-Usuario **SE APLICA LA HERENCIA DE LA MISMA FORMA EN TODOS LOS ROLES**
	Uso la herencia en los roles extendiendo desde el padre Usuario
	parent::__construct($db); llama al constructor de la clase padre (Usuario)
	$this->rol = ' '; establece el rol de cada tipo de usuario


roles/ Dashboard Administrador
	Puede gestionar CRUD de libros y usuarios

roles/ Dashboard Bibliotecario
	Puede gestionar CRUD de libros

roles/ Dashboard Usuario
	Puede visualizar en cards imagen, nombre y autor del libro



usuarios/ **en todo el CRUD de usuarios:**
	maneja la sesion_star del usr y guarda datos en la variable global $_SESSION.se asegura que el usr sea Administrador
	Importo las dependencias
	usuarios / agregar / similar a editar
	Crea conexión a DB 	
	El 'REQUEST_METHOD' se ejecuta solo si fue enviado por un post
	Ingresa al método create como administrador
	//Form
	Uso de htmlspecialchars en input
	Uso de Bootstrap 
	Uso de required para validar información en el input antes de  enviar a db
	Uso un form select para elegir el tipo de usr a agregar

	En editar solo se actualiza la pass si ingresa un valor

usuarios / eliminar
	Comprueba que se haya pasado un parámetro id por la URL 
	Convierte el valor recibido por GET a entero para mayor seguridad evitando inyecciones de datos maliciosos en la bd
	Crea conexión PDO a la DB, crea obejto administrador
	Llama a delete () de la clase Administrador

usuarios/ listar
	Llama al método getAll() de la clase Administrador
	Uso fetchAll() para convertir en un array asociativo con los campos de la tabla libros
	Uso de una table class de Bootstrap para mostrar usuarios

index/ importo las dependencias 
	Creo la conexión a la base de datos usando PDO
	Inicializo $error como cadena vacía para mostrar errores después
    Verifico que el formulario fue enviado mediante POST
	Administrador::class devuelve el nombre completo de la clase como string
	Creo un objeto dinámicamente según la clase ($obj = new $clase($db))
	Llama al método autenticar($email, $password):
	Login OK:
		Guarda los datos del usuario en la sesión ($_SESSION['usuario'])
		Redirige al dashboard correspondiente según el rol.
	Maneja mensaje de error en caso de que el login no sea exitoso
	//Login
	Uso de htmlspecialchars en input
	Uso de Bootstrap 
	Uso de required para validar información en el input antes de  enviar a db
	Validación en el iput input Correo electrónico, autocomplete="off" para no completar datos sensibles como la pass

insert_admin Hice un script de **emergencia** para insertar usuarios con rol admin y hash para contraseña en caso de que en algún momento no exista rol administrador y esto imposibilite acceder a las funciones principales 

logout Uso de session_destroy() para eliminar la sesión actual, incluyendo todas las variables guardadas en $_SESSION
	Redirige a index.php.
	exit termino la ejecución del script


## CAPTURAS DE PANTALLA DEL PROYECTO FUNCIONAL POR ROLES

Rol Administrador: 

Login en el sistema/los campos contienen validaciones

![loginTest](assets/images/loginTest.png)

Dashboard administrador

![Vista admin](assets/images/admin.png)

Vista de la tabla de usuarios (solo admin)

![Lista usr](assets/images/listausr.png)

Creación/agregar usuario (solo admin)
![usr](assets/images/crearusr.png)

Ingreso de datos/seleccion de rol

![usr](assets/images/crearusr2.png) 

Edición de usuario 

![usr](assets/images/edicionusr.png) 



Eliminacion de usuario 

![usr](assets/images/eliminaruser.png) 


Usuario eliminado correctamente, mensaje de confirmación 

![usr](assets/images/eliminarok.png)  


Vista bibliotecario (solo bibliotecario)

![usr](assets/images/vistabiblio.png)   

Vista de tabla de Libros (Administrador y bibliotecario)

![usr](assets/images/listalibros.png)  

Contador de libros se actualiza al agregar o eliminar libros

![usr](assets/images/contlibros.png)  

Edición de libros 
![usr](assets/images/editlibros.png) 

Datos actualizados correctamente 
![usr](assets/images/editoklibro.png) 


Eliminación de libro

![usr](assets/images/delLibro.png) 

Agregar nuevo libro
![usr](assets/images/agglibro.png) 

Vista Usuario:
![usr](assets/images/usuariovis.png) 






