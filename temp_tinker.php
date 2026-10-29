<?php

// Eliminar posts del seeder anterior que usaban "Consulta Mis Inmuebles S.A.S." y active 1 o No
App\Models\Post::where('source', 'Consulta Mis Inmuebles S.A.S.')->forceDelete();
echo "Noticias borradas correctamente.";
