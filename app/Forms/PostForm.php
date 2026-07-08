<?php

namespace App\Forms;

use App\Models\Tag;
use Kris\LaravelFormBuilder\Field;
// use Kris\LaravelFormBuilder\Form;

class PostForm extends Form // On le fais étendre de 'Form' pour utiliser mon système avec le model
{
    public function buildForm()
    {
        /*
            if($this->getModel() && $this->getModel()->id) {
                $method = 'POST';
                $url = route('posts.update', $this->getModel()->id);
            } else {
                $method = 'POST';
                $url = route('posts.store');
            }
        */
        $this->formOptions = [
            // 'method' => 'POST',
            // 'url' => route(''), -- Route
        ];

        $this
            ->add('name', Field::TEXT, [
                'rules' => 'required|min:5'
            ])
            ->add('content', Field::TEXTAREA, [
                'rules' => 'max:5000'
            ])
            ->add('tags', Field::ENTITY, [
                'class' => Tag::class,
                'multiple' => true,
                'property' => 'name'
            ]);
            // ->add('publish', Field::CHECKBOX);

        if($this->getData('admin') === true) {
            $this->add('created_at', Field::DATE);
        }
        $this->add('submit', Field::BUTTON_SUBMIT, [
            'label' => 'Envoyer'
        ]);
    }
}
