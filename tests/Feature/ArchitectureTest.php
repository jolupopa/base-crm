<?php

// Validamos que no se queden funciones de debug en el código
arch('globals')
    ->expect(['dd', 'dump', 'ray'])
    ->not->toBeUsed();

// Las acciones deben ser el único lugar para la lógica de negocio
arch('actions')
    ->expect('App\Domains')
    ->toOnlyUse([
        'App\Domains', 
        'Illuminate', 
        'App\Models', 
        'Laravel\Fortify',
        'Tests',
    ])
    ->ignoring('__'); 

// Los controladores deben ser invokables y delgados
arch('controllers')
    ->expect('App\Http\Controllers')
    ->toBeInvokable()
    ->ignoring('App\Http\Controllers\Controller');