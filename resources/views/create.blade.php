@extends('layouts.layout')

@section('content')
    <a href="{{ route('litsey.index') }}">
        <button>Orqaga</button>
    </a>
    <form action="{{ route('litsey.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="firstname">Ism:</label>
            <input type="text" name="firstname" id="firstname" placeholder="Ism" value="{{ old('firstname') }}" required>
            @error('firstname') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lastname">Familya:</label>
            <input type="text" name="lastname" id="lastname" placeholder="Familya" value="{{ old('lastname') }}" required>
            @error('lastname') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="father_name">Otasinig Ismi:</label>
            <input type="text" name="father_name" id="father_name" placeholder="Ota ismi" value="{{ old('father_name') }}" required>
            @error('father_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="tel">Telefon:+999</label>
            <input type="number" name="tel" id="tel" placeholder="Telefon raqam" value="{{ old('tel') }}">
            @error('tel') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="adress">Yashash joyi:</label>
            <input type="text" name="adress" id="residence" placeholder="Yashash joyi" value="{{ old('residence') }}" required>
            @error('residence') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="birthday">Tug‘ilgan sana:</label>
            <input type="date" name="birthday" id="birthday" value="{{ old('birthday') }}" required>
            @error('birthday') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="gender">Jins:</label>
            <select name="gender" id="gender" required>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Erkak</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Ayol</option>
            </select>
            @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="passport_id">Pasport ID:</label>
            <input type="text" name="passport_id" id="passport_id" placeholder="Pasport ID" value="{{ old('passport_id') }}" required>
            @error('passport_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="picture">Rasm:</label>
            <input type="file" name="picture" id="picture" accept="image/*">
            @error('picture') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="group">Guruh:</label>
            <input type="text" name="group" id="group" placeholder="Guruh" value="{{ old('group') }}" required>
            @error('group') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="course">Kurs:</label>
            <input type="number" name="course" id="course" value="{{ old('course') }}" required>
            @error('course') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit">Saqlash</button>
        </div>
    </form>
@endsection
