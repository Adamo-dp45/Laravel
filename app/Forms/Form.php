<?php

namespace App\Forms;

use Illuminate\Http\UploadedFile;

/**
 * Permet de remplir mes models automatiquement
 */
class Form extends \Kris\LaravelFormBuilder\Form {

    public function redirectIfNotValid($destination = null)
    {
        $values = $this->getFieldValues();
        // Un filtre permettant d'enlever des données
        $values = array_filter($values, function($value) {
            return !is_null($value) &&
                (!is_object($value) || !$value instanceof UploadedFile) &&
                !is_array($value);
        });
        foreach($values as $name => $value) {
            $this->getModel()->$name = $value;
        }
        parent::redirectIfNotValid($destination);
    }
}