<?php

$planetas = [
    [
        "nombre" => "Mercurio",
        "descripcion" => "Es el planeta más cercano al Sol."
    ],
    [
        "nombre" => "Venus",
        "descripcion" => "Es el segundo planeta del sistema solar."
    ],
    [
        "nombre" => "Tierra",
        "descripcion" => "Es el planeta donde habitamos."
    ],
    [
        "nombre" => "Marte",
        "descripcion" => "Es conocido como el planeta rojo."
    ],
    [
        "nombre" => "Jupiter",
        "descripcion" => "Es el planeta más grande del sistema solar."
    ],
    [
        "nombre" => "Saturno",
        "descripcion" => "Es conocido por sus grandes anillos."
    ],
    [
        "nombre" => "Urano",
        "descripcion" => "Es un gigante helado."
    ],
    [
        "nombre" => "Neptuno",
        "descripcion" => "Es el planeta más alejado del Sol."
    ]
];

// Recibir el planeta mediante GET
$planetaSeleccionado = isset($_GET["planeta"]) ? (int)$_GET["planeta"] : -1;

// Mostrar los datos del planeta
if (isset($planetas[$planetaSeleccionado])) {
    echo "<h1>Planeta</h1>";
    echo "<h2>" . $planetas[$planetaSeleccionado]["nombre"] . "</h2>";
    echo "<p>" . $planetas[$planetaSeleccionado]["descripcion"] . "</p>";
} else {
    echo "<h1>Planeta</h1>";
    echo "Índica un numero valido de planeta (0-7) o el planeta no es válido.";
}
?>
