<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios de patrones de diseño en PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Ejercicios de patrones de diseño en PHP</h1>
    </header>

    <main>
        <nav>
            <a href="?pattern=factory">Factory</a> |
            <a href="?pattern=adapter">Adapter</a> |
            <a href="?pattern=decorator">Decorator</a> |
            <a href="?pattern=strategy">Strategy</a>
        </nav>
        <hr>

        <?php

        require __DIR__ . '/vendor/autoload.php';

        use App\PersonajeFactory;
        use App\ArchivoAdapter;
        use App\ArchivoWindows10;
        use App\GuerreroBase;
        use App\EspadaDecorator;
        use App\ArcoDecorator;
        use App\MostradorDeMensajes;
        use App\EstrategiaConsola;
        use App\EstrategiaJSON;
        use App\EstrategiaXML;
        use App\EstrategiaTXT;

        // Comprobamos qué patrón se ha seleccionado en la URL
        $pattern = $_GET['pattern'] ?? 'none';

        switch ($pattern) {
            case 'factory':
                // --- Ejercicio 1: Patrón Factory ---
                echo "<h2>1. Patrón Factory</h2>";
                $personajeFacil = PersonajeFactory::crearPersonaje('facil');
                echo $personajeFacil->ataque() . "<br>";
                echo $personajeFacil->velocidad() . "<br><br>";
                $personajeDificil = PersonajeFactory::crearPersonaje('dificil');
                echo $personajeDificil->ataque() . "<br>";
                echo $personajeDificil->velocidad() . "<br>";
                break;

            case 'adapter':
                // --- Ejercicio 2: Patrón Adapter ---
                echo "<h2>2. Patrón Adapter</h2>";
                $archivoViejo = new ArchivoWindows10("documento_viejo.txt");
                $adaptador = new ArchivoAdapter($archivoViejo);
                echo $adaptador->abrir() . "<br>";
                echo $adaptador->guardar() . "<br>";
                break;

            case 'decorator':
                // --- Ejercicio 3: Patrón Decorator ---
                echo "<h2>3. Patrón Decorator</h2>";
                $guerrero = new GuerreroBase();
                $guerreroConEspada = new EspadaDecorator($guerrero);
                $guerreroConArcoYEspada = new ArcoDecorator($guerreroConEspada);
                echo "Descripción: " . $guerreroConArcoYEspada->getDescription() . "<br>";
                echo "Ataque: " . $guerreroConArcoYEspada->getAtaque() . "<br>";
                break;

            case 'strategy':
                // --- Ejercicio 4: Patrón Strategy ---
                echo "<h2>4. Patrón Strategy</h2>";
                $mostrador = new MostradorDeMensajes(new EstrategiaConsola());
                echo $mostrador->mostrar("¡Hola desde la consola!") . "<br>";
                $mostrador->setEstrategia(new EstrategiaJSON());
                echo $mostrador->mostrar("Este es un mensaje JSON.") . "<br>";
                $mostrador->setEstrategia(new EstrategiaXML());
                echo $mostrador->mostrar("Este es un mensaje XML.") . "<br>";
                $mostrador->setEstrategia(new EstrategiaTXT());
                echo $mostrador->mostrar("Este es un mensaje de texto plano.") . "<br>";
                break;
            
            default:
                echo "<h2>¡Bienvenida!</h2>";
                echo "<p>Selecciona un patrón de diseño del menú para ver su implementación y resultado.</p>";
                break;
        }

        ?>
    </main>

    <footer>
        Todos los derechos reservados - IssaVela_Ingrid
    </footer>

</body>
</html>