@extends('layouts.layout')
@section('content')
    <form action="{{ route('litsey.update',['litsey'=>$data->id]) }}" method="post">
        @method('PATCH')
        @csrf
        Ism:<input type="text" name="firstname" placeholder="{{ $data->firstname }}"> <br> <br>
        Familya:<input type="text" name="lastname" placeholder="{{ $data->lastname }}"> <br> <br>
        Otasining ismi:<input type="text" name="father_name" placeholder="{{ $data->father_name }}"> <br> <br>
        telefon raqami:<input type="number" name="tel" placeholder="{{ $data->tel }}"> <br> <br>
        turar joyi:<input type="text" name="adress" placeholder="{{ $data->adress }}"> <br> <br>
        tug`ilgan kuni<input type="date" name="birthday" placeholder="{{ $data->birthday }}"> <br> <br>
        Jinsi:<input type="text" name="gender" placeholder="{{ $data->gender }}"> <br> <br>
        passport seriyasi:<input type="text" name="passport_id" placeholder="{{ $data->passport_id }}"> <br> <br>
        rasmi:<input type="file" name="picture" placeholder="{{ $data->picture }}"> <br> <br>
        guruh:<input type="text" name="group" placeholder="{{ $data->group }}"> <br> <br>
        kurs:<input type="text" name="course" placeholder="{{ $data->course }}"> <br> <br>
        <input type="submit" value="submit">
    </form>
@endsection
