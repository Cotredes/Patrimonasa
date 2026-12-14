<?php

// Mensajes de error en español llano. Solo las reglas que usa Patrimonasa;
// las que falten aquí se muestran con el texto en inglés de Laravel.
return [
    'required' => 'Falta rellenar :attribute.',
    'email' => 'Escribe un correo electrónico válido, por ejemplo nombre@correo.es.',
    'string' => ':Attribute debe ser un texto.',
    'integer' => ':Attribute debe ser un número entero.',
    'boolean' => ':Attribute no es válido.',
    'date' => ':Attribute no es una fecha válida.',
    'url' => ':Attribute debe ser un enlace completo que empiece por https://',
    'exists' => ':Attribute elegido ya no existe. Elige otro.',
    'in' => ':Attribute elegido no es válido.',
    'array' => ':Attribute no es válido.',
    'file' => ':Attribute debe ser un archivo.',
    'image' => ':Attribute debe ser una fotografía.',
    'mimes' => ':Attribute debe ser de tipo: :values.',
    'uploaded' => 'No se ha podido subir :attribute. Puede que sea demasiado grande; prueba otra vez.',
    'min' => [
        'numeric' => ':Attribute debe ser como mínimo :min.',
        'string' => ':Attribute debe tener al menos :min caracteres.',
        'array' => 'Elige al menos :min.',
        'file' => ':Attribute debe pesar al menos :min KB.',
    ],
    'max' => [
        'numeric' => ':Attribute no puede ser mayor que :max.',
        'string' => ':Attribute es demasiado largo (máximo :max caracteres).',
        'array' => 'Puedes elegir como mucho :max.',
        'file' => ':Attribute es demasiado grande.',
    ],
    'throttle' => 'Demasiados intentos. Espera un minuto y vuelve a probar.',

    'attributes' => [
        'name' => 'el nombre',
        'email' => 'el correo electrónico',
        'password' => 'la contraseña',
        'category_id' => 'el tipo de bien',
        'asset_id' => 'el bien',
        'title' => 'el título',
        'type' => 'el tipo de documento',
        'due_date' => 'la fecha',
        'document_date' => 'la fecha del documento',
        'expires_at' => 'la fecha de caducidad',
        'map_url' => 'el enlace de Google Maps',
        'year' => 'el año',
        'acquired_at' => 'la fecha de adquisición',
        'icon' => 'el dibujo',
        'files' => 'los archivos',
        'files.*' => 'el archivo',
        'photos' => 'las fotos',
        'photos.*' => 'la foto',
    ],
];
