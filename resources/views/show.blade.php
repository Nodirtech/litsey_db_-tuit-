@extends('layouts.layout')
@section('content')
    <img src="{{ $data->picture }}" alt="">
    <h3>Ism:{{ $data->firstname }}</h3>
    <h3>familya:{{ $data->lastname }}</h3>
    <h3>Otasining ismi:{{ $data->father_name }}</h3>
    <h3>telefon raqami:+998 {{ $data->tel }}</h3>
    <h3>turar joyi:{{ $data->adress }}</h3>
    <h3>Tu`gilgan kuni:{{ $data->birthday }}</h3>
    <h3>jinsi:{{ $data->gender }}</h3>
    <h3>passport seriyasi:{{ $data->passport_id }}</h3>
    <h3>guruhi:{{ $data->group }}</h3>
    <h3>kurs:{{ $data->course }}</h3>
@endsection()
