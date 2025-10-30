<!--Esta clase ProductsController funciona como un controlador REST para manejar productos. Se comunica con el modelo Book para consultar, 
crear, actualizar o eliminar productos en la base de datos. Utiliza Response::json() para enviar respuestas en formato JSON con el 
código HTTP adecuado. Valida datos antes de crear o actualizar un libro y responde con mensajes de error si es necesario.-->
<?php
/**
 * Controlador de productos
 */

// Incluye el modelo Products, que maneja la lógica de la base de datos
require_once __DIR__ . '/../models/Product.php';
// Incluye la clase Response para enviar respuestas JSON
require_once __DIR__ . '/../utils/Response.php';

class ProductController {
    private $model; // Propiedad que contendrá una instancia del modelo Product

    // Constructor de la clase
    public function __construct() {
        $this->model = new Product(); // Crea una instancia del modelo Product
    }

    // GET /Products - Obtiene todos los productos
    public function getAll() {
        Response::json($this->model->getAll()); // Devuelve un JSON con todos los productos
    }

    // GET /Products/{id} - Obtiene un libro por su ID
    public function get($id) {
        $product = $this->model->getById($id); // Busca el usuario en la base de datos
        if (!$product) { // Si no se encuentra
            Response::json(['mensaje' => 'Producto no encontrado'], 404); // Responde con error 404
            return;
        }
        Response::json($product); // Si se encuentra, devuelve el usuario en JSON
    }

    // POST /products - Crea un nuevo producto
    public function create($data) {
        // Valida que existan los campos obligatorios
        if (empty($data['nombre']) || empty($data['descripcion'])|| empty($data['precio']) || empty($data['imagen'])  || empty($data['stock'])) {
            Response::json(['mensaje' => 'Faltan datos obligatorios'], 400); // Error 400
            return;
        }
        // $anio = $data['anio'] ?? null;  Año es opcional
        // Llama al modelo para crear el usuario
        $ok = $this->model->create($data['nombre'], $data['descripcion'],  $data['precio'], $data['imagen'], $data['stock']);
        // Devuelve un JSON con el resultado y código HTTP (201 si se creó, 500 si hubo error)
        Response::json(['success' => $ok], $ok ? 201 : 500);
    }

    // PUT /products/{id} - Actualiza un usuario existente
    public function update($id, $data) {
        // Llama al modelo para actualizar el productosuario
        $ok = $this->model->update($id, $data['nombre'], $data['descripcion'], $data['precio'], $data['imagen'], $data['stock']);
        // Devuelve un JSON con el resultado y código HTTP (200 si OK, 500 si error)
        Response::json(['success' => $ok], $ok ? 200 : 500);
    }

    // DELETE /products/{id} - Elimina un usuario
    public function delete($id) {
        $ok = $this->model->delete($id); // Llama al modelo para eliminar el usuario
        // Devuelve un JSON con el resultado y código HTTP (200 si OK, 500 si error)
        Response::json(['success' => $ok], $ok ? 200 : 500);
    }
}
?>
