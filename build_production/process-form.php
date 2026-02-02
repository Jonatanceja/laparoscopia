<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $name = htmlspecialchars(trim($_POST['name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $email = htmlspecialchars(trim($_POST['email']));
    $options = htmlspecialchars(trim($_POST['options']));
    $date = htmlspecialchars(trim($_POST['date']));

    // Validar campos
    $errors = [];

    if (empty($name)) {
        $errors[] = "El nombre es obligatorio.";
    }

    if (empty($phone)) {
        $errors[] = "El teléfono es obligatorio.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        $errors[] = "El teléfono debe contener entre 10 y 15 dígitos.";
    }

    if (empty($email)) {
        $errors[] = "El correo es obligatorio.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El formato del correo no es válido.";
    }

    if (empty($options)) {
        $errors[] = "Debes seleccionar un tipo de consulta.";
    }

    if (empty($date)) {
        $errors[] = "La fecha es obligatoria.";
    }

    // Mostrar mensajes de error o éxito
    if (!empty($errors)) {
        echo "<div style='color: red;'>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    } else {
        // Enviar correo
        $to = "jonatanjonas@gmail.com"; // Cambia esto al correo de destino
        $subject = "Nueva consulta desde el formulario";
        $message = "
        Has recibido una nueva consulta:
        
        Nombre: $name
        Teléfono: $phone
        Correo: $email
        Tipo de consulta: $options
        Fecha: $date
        ";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, $subject, $message, $headers)) {
            echo "<div style='color: green;'>";
            echo "<p>Formulario enviado exitosamente.</p>";
            echo "</div>";
        } else {
            echo "<div style='color: red;'>";
            echo "<p>Hubo un error al enviar el correo. Inténtalo nuevamente.</p>";
            echo "</div>";
        }
    }
}
?>
