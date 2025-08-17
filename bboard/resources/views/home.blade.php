@extends('layouts.app')

@section('title', 'Мої об яви')
@section('content')
    <p class="text-end"><a href="{{route('bb.create')}}">Додати об яву</a></p>
    @if (count($bbs)>0)
        <table class="table table-striped table-borderless">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Ціна, грн.</th>
                <th colspan="2">&nbsp;</th>
            </tr>
            </thead>
            <tbody>
            @foreach($bbs as $bb)
                <tr>
                    <td><h1>{{$bb->title}}</h1></td>
                    <td>{{$bb->prise}}</td>
                    <td>
                        <a href="">Змінити</a>
                    </td>
                    <td>
                        <a href="">Видалити</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    @endif
@endsection
