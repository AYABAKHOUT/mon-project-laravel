<h1>Liste des étudiants</h1> 
 
<ul> 
@foreach($students as $student) 
    <li> 
        <a href="{{ route('students.show', $student->id) }}"> 
            {{ $student->name }} 
        </a> 
 
        <form action="{{ route('students.destroy', $student->id) }}" 
              method="POST" style="display:inline"> 
            @csrf 
            @method('DELETE') 
            <button>Supprimer</button> 
        </form> 
    </li> 
@endforeach 
</ul> 