@extends('admin.admin')

@section('title', 'Nouvel article | Laravel')

@section('content')
<div class="container mb-5">
    <h1>Créer un article</h1>
    @include('blog.form')
</div>
{{--
    <div class="container">
        <h1 class="display-6">FormBuilder</h1>
        {!! form_start($form) !!}
        <div class="row">
            <div class="col-md-6">
                {!! form_row($form->name) !!}
            </div>
            <div class="col-md-6">
                {!! form_row($form->content) !!}
            </div>
        </div>
        {!! form_rest($form) !!}
        {!! form_end($form) !!}
        {{-- {!! form($form) !!} Permet de générer tout le formulaire 
    </div>
--}}
@endsection