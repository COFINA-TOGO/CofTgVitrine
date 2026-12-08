<?php

namespace App\Http\Controllers\API;

use App\Services\ChunkedUploadService;
use Illuminate\Http\Request;
use Maravel\Http\Controllers\APIController;

/**
 * @group Slider
 *
 * EndPoints pour gérer les Slider
 */
class SliderController extends APIController
{
    protected string $modelClass = "\App\Models\Slider";

    /**
     * Affiche les Slider
     *
     * @queryParam  slide_path									string				Description de l'attribut.													 Example: /storage
     * @queryParam  is_published								boolean				Description de l'attribut.													 Example: false
     *
     * @queryParam  with_user       							string				Afficher la relation.														Example: false
     *
     * @queryParam  paginate									string				Utiliser la pagination.														Example: false
     *
     * @response 200
     */
    public function index(Request $request)
    {
        $this->indexAbilityName = null;
        $this->indexSearchFieldList = [
        ];
        $this->indexManualFilter = function ($list, $connectedUser, $requestData) {
            return $list;
        };
        return parent::index($request);
    }

    /**
     * Affiche un Slider
     *
     * @urlParam	id											integer				Le Slider.																Example: 1.
     *
     * @queryParam  with_relation								string				Afficher la relation.														Example: false
     *
     * @response 200
     */
    public function show(Request $request, $id)
    {
        $this->showAbilityName = null;
        return parent::show($request, $id);
    }

    /**
     * Créer un nouveau Slider
     *
     * @bodyParam 	user_id									    integer				L'attribut.																	Example: 1
     * @bodyParam 	slide_path									string				L'attribut.																	Example: /local
     * @bodyParam 	is_published								boolean				L'attribut.																	Example: false
     *
     * @response 200
     */
    public function store(Request $request)
    {
        $connectedUser = $request->user();
        $uploads = app(ChunkedUploadService::class);
        $this->storeValidationArray = [
            // Image envoyée directement (slide_path) ou par morceaux (slide_upload_id)
            'slide_path' => 'required_without:slide_upload_id|image|max:20240',
            'slide_upload_id' => ['required_without:slide_path', 'uuid', $this->chunkedUploadRule($connectedUser, $uploads)],
            'text' => 'nullable|string',
            'is_published' => 'required|boolean'
        ];
        $this->storeManualValidationsFunction = function ($requestData) use ($connectedUser) {

            return null;
        };
        $this->storeBeforeCreateFunction = function ($requestData) use ($connectedUser, $request, $uploads) {
            $requestData['user_id'] = $connectedUser->id;

            if ($request->hasFile('slide_path')) {
                $path = $request->file('slide_path')->store('sliders', 'public');
                $requestData['slide_path'] = '/storage/' . $path;
            } elseif (!empty($requestData['slide_upload_id'])) {
                $requestData['slide_path'] = '/storage/' . $uploads->consume($requestData['slide_upload_id'], $connectedUser->id, 'sliders');
            }

            return $requestData;
        };
        $this->storeAfterCreateFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->storeBeforeCommitFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->storeAfterCommitFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->storeRelationArray = [
        ];
        return parent::store($request);
    }

    /**
     * Met à jour un Slider
     *
     * @urlParam	id											integer				Le Slider.																Example: 1.
     *
     * @bodyParam 	slide_path									string				L'attribut.																	Example: /storage
     * @bodyParam 	is_published								boolean				L'attribut.																	Example: true
     *
     * @response 200
     */
    public function update(Request $request, $id)
    {
        $connectedUser = $request->user();
        $uploads = app(ChunkedUploadService::class);
        $this->updateGetValidationArrayFunction = function ($id) use ($connectedUser, $uploads) {
            return [
                'slide_upload_id' => ['nullable', 'uuid', $this->chunkedUploadRule($connectedUser, $uploads)],
            ];
        };
        $this->updateManualValidationsFunction = function ($requestData, $model) use ($connectedUser) {
            return null;
        };
        $this->updateBeforeUpdateFunction = function ($model, $requestData, $data) use ($connectedUser, $request, $uploads) {
            if ($request->hasFile('slide_path')) {
                $path = $request->file('slide_path')->store('sliders', 'public');
                $requestData['slide_path'] = '/storage/' . $path;
            } elseif (!empty($requestData['slide_upload_id'])) {
                $requestData['slide_path'] = '/storage/' . $uploads->consume($requestData['slide_upload_id'], $connectedUser->id, 'sliders');
            }

            return $requestData;
        };
        $this->updateAfterUpdateFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->updateBeforeCommitFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->updateAfterCommitFunction = function ($model, $requestData, $data) use ($connectedUser) {
            return $model;
        };
        $this->updateRelationArray = [
        ];
        return parent::update($request, $id);
    }

    /**
     * Règle de validation : l'upload par morceaux doit être terminé et appartenir à l'utilisateur.
     * Vérifiée à la validation (avant la transaction) plutôt qu'en validation manuelle.
     */
    private function chunkedUploadRule($connectedUser, ChunkedUploadService $uploads): \Closure
    {
        return function ($attribute, $value, $fail) use ($connectedUser, $uploads) {
            if ($value && ($error = $uploads->checkReady($value, $connectedUser->id))) {
                $fail($error);
            }
        };
    }

    /**
     * Supprime un Slider
     *
     * @urlParam	id											integer				Le Slider.																Example: 1.
     *
     * @response 200
     */
    public function destroy(Request $request, $id)
    {
        $connectedUser = $request->user();
        $this->deleteBeforeDeleteFunction = function ($model) use ($connectedUser) {
            return $model;
        };
        $this->deleteAfterDeleteFunction = function ($model) use ($connectedUser) {
            return $model;
        };
        $this->updateRelationArray = [
        ];
        return parent::destroy($request, $id);
    }
}
