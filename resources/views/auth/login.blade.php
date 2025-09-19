<h1>Login Administrador</h1>
@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="text" name="usuario" placeholder="Usuario"><br><br>
    <input type="password" name="password" placeholder="Contraseña"><br><br>
    <button type="submit">Entrar</button>
</form>