<form method="POST" action = "{{route('formulario.crear')}}">
 @csrf 
 <input type= "text" name = "nombre"  placeholder = "nombre" value="{{ old('nombre') }}" />
 <input type= "text" name = "apellidos" placeholder = "apellido" value="{{ old('apellidos') }}" />
  <input type= "text" name = "telefono" placeholder = "telefono" value="{{ old('telefono') }}" />
 <button type = "submit"> ENVIAR  </button>

    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach

</form>




