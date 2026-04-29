@php
$age=20;



$teachers = [
 "huda" => "Huda",
 "smara" => "Smara",
  "shan" =>" Shan",
   "sohail" => "Sohail",

 ];


@endphp




@isset($teachers) 
@forelse($teachers as $key =>$teacher)
<div> {{$key}} : {{$teacher}} </div>
@empty
<div> No teacher found</div>
@endforelse
@endisset

<!-- @foreach($teachers as $teacher)
<div> teacher : {{$teacher}} </div>
@endforeach

@if($age > 18)
<div> you are an adult, age : {{$age}} </div>
@else 
<div> you are minor, age: {{$age}}</div>
@endif

<ul>
    @for( $i = 0; $i < 10; $i++)
    <li> number : {{$i}} </li>
    @endfor
</ul> -->
