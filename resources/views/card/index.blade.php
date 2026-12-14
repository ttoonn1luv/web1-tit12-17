@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')
    <form action="{{ route('card.index') }}" method="GET">
        <h1>สร้างการ์ดอวยพร</h1>

        <label>ถึง:</label>
        <input type="text" name="to" required>

        <label>จาก:</label>
        <input type="text" name="from" required>

        <label>คำอวยพร:</label>
        <textarea name="wish" rows="3" required></textarea>

        <button type="submit">สร้างการ์ด</button>
    </form>
@endsection
