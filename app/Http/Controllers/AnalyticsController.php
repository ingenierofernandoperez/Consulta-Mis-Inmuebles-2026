<?php

namespace App\Http\Controllers;

use App\Helpers\GoogleAnalyticsHelper;

class AnalyticsController extends Controller
{
    public function dashboard()
    {
        // Usuarios y sesiones últimos 7 días
        $usuarios = GoogleAnalyticsHelper::runReport(
            ['activeUsers', 'sessions'],
            [],
            '7daysAgo',
            'today'
        );

        // Páginas más vistas últimos 30 días
        $paginas = GoogleAnalyticsHelper::runReport(
            ['screenPageViews'],
            ['pagePath'],
            '30daysAgo',
            'today'
        );

        // Navegadores más usados últimos 14 días
        $navegadores = GoogleAnalyticsHelper::runReport(
            ['sessions'],
            ['browser'],
            '14daysAgo',
            'today'
        );

        // Países principales últimos 14 días
        $paises = GoogleAnalyticsHelper::runReport(
            ['sessions'],
            ['country'],
            '14daysAgo',
            'today'
        );

        return view('admin.analytics-dashboard', compact('usuarios', 'paginas', 'navegadores', 'paises'));
    }
}
