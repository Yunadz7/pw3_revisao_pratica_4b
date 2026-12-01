
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipamentoController;

Route::resource('equipamentos', EquipamentoController::class);
// Etapa de Rotas: Importe o EquipamentoController e registre a rota resource 'equipamentos'
