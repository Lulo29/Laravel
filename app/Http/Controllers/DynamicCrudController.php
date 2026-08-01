<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DynamicCrudController extends Controller
{
    // Devine le nom complet de la classe du modèle
    private function getModelClass($modelName)
    {
        $className = "App\\Models\\" . Str::studly(Str::singular($modelName));
        if (!class_exists($className)) {
            abort(404, "Modèle non trouvé.");
        }
        return $className;
    }

    // Affiche la liste des enregistrements
    public function index($modelName)
    {
        $modelClass = $this->getModelClass($modelName);
        $records = $modelClass::all();
        // Récupère les colonnes de la table pour l'affichage dynamique
        $fields = (new $modelClass)->getFillable();

        return view('dynamic.index', compact('records', 'modelName', 'fields'));
    }

    // Formulaire de création
    public function create($modelName)
    {
        $modelClass = $this->getModelClass($modelName);
        $fields = (new $modelClass)->getFillable();

        return view('dynamic.form', compact('modelName', 'fields'));
    }

    // Enregistrement dynamique avec validation adaptative
    public function store(Request $request, $modelName)
    {
        $modelClass = $this->getModelClass($modelName);
        
        // Optionnel : Charge votre Form Request personnalisée si elle existe
        $requestClass = "App\\Http\\Requests\\Store" . Str::studly(Str::singular($modelName)) . "Request";
        if (class_exists($requestClass)) {
            $rules = (new $requestClass)->rules();
            $validated = $request->validate($rules);
        } else {
            // Validation par défaut si aucun fichier Request n'existe
            $rules = array_fill_keys((new $modelClass)->getFillable(), 'required');
            $validated = $request->validate($rules);
        }

        $modelClass::create($validated);

        return redirect()->route('dynamic.index', $modelName)->with('success', 'Créé avec succès !');
    }
    public function show($modelName, $id)
    {
        $modelClass = $this->getModelClass($modelName);
        $record = $modelClass::findOrFail($id);

        // Si le modèle géré est un échange, on applique la Policy
        if ($record instanceof \App\Models\Exchange) {
            $this->authorize('view', $record);
        }

        return view('dynamic.show', compact('record', 'modelName'));
    }

}
