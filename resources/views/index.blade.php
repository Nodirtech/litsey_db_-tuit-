@extends('layouts.layout')
@section('content')
    <a href="{{ route('litsey.create') }}">
        <button>qo`shish</button>
    </a> <br> <br>
    @foreach($data as $info)
        Ism:{{ $info->firstname }} <br> <br>
        familya:{{ $info->lastname }} <br> <br>
        guruh:{{ $info->group }} <br> <br>
        <a href="{{ route('litsey.show',['litsey'=>$info->id]) }}">
            <button>To`liq malumot</button>
        </a> <br> <br>
        <a href="{{ route('litsey.edit',['litsey'=>$info->id]) }}">
            <button>Tahrirlash</button>
        </a> <br> <br>
        <form action="{{ route('litsey.destroy', ['litsey'=>$info->id]) }}" method="post">
            @method('DELETE')
            @csrf
            <input type="submit" value="o`chirish">
        </form>
    @endforeach
@endsection
