@extends('layouts.app')

@section('title','Додавання оголошення :: Мої оголошення')

@section('content')
<form action="{{route('bb.store')}}" method="post">
    @csrf
    <div class="mb-3">
        <label for="txtTitle" class="form-label">Товар</label>
        <input name="title" class="form-control">
    </div>
    <div class="mb-3">
        <label for="txtContent" class="form-label">Опис</label>
        <textarea name="content" id="txtContent" class="form-control"
        rows="3"></textarea>
    </div>
    <div class="mb-3">
    <label for="txtPrise" class="form-label">Ціна</label>
    <input name="prise" id="txtPrise" class="form-control">
    </div>
    <input type="submit" class="btn btn-primary" value="Додати">


</form>
@endsection
