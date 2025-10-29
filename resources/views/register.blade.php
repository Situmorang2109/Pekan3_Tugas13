@extends('layouts.master')

@section('title', 'Register')

@section('content')
    <h1>Buat Account Baru!</h1>
    <h2>Sign Up Form</h2>

    <form method="POST" action="{{ route('welcome') }}">
        @csrf
        <label>First name:</label><br>
        <input type="text" name="fname" required><br><br>

        <label>Last name:</label><br>
        <input type="text" name="lname" required><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male"> Male <br>
        <input type="radio" name="gender" value="Female"> Female <br>
        <input type="radio" name="gender" value="Other"> Other <br><br>

        <label>Nationality:</label><br>
        <select name="nationality">
            <option>Indonesia</option>
            <option>Jerman</option>
            <option>Inggris</option>
            <option>Jepang</option>
            <option>Belanda</option>
        </select><br><br>

        <label>Language Spoken:</label><br>
        <input type="checkbox" name="Lspoken[]" value="Bahasa Indonesia"> Bahasa Indonesia <br>
        <input type="checkbox" name="Lspoken[]" value="English"> English <br>
        <input type="checkbox" name="Lspoken[]" value="Other"> Other <br><br>

        <label>Bio:</label><br>
        <textarea name="bio" cols="30" rows="10"></textarea><br><br>

        <input type="submit" value="Sign Up">
    </form>
@endsection
