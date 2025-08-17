
@extends('layouts.app')
@section('title',$bb->title)
@section('content')
    <h2>{{ $bb->title }}</h2>
    <p>{{ $bb->content }}</p>
    <p>{{ $bb->prise }} грн.</p>
    <p>Автор:{{$bb->user->name}}</p>
    <p><a href="{{ route('index') }}">На перелік об яв</a></p>


@endsection('content')


